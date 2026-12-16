# -*- coding: utf-8 -*-
"""
PREMA — Recommendation Engine API (FastAPI)
Content-Based Filtering dengan Weighted Cosine Similarity + Min-Max Scaling.

Jalankan:
    uvicorn main:app --host 0.0.0.0 --port 8000
"""

import os
import re
from contextlib import asynccontextmanager
from typing import Optional

import numpy as np
import pandas as pd
from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel, Field

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DATASET_PATH = os.path.join(BASE_DIR, "data", "indonesia_housing_dataset.csv")

INITIAL_WEIGHTS = {
    "price": 0.30,
    "land": 0.15,
    "building": 0.15,
    "bedrooms": 0.10,
    "bathrooms": 0.05,
    "location": 0.25,
}

# State global hasil preprocessing
data_cleaned: pd.DataFrame | None = None
scaling_parameters: dict = {}
column_map: dict = {}
active_features: list = []
feature_ranks: dict = {}
feature_sorted: dict = {}

DISLIKE_PENALTY = 0.30

COLUMN_ALIASES = {
    "name": ["housing_name", "house_name", "property_name", "title", "nama_rumah", "name"],
    "price": ["price_idr", "price", "harga", "harga_rumah", "selling_price", "price_rp"],
    "land": ["land_area_m2", "land_area", "luas_tanah", "luas_lahan", "land_size"],
    "building": ["building_area_m2", "building_area", "luas_bangunan", "building_size"],
    "bedrooms": ["bedrooms", "bedroom", "jumlah_kamar_tidur", "kamar_tidur", "bedroom_count"],
    "bathrooms": ["bathrooms", "bathroom", "jumlah_kamar_mandi", "kamar_mandi", "bathroom_count"],
    "location": ["city_regency", "city", "kabupaten", "kota", "location", "lokasi"],
    "province": ["province", "provinsi"],
    "district": ["district", "kecamatan"],
    "type": ["property_type", "house_type", "tipe_rumah", "type"],
    "developer": ["developer", "developer_name", "pengembang"],
}

NUMERIC_KEYS = ["price", "land", "building", "bedrooms", "bathrooms"]

MATERIAL_ID = {
    "clay": "genteng", "ceramic": "keramik", "concrete": "beton",
    "wood": "kayu", "steel": "baja", "zinc": "seng", "canvas": "kanvas",
    "asbestos": "asbes", "bamboo": "bambu", "stones": "batu",
    "brick": "bata", "batako": "batako", "plywood": "plywood",
    "marble": "marmer", "granite": "granit", "teraso": "teraso",
    "parquet": "parquet", "tiles": "ubin",
}


def _material_id(value):
    if value is None:
        return None
    s = str(value).strip().lower()
    if not s or s in ("nan", "none", "-"):
        return None
    return MATERIAL_ID.get(s, s)


def _rupiah(num) -> str | None:
    try:
        return f"Rp {float(num):,.0f}".replace(",", ".")
    except (TypeError, ValueError):
        return None


def _title(value) -> str | None:
    if value is None:
        return None
    s = str(value).strip()
    if not s or s.lower() in ("nan", "none", "-"):
        return None
    return s.title()


