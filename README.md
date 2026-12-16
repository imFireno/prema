# PREMA — AI-Powered Housing Recommendation System

> **PREMA** (*Preference-based Recommendation of Housing with Adaptive Matching Agent*) adalah aplikasi web rekomendasi rumah & unit hunian yang memadukan **Content-Based Filtering** bertenaga dataset 82 ribu+ unit dengan **Learning Agent** yang belajar dari setiap interaksi pengguna.

Dibangun dengan arsitektur **two-tier**: Laravel sebagai backend & presentation layer, FastAPI sebagai mesin rekomendasi AI terpisah (microservice).

---

## ✨ Fitur Utama

| Fitur | Deskripsi |
|---|---|
| **Rekomendasi Hunian AI** | Engine merekomendasikan unit dari **82.639 unit hunian Indonesia** (harga, luas tanah/bangunan, KT/KM, kota, provinsi, developer, material) |
| **Scoring yang Sensitif** | Normalisasi *rank percentile* per fitur + closeness berbobot → persentase kecocokan benar-benar naik/turun mengikuti parameter |
| **Learning Agent** | Bobot preferensi frontend menyesuaikan diri dari sinyal interaksi (buka detail, feedback) |
| **Feedback "Tidak Suka"** | Unit di-dislike: hilang dari hasil (hard exclusion), unit mirip ikut diturunkan (negative profiling), tersimpan ke DB per user |
| **Riwayat Referensi** | Konfigurasi pencarian tersimpan ke database per user — persist lintas device |
| **Deskripsi Hunian** | Deskripsi teks unik per unit digenerate otomatis dari atribut CSV (template generator di engine) |
| **Galeri Foto Slider** | Modal detail menampilkan slider 3 foto per unit — Tampak Depan, Dapur, Kamar Mandi — dengan tombol panah, dot indikator, dan dukungan swipe sentuhan |
| **Hunian Serupa** | Section rekomendasi unit mirip di bagian bawah modal detail, bisa diklik untuk navigasi antar unit |
| **Modal Detail 2 Kolom** | Foto full-height di kiri, konten scrollable di kanan (responsif: bertumpuk di mobile) |
| **Simulasi KPR** | Estimasi cicilan di modal detail (DP 15%, tenor 15 thn, bunga 7,25%) |
| **Autentikasi** | Register/login email + nomor HP, session-based |

---

## 🏗️ Arsitektur

```
┌─────────────────────────────────────────────────────────┐
│                     Browser (User)                      │
│   Blade Views + Vanilla JS (prema-app.js ~1.790 baris)   │
└──────────────┬──────────────────────────┬───────────────┘
               │ HTML/session             │ POST /api/* (JSON)
               ▼                          ▼
┌────────────────────────┐   ┌────────────────────────────┐
│   Laravel 12 (PHP 8.2) │   │   FastAPI AI Engine        │
│   port 8000            │──▶│   port 8001                │
│                        │   │                            │
│ • Auth (session)       │   │ • Preprocessing CSV 82k    │
│ • Proxy /api/recommend │   │ • Rank-percentile scoring  │
│ • /api/history (DB)    │   │ • Location scoring         │
│ • /api/feedback (DB)   │   │ • Dislike exclusion+penalty│
│ • Serve /houses &      │   │ • Deskripsi generator     │
│   /interior/* foto     │   │ • /api/locations, /health  │
└──────────┬─────────────┘   └─────────────┬──────────────┘
           │                               │
           ▼                               ▼
     ┌──────────┐                  ┌──────────────┐
     │  MySQL   │                  │  CSV + JPG   │
     │  db:prema│                  │  data/       │
     └──────────┘                  └──────────────┘
```

**Alur request rekomendasi:**
1. User submit form → JS `buildAiPayload()` → `POST /api/recommend` (Laravel)
2. `RecommendationController` validasi → proxy ke `POST {PREMA_AI_URL}/api/recommend`
3. Engine scoring → response → JS render kartu + modal detail
4. Side-effect: `recordPreferenceHistory()` → `POST /api/history` (DB)

---

## 🧠 Cara Kerja Scoring Engine

### Pipeline preprocessing (sekali saat startup)

```
CSV (82.639 baris, 24 kolom)
  → normalisasi nama kolom (alias ID/EN: price_idr/harga, kota/city_regency, ...)
  → coercion numerik + drop baris invalid (harga>0, KT/KM≥0, lokasi terisi)
  → deduplikasi, median-fill untuk land/building
  → assign ID unit: PREMA-00001 … PREMA-82639
  → hitung rank percentile per fitur numerik (price, land, building, bedrooms, bathrooms)
```

### Perhitungan skor per request

```
user_vector  → percentile dari nilai preferensi user
property_matrix → rank percentile tiap unit (precomputed)

closeness[f] = 1 − |persentil_properti[f] − persentil_user[f]|   per fitur
feature_scores = Σ closeness[f] × weight[f]                      (weights ternormalisasi)

final_score = feature_scores × (1 − w_lokasi)
            + location_score × w_lokasi          (w=0.25 jika lokasi dipilih)
            − 0.30 × dislike_similarity          (negative profiling)

recommendation_score = clip(final_score × 100, 2, 98)
```

**Bobot fitur default:** `price 0.30 · land 0.15 · building 0.15 · bedrooms 0.10 · bathrooms 0.05 · location 0.25`

**Filter harga** bersifat keras (bukan skor): unit di luar `budget_min–max` dibuang; jika kosong → relaksasi ±15%; jika masih kosong → semua kandidat.

**Exclude & penalti dislike:**
- `exclude_ids[]` — unit yang di-dislike user dibuang total dari hasil
- `dislike_similarity` — closeness unit terhadap *centroid* (rata-rata vektor) unit yang di-dislike → penalti 0.30 × nilai itu, sehingga unit "mirip yang tidak disukai" ikut turun

---

## 🗄️ Skema Database (MySQL `prema`)

| Tabel | Isi |
|---|---|
| `users` | name, email, phone, password |
| `search_histories` | `user_id`, `location`, `payload` JSON (snapshot preferensi), `created_at` |
| `unit_feedbacks` | `user_id`, `unit_id`, `source` (`ai`/`static`), `payload` JSON (snapshot unit), unique `(user_id, unit_id)` |

> Catatan: Eloquent `UnitFeedback` memakai `protected $table = 'unit_feedbacks'` karena Laravel menganggap "feedback" uncountable.

---

## 🔌 API