def build_description(rec: dict) -> str:
    """Generate deskripsi hunian berbahasa Indonesia dari atribut unit."""
    name = str(rec.get("housing_name") or "").strip() or "Unit hunian ini"
    ptype = _title(rec.get("property_type")) or "unit hunian"
    loc_parts = []
    for key in ("district", "city_regency", "province"):
        t = _title(rec.get(key))
        if t and t.lower() not in [p.lower() for p in loc_parts]:
            loc_parts.append(t)
    location_txt = ", ".join(loc_parts) if loc_parts else "Indonesia"

    price_txt = _rupiah(rec.get("price_idr")) or "harga belum tersedia"
    land = rec.get("land_area_m2")
    building = rec.get("building_area_m2")
    spec_bits = []
    if land:
        spec_bits.append(f"luas tanah {float(land):,.0f} m²".replace(",", "."))
    if building:
        spec_bits.append(f"luas bangunan {float(building):,.0f} m²".replace(",", "."))
    spec_txt = " dengan " + " dan ".join(spec_bits) if spec_bits else ""

    bedrooms = rec.get("bedrooms")
    bathrooms = rec.get("bathrooms")
    floors = rec.get("floors")
    room_bits = []
    if bedrooms is not None:
        room_bits.append(f"{int(bedrooms)} kamar tidur")
    if bathrooms is not None:
        room_bits.append(f"{int(bathrooms)} kamar mandi")
    if floors and float(floors) > 1:
        room_bits.append(f"{int(floors)} lantai")
    room_txt = ", ".join(room_bits) if room_bits else "ruang terbatas"

    sentences = [
        f"{name} adalah {ptype} di {location_txt}.",
        f"Dibanderol {price_txt}{spec_txt}, dengan {room_txt}.",
    ]

    materials = []
    for label, key in (("atap", "roof_material"), ("dinding", "wall_material"), ("lantai", "floor_material")):
        m = _material_id(rec.get(key))
        if m:
            materials.append(f"{label} {m}")
    if materials:
        sentences.append("Material bangunan: " + ", ".join(materials) + ".")

    developer = _title(rec.get("developer_name"))
    if developer:
        sentences.append(f"Dikembangkan oleh {developer}.")

    subsidy = str(rec.get("subsidy_status") or "").strip().lower()
    if subsidy and subsidy not in ("nan", "none", "-") and "non" not in subsidy and "tidak" not in subsidy:
        sentences.append("Unit ini termasuk program rumah bersubsidi.")

    return " ".join(sentences)


def normalize_column(name: str) -> str:
    name = str(name).lower().strip()
    return re.sub(r"[^a-z0-9]+", "_", name).strip("_")


def normalize_text(value) -> str:
    return re.sub(r"\s+", " ", str(value).strip().lower())


def load_and_preprocess() -> None:
    global data_cleaned, scaling_parameters, column_map, active_features, feature_ranks, feature_sorted

    try:
        df = pd.read_csv(DATASET_PATH, sep=None, engine="python", encoding="utf-8-sig")
    except UnicodeDecodeError:
        df = pd.read_csv(DATASET_PATH, sep=None, engine="python", encoding="latin1")

    df.columns = [normalize_column(col) for col in df.columns]

    column_map = {
        key: next((v for v in aliases if v in df.columns), None)
        for key, aliases in COLUMN_ALIASES.items()
    }

    for required in ["price", "bedrooms", "bathrooms", "location"]:
        if column_map.get(required) is None:
            raise RuntimeError(f"Kolom '{required}' tidak ditemukan pada dataset.")

    data = df.copy().drop_duplicates()
    data[column_map["price"]] = pd.to_numeric(data[column_map["price"]], errors="coerce")
    data = data.dropna(subset=[column_map["price"]])

    for key in NUMERIC_KEYS:
        col = column_map.get(key)
        if col is not None:
            data[col] = pd.to_numeric(data[col], errors="coerce")

    for key in ["bedrooms", "bathrooms"]:
        col = column_map[key]
        data = data.dropna(subset=[col])
        data = data[data[col] >= 0]

    data = data[data[column_map["price"]] > 0]
    data = data.dropna(subset=[column_map["location"]])
    data[column_map["location"]] = data[column_map["location"]].astype(str).str.strip()
    data = data[data[column_map["location"]].ne("")]

    for key in ["land", "building"]:
        col = column_map.get(key)
        if col is not None:
            data[col] = data[col].fillna(data[col].median())

    for key in NUMERIC_KEYS:
        col = column_map.get(key)
        if col is not None:
            data = data[np.isfinite(data[col]) & (data[col] >= 0)]

    data = data.reset_index(drop=True)
    data["prema_unit_id"] = [f"PREMA-{i + 1:05d}" for i in range(len(data))]
    data_cleaned = data

    active_features = [key for key in NUMERIC_KEYS if column_map.get(key) is not None]
    for key in active_features:
        col = column_map[key]
        scaling_parameters[key] = {
            "min": float(data[col].min()),
            "max": float(data[col].max()),
        }
        # Rank percentile per fitur: normalisasi yang setara dayanya,
        # tidak terkompresi seperti min-max pada data skewed.
        vals = data[col].to_numpy(dtype=float)
        order = np.argsort(vals, kind="mergesort")
        ranks = np.empty(len(vals), dtype=float)
        ranks[order] = np.linspace(0.0, 1.0, len(vals))
        feature_ranks[key] = ranks
        feature_sorted[key] = np.sort(vals)


@asynccontextmanager
async def lifespan(app: FastAPI):
    load_and_preprocess()
    print(f"[PREMA AI] Engine siap — {len(data_cleaned)} unit hunian dimuat.")
    yield


app = FastAPI(
    title="PREMA Recommendation Engine API",
    description="Microservice Content-Based Filtering untuk Sistem Rekomendasi Hunian",
    version="1.0.0",
    lifespan=lifespan,
)

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_methods=["*"],
    allow_headers=["*"],
)


class RecommendationRequest(BaseModel):
    location: str = Field(default="Semua", description="Kota/kabupaten target")
    budget_min: float = Field(default=450_000_000, description="Budget minimum (IDR)")
    budget_max: float = Field(default=900_000_000, description="Budget maksimum (IDR)")
    bedrooms: int = Field(default=2, description="Jumlah kamar tidur")
    bathrooms: Optional[int] = Field(default=None, description="Jumlah kamar mandi")
    land: Optional[float] = Field(default=None, description="Luas tanah target (m2)")
    building: Optional[float] = Field(default=None, description="Luas bangunan target (m2)")
    top_n: int = Field(default=10, ge=1, le=50)
    exclude_ids: list[str] = Field(default_factory=list, description="ID unit yang tidak boleh direkomendasikan (mis. sudah di-dislike user)")


def recommend(pref: RecommendationRequest) -> list[dict]:
    user_price_target = (pref.budget_min + pref.budget_max) / 2

    user_values = {
        "price": user_price_target,
        "land": pref.land,
        "building": pref.building,
        "bedrooms": float(pref.bedrooms),
        "bathrooms": float(pref.bathrooms) if pref.bathrooms is not None else None,
    }

    selected_features = [k for k in active_features if user_values.get(k) is not None]
    if not selected_features:
        raise HTTPException(status_code=422, detail="Tidak ada fitur numerik yang valid.")

    user_vector = []
    for key in selected_features:
        sorted_vals = feature_sorted[key]
        pct = np.searchsorted(sorted_vals, user_values[key]) / max(len(sorted_vals) - 1, 1)
        user_vector.append(float(np.clip(pct, 0, 1)))
    user_vector = np.array(user_vector, dtype=float)

    numeric_weights = np.array([INITIAL_WEIGHTS[k] for k in selected_features], dtype=float)
    numeric_weights /= numeric_weights.sum()

    property_matrix = np.column_stack([feature_ranks[key] for key in selected_features])
    weighted_properties = property_matrix * numeric_weights

    dot = np.dot(weighted_properties, user_vector)
    prop_norms = np.linalg.norm(weighted_properties, axis=1)
    user_norm = np.linalg.norm(user_vector)
    denom = prop_norms * user_norm
    similarity = np.divide(dot, denom, out=np.zeros_like(dot), where=denom != 0)
    similarity = np.clip(similarity, 0, 1)

    # Closeness per fitur: 1 - |selisih ternormalisasi|. Jauh lebih sensitif
    # terhadap ketidakcocokan dibanding cosine yang jenuh di vektor positif.
    closeness = 1.0 - np.abs(property_matrix - user_vector)
    feature_scores = (closeness * numeric_weights).sum(axis=1)

    selected_location = normalize_text(pref.location)
    location_col = column_map["location"]

    def loc_score(val) -> float:
        if not selected_location or selected_location == "semua":
            return 0.5
        prop_loc = normalize_text(val)
        if prop_loc == selected_location:
            return 1.0
        if selected_location in prop_loc or prop_loc in selected_location:
            return 0.8
        return 0.0

    location_scores = data_cleaned[location_col].apply(loc_score).values

    location_weight = INITIAL_WEIGHTS["location"] if selected_location and selected_location != "semua" else 0.0
    # --- Agent Learning: exclude unit yang di-dislike + penalti kemiripan ---
    exclude_set = set(pref.exclude_ids or [])
    disliked_mask = data_cleaned["prema_unit_id"].isin(exclude_set)
    n_disliked = int(disliked_mask.sum())

    dislike_sim = np.zeros(len(data_cleaned))
    if n_disliked > 0:
        disliked_idx = np.flatnonzero(disliked_mask.values)
        centroid = property_matrix[disliked_idx].mean(axis=0)
        # Penalti proporsional terhadap kedekatan unit dengan "profil tidak suka"
        dislike_sim = ((1.0 - np.abs(property_matrix - centroid)) * numeric_weights).sum(axis=1)

    final_scores = feature_scores * (1 - location_weight) + location_scores * location_weight
    final_scores = final_scores - DISLIKE_PENALTY * dislike_sim

    results = data_cleaned.copy()
    results["similarity_score"] = similarity
    results["location_score"] = location_scores
    results["recommendation_score"] = np.clip(final_scores * 100, 2, 98)

    # Unit yang di-dislike tidak boleh muncul sama sekali
    if n_disliked > 0:
        results = results[~disliked_mask].copy()

    price_col = column_map["price"]
    filtered = results[(results[price_col] >= pref.budget_min) & (results[price_col] <= pref.budget_max)].copy()
    relaxed = False
    if filtered.empty:
        relaxed = True
        filtered = results[(results[price_col] >= pref.budget_min * 0.85) & (results[price_col] <= pref.budget_max * 1.15)].copy()
        if filtered.empty:
            filtered = results.copy()

    top = filtered.sort_values("recommendation_score", ascending=False).head(pref.top_n).copy()
    top.insert(0, "ranking", range(1, len(top) + 1))
    top = top.replace({np.nan: None})

    records = top.to_dict(orient="records")
    # Ringkas field yang benar-benar dibutuhkan frontend
    keep_keys = set(column_map.values()) | {"prema_unit_id", "ranking", "similarity_score", "location_score", "recommendation_score"}
    slim = []
    for rec in records:
        slim.append({
            **{k: (None if (isinstance(v, float) and np.isnan(v)) else v) for k, v in rec.items() if k in keep_keys},
            "description": build_description(rec),
        })

    return {
        "meta": {
            "total_dataset": int(len(data_cleaned)),
            "filtered_count": int(len(filtered)),
            "relaxation_used": relaxed,
            "disliked_excluded": n_disliked,
            "location": pref.location,
            "budget_min": pref.budget_min,
            "budget_max": pref.budget_max,
        },
        "recommendations": slim,
    }