### FastAPI Engine — `http://127.0.0.1:8001`

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/recommend` | Body: `location`, `budget_min`, `budget_max`, `bedrooms`, `bathrooms`, `land?`, `building?`, `top_n`, `exclude_ids[]` |
| GET | `/api/locations?limit=50` | Kota teratas + jumlah unit |
| GET | `/api/locations/all` | Semua kota dikelompokkan per provinsi |
| GET | `/api/health` | Status + jumlah unit ter-load |

**Response `/api/recommend`:**
```json
{
  "meta": { "total_dataset": 82639, "filtered_count": 12649,
            "relaxation_used": false, "disliked_excluded": 2,
            "location": "BEKASI", "budget_min": 450000000, "budget_max": 900000000 },
  "recommendations": [{
    "prema_unit_id": "PREMA-02758", "ranking": 1,
    "housing_name": "...", "property_type": "Rumah Tapak",
    "price_idr": 674000000, "city_regency": "KAB. BEKASI",
    "bedrooms": 2, "bathrooms": 1, "land_area_m2": ..., "building_area_m2": ...,
    "similarity_score": 0.97, "location_score": 1.0,
    "recommendation_score": 94.4,
    "description": "ARSHAKA PREMIERE adalah Rumah Tapak di Bekasi Timur, ..."
  }]
}
```

### Laravel — `http://127.0.0.1:8000` (semua butuh login)

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/recommend` | Proxy + validasi ke engine |
| GET | `/api/locations` | Proxy daftar lokasi |
| GET | `/api/history` | 50 riwayat pencarian terakhir user |
| POST | `/api/history` | Simpan entri `{preferences: {...}}` |
| DELETE | `/api/history` | Hapus semua riwayat user |
| GET | `/api/feedback` | Daftar `unit_id` yang di-dislike |
| POST | `/api/feedback` | Upsert dislike `{unit_id, source, payload?}` |
| DELETE | `/api/feedback` | Hapus dislike `{unit_id}` |

---

## 📁 Struktur Proyek

```
prema/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php           # login / register / logout
│   │   ├── RecommendationController.php # proxy ke FastAPI
│   │   ├── HistoryController.php        # riwayat pencarian (DB)
│   │   └── FeedbackController.php       # feedback dislike (DB)
│   └── Models/
│       ├── User.php                     # + relasi searchHistories, unitFeedbacks
│       ├── SearchHistory.php
│       └── UnitFeedback.php
├── ai-service/
│   ├── main.py                          # FastAPI engine (439 baris)
│   ├── requirements.txt                 # fastapi, uvicorn, pandas, numpy
│   └── data/
│       ├── indonesia_housing_dataset.csv# dataset 82.639 unit
│       ├── Mewah/                       # 1.000 foto orisinal 224px
│       ├── MewahHD/                     # upscale 1024px ← foto depan
│       ├── interior/dapur/              # 10 foto dapur (.jpg)
│       ├── interior/kamar-mandi/        # 34 foto kamar mandi
│       ├── dapur/ & kamar mandi/        # folder upload asli (belum dirapikan)
├── database/
│   ├── migrations/                      # users, cache, jobs, phone, search_histories, unit_feedbacks
│   └── database.sqlite                  # (tidak dipakai — app pakai MySQL)
├── resources/
│   ├── js/prema-app.js                  # SELURUH logika frontend (~1.790 baris)
│   ├── css/app.css
│   └── views/
│       ├── landing.blade.php            # halaman publik
│       ├── auth/{login,register}.blade.php
│       ├── home.blade.php               # hero + hasil rekomendasi
│       ├── konfigurasi-ai.blade.php     # form preferensi (lokasi, budget, KT/KM, catatan)
│       ├── riwayat-referensi.blade.php  # riwayat dari DB + hapus semua
│       ├── layouts/app.blade.php
│       └── partials/{header,sidebar,unit-modal}.blade.php
├── public/
│   ├── houses -> ../ai-service/data/MewahHD       # symlink foto depan
│   ├── interior -> ../ai-service/data/interior   # symlink dapur & km
│   └── build/                           # hasil vite build
└── routes/web.php                       # semua route (tidak ada routes/api.php)
```

---

## 🚀 Setup & Menjalankan

### Prasyarat

- PHP ≥ 8.2 + Composer
- Node.js ≥ 20 + npm
- Python ≥ 3.13 + venv
- MySQL dengan database `prema`

### 1. AI Engine

```bash
cd ai-service
python -m venv .venv
.venv/bin/pip install -r requirements.txt
.venv/bin/uvicorn main:app --host 127.0.0.1 --port 8001
```

Dataset diproses saat startup (~10–15 dtk, ±82rb baris). Health check:

```bash
curl http://127.0.0.1:8001/api/health
# {"status":"ok","engine":"content-based-filtering","units_loaded":82639}
```

### 2. Laravel

```bash
composer install
php artisan migrate          # users, search_histories, unit_feedbacks
npm install
npm run build                # atau `npm run dev` untuk HMR
php artisan serve            # port 8000
```

Atau sekaligus: `composer run dev` (serve + queue + vite + logs via concurrently).

### 3. Akses

`http://127.0.0.1:8000` → Register → Login → **Konfigurasi AI** → atur preferensi → **Cari Rekomendasi Cerdas**.