@app.post("/api/recommend")
def get_recommendations(pref: RecommendationRequest):
    if data_cleaned is None:
        raise HTTPException(status_code=503, detail="Engine belum selesai memuat dataset.")
    return recommend(pref)


@app.get("/api/health")
def health():
    return {
        "status": "ok",
        "engine": "content-based-filtering",
        "units_loaded": int(len(data_cleaned)) if data_cleaned is not None else 0,
    }


@app.get("/api/locations")
def locations(limit: int = 50):
    """Daftar kota/kabupaten teratas di dataset."""
    if data_cleaned is None:
        raise HTTPException(status_code=503, detail="Engine belum siap.")
    col = column_map["location"]
    counts = data_cleaned[col].value_counts().head(limit)
    return {"locations": [{"name": str(k), "count": int(v)} for k, v in counts.items()]}


@app.get("/api/locations/all")
def locations_all():
    """Seluruh kota/kabupaten di dataset, dikelompokkan per provinsi."""
    if data_cleaned is None:
        raise HTTPException(status_code=503, detail="Engine belum siap.")
    city_col = column_map["location"]
    prov_col = column_map.get("province")

    # Group manual agar provinsi ikut terbawa
    prov_map = (
        data_cleaned[[city_col, prov_col]].drop_duplicates()
        if prov_col
        else data_cleaned[[city_col]].assign(__prov="")
    )
    counts = data_cleaned[city_col].value_counts().to_dict()

    result: dict[str, list[dict]] = {}
    for row in prov_map.itertuples(index=False):
        city = str(getattr(row, city_col))
        prov = str(getattr(row, prov_col)) if prov_col else "Lainnya"
        result.setdefault(prov, []).append(
            {"name": city, "count": int(counts.get(city, 0))}
        )

    provinces = sorted(result.keys(), key=lambda p: -sum(c["count"] for c in result[p]))
    return {
        "provinces": [
            {
                "province": prov,
                "cities": sorted(result[prov], key=lambda c: -c["count"]),
            }
            for prov in provinces
        ]
    }