---

## ⚙️ Konfigurasi (`.env`)

| Variabel | Default | Keterangan |
|---|---|---|
| `PREMA_AI_URL` | `http://127.0.0.1:8001` | URL FastAPI engine (di-inject ke meta `prema-ai-url`? tidak — hanya untuk proxy) |
| `PREMA_AI_TIMEOUT` | `60` | Timeout request rekomendasi (detik) |
| `DB_*` | MySQL `prema`@127.0.0.1 | Database utama |

---

## 🖼️ Dataset Foto

Setiap unit menampilkan **3 foto** dalam slider galeri modal detail. Semua mapping deterministik dari `prema_unit_id` — unit yang sama selalu mendapat foto yang sama (foto bersifat ilustrasi, tidak terhubung data CSV).

| Foto | Sumber | URL | Jumlah |
|---|---|---|---|
| Tampak Depan | `Mewah_{n}.jpg` (upscale 1024px dari `Mewah/`) | `/houses/Mewah_XXXX.jpg` | 1.000 |
| Dapur | `dapur_{n}.jpg` (konversi dari `.jfif` via `sips`) | `/interior/dapur/dapur_XX.jpg` | 10 |
| Kamar Mandi | `km_{n}.jpg` | `/interior/kamar-mandi/km_XXX.jpg` | 34 |

**Mapping:** `PREMA-XXXXX` → `n = (XXXXX mod N) + 1` per kategori → index `(num mod count) + 1`.

**Serving:** `public/houses` → `ai-service/data/MewahHD`, `public/interior` → `ai-service/data/interior` (keduanya symlink).

**Slider galeri** (`prema-app.js`): foto utama + tombol prev/next + dot indikator + label counter ("Dapur · 2/3"), navigasi via klik, dot, dan **swipe sentuhan** (`touchstart`/`touchend`, threshold 40px, `touch-action: pan-y`).

## ✍️ Generator Deskripsi

`build_description(rec)` di `main.py` menyusun deskripsi Bahasa Indonesia dari atribut unit — nama, tipe, lokasi (district/kota/provinsi), harga (format IDR), luas, KT/KM/lantai, material (roof/wall/floor dengan mapping ID), developer, dan status subsidi. Klausa ditambahkan kondisional — tidak ada teks "None"/"nan" yang bocor. Hasil dilampirkan sebagai field `description` di tiap record response.

---

## 🧩 Catatan untuk Developer

- **Restart uvicorn wajib** setelah edit `main.py` (tidak pakai `--reload`)
- **`npm run build` wajib** setelah edit `prema-app.js` / blade
- `prema-app.js` memuat dua engine: `PROPERTIES` statis (9 unit demo, scoring `computeMatchBreakdown` + `adaptAgentWeights`) dan engine AI (FastAPI). Keduanya share state `preferences`/`weights`/`dislikedIds`/`history`
- Modal detail memakai layout 2 kolom (`.detail-layout`): `.detail-media` gambar fixed kiri, `.detail-content` scrollable kanan; di mobile (<768px) bertumpuk dengan panel yang scroll
- Slider galeri state disimpan di `activeGallery` — di-reset setiap `openAiUnitDetail` dipanggil
- `dislikedIds` dual-write: localStorage (fallback) + `unit_feedbacks` (source of truth lintas device)
- Filter harga engine = filter keras, bukan skor; skor budget di engine berbasis persentil harga vs midpoint budget
- `similarity_score` (cosine) tetap dikirim untuk transparansi breakdown meski scoring utama kini closeness-berbasis
- File `desktop.ini` & `.DS_Store` di folder dataset adalah artefak OS, aman diabaikan/dihapus

---

## 📄 Lisensi

MIT — bagian dari Tugas Akhir / proyek PREMA.
