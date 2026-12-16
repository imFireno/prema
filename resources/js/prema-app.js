/**
 * PREMA — Sistem Rekomendasi Hunian
 * Logika JavaScript terpisah: Content-Based Filtering & Adaptive Learning Agent
 */

const STORAGE_KEY = 'prema_agent_state_v1';

const IMAGES = {
  damai: '/assets/images/house_damai_asri_1796815662245.jpg',
  harmoni: '/assets/images/house_griya_harmoni_1796815663364.jpg',
  surya: '/assets/images/house_surya_residence_1796815663500.jpg',
  villa: '/assets/images/hero_tropical_villa_1796815661895.jpg',
  alam: '/assets/images/house_alam_sutera_1796815664737.jpg',
};

/**
 * Dataset Unit Hunian Jabodetabek
 */
const PROPERTIES = [
  {
    id: 'unit-damai-asri',
    name: 'Cluster Damai Asri',
    type: 45,
    typeLabel: 'Tipe 45',
    priceJuta: 680,
    city: 'Bekasi',
    district: 'Bekasi Timur',
    bedrooms: 2,
    bathrooms: 1,
    roomCode: '2KT-1KM',
    landArea: 84,
    buildingArea: 45,
    image: IMAGES.damai,
    facilities: ['Dekat Stasiun/Tol', 'Bebas Banjir', 'One Gate System', 'Smart Home'],
    keywords: ['tol', 'stasiun', 'krl', 'kerja', 'pencahayaan', 'alami', 'minimalis', 'carport'],
    highlightReason: 'Dekat Tol & Tipe 45',
    description:
      'Hunian modern tropis 1 lantai dengan akses 8 menit menuju Gerbang Tol Bekasi Timur dan Stasiun LRT. Didesain dengan bukaan jendela tinggi untuk pencahayaan alami maksimal.',
  },
  {
    id: 'unit-griya-harmoni',
    name: 'Griya Harmoni Residence',
    type: 45,
    typeLabel: 'Tipe 45',
    priceJuta: 725,
    city: 'Bekasi',
    district: 'Harapan Indah',
    bedrooms: 2,
    bathrooms: 1,
    roomCode: '2KT-1KM',
    landArea: 90,
    buildingArea: 45,
    image: IMAGES.harmoni,
    facilities: ['Bebas Banjir', 'Taman & Jogging Track', 'One Gate System', 'Smart Home'],
    keywords: ['taman', 'hijau', 'keluarga', 'anak', 'pencahayaan', 'ruang kerja', 'asri', 'jogging'],
    highlightReason: 'Bebas Banjir & Taman',
    description:
      'Klaster asri di kawasan mandiri Harapan Indah dengan jalur jogging rindang, sistem drainase bebas banjir, dan tata ruang fleksibel untuk sudut ruang kerja di rumah.',
  },
  {
    id: 'unit-surya-bekasi',
    name: 'Surya Residence Bekasi',
    type: 45,
    typeLabel: 'Tipe 45',
    priceJuta: 645,
    city: 'Bekasi',
    district: 'Jatiasih',
    bedrooms: 2,
    bathrooms: 1,
    roomCode: '2KT-1KM',
    landArea: 72,
    buildingArea: 45,
    image: IMAGES.surya,
    facilities: ['One Gate System', 'Bebas Banjir', 'Dekat Stasiun/Tol', 'Taman & Jogging Track'],
    keywords: ['budget', 'terjangkau', 'investasi', 'one gate', 'aman', 'modern', 'kaca'],
    highlightReason: 'Budget Fit & One Gate',
    description:
      'Unit sudut kontemporer dengan efisiensi anggaran optimal di Jatiasih. Dilengkapi keamanan one-gate 24 jam, akses tol JORR, dan area taman komunal.',
  },
  {
    id: 'unit-grand-kemang',
    name: 'Kemang Verdant Townhouse',
    type: 72,
    typeLabel: 'Tipe 72+',
    priceJuta: 1850,
    city: 'Jakarta Selatan',
    district: 'Kemang Selatan',
    bedrooms: 4,
    bathrooms: 3,
    roomCode: '4KT-3KM',
    landArea: 140,
    buildingArea: 120,
    image: IMAGES.villa,
    facilities: ['Smart Home', 'One Gate System', 'Bebas Banjir', 'Taman & Jogging Track'],
    keywords: ['mewah', 'luas', 'ruang kerja', 'pencahayaan', 'taman', 'kolam', 'keluarga besar'],
    highlightReason: 'Ruang Kerja & Tipe 72+',
    description:
      'Townhouse tropis dua lantai di Jakarta Selatan dengan kisi kayu jati, ruang kerja privat, pencahayaan silang, dan sistem smart home terintegrasi.',
  },
  {
    id: 'unit-serpong-savana',
    name: 'Savana Park Serpong',
    type: 60,
    typeLabel: 'Tipe 60',
    priceJuta: 1180,
    city: 'Tangerang Selatan',
    district: 'BSD Timur',
    bedrooms: 3,
    bathrooms: 2,
    roomCode: '3KT-2KM',
    landArea: 105,
    buildingArea: 68,
    image: IMAGES.alam,
    facilities: ['Dekat Stasiun/Tol', 'Smart Home', 'Taman & Jogging Track', 'One Gate System', 'Bebas Banjir'],
    keywords: ['bsd', 'stasiun', 'krl', 'sekolah', 'ruang kerja', 'keluarga', 'balkon'],
    highlightReason: 'Lengkap 5 Fasilitas & 3 KT',
    description:
      'Hunian dua lantai selangkah dari Stasiun Rawa Buntu dan kawasan sekolah BSD. Memiliki 3 kamar tidur ideal untuk keluarga muda dengan ruang kerja ekstra.',
  },
  {
    id: 'unit-margonda-asri',
    name: 'Pesona Cisalak Depok',
    type: 45,
    typeLabel: 'Tipe 45',
    priceJuta: 595,
    city: 'Depok',
    district: 'Sukmajaya',
    bedrooms: 2,
    bathrooms: 1,
    roomCode: '2KT-1KM',
    landArea: 78,
    buildingArea: 45,
    image: IMAGES.damai,
    facilities: ['Dekat Stasiun/Tol', 'Bebas Banjir', 'One Gate System'],
    keywords: ['depok', 'krl', 'stasiun', 'tol', 'cijago', 'minimalis', 'budget'],
    highlightReason: 'Akses KRL & Harga Kompetitif',
    description:
      'Klaster minimalis 10 menit dari Stasiun Depok Baru dan Tol Cijago. Cocok untuk komuter Jakarta yang mengutamakan efisiensi waktu tempuh.',
  },
  {
    id: 'unit-cimanggis-pavilion',
    name: 'Cimanggis Green Pavilion',
    type: 60,
    typeLabel: 'Tipe 60',
    priceJuta: 880,
    city: 'Depok',
    district: 'Cimanggis',
    bedrooms: 3,
    bathrooms: 2,
    roomCode: '3KT-2KM',
    landArea: 96,
    buildingArea: 60,
    image: IMAGES.harmoni,
    facilities: ['Bebas Banjir', 'One Gate System', 'Taman & Jogging Track', 'Dekat Stasiun/Tol'],
    keywords: ['keluarga', 'ruang kerja', 'pencahayaan', 'taman', 'tol', 'asri'],
    highlightReason: '3 KT Luas & Taman Cluster',
    description:
      'Rumah dua lantai dengan tata ruang lega, halaman belakang privat, serta akses langsung ke Tol Jagorawi dan LRT Harjamukti.',
  },
  {
    id: 'unit-sentul-meadow',
    name: 'Sentul Meadow Terrace',
    type: 36,
    typeLabel: 'Tipe 36',
    priceJuta: 430,
    city: 'Bogor',
    district: 'Sentul Selatan',
    bedrooms: 2,
    bathrooms: 1,
    roomCode: '2KT-1KM',
    landArea: 66,
    buildingArea: 36,
    image: IMAGES.surya,
    facilities: ['Bebas Banjir', 'Taman & Jogging Track', 'One Gate System'],
    keywords: ['asri', 'sejuk', 'budget', 'pertama', 'hijau', 'jogging', 'tenang'],
    highlightReason: 'Budget Starter & Udara Sejuk',
    description:
      'Pilihan rumah pertama bernuansa pegunungan dengan pemandangan hijau Sentul, bebas banjir, dan cicilan ringan untuk pasangan muda.',
  },
  {
    id: 'unit-bintaro-artisan',
    name: 'Bintaro Artisan Courtyard',
    type: 72,
    typeLabel: 'Tipe 72+',
    priceJuta: 1620,
    city: 'Tangerang Selatan',
    district: 'Bintaro Sektor 9',
    bedrooms: 4,
    bathrooms: 3,
    roomCode: '4KT-3KM',
    landArea: 128,
    buildingArea: 110,
    image: IMAGES.alam,
    facilities: ['Dekat Stasiun/Tol', 'Smart Home', 'Bebas Banjir', 'One Gate System', 'Taman & Jogging Track'],
    keywords: ['bintaro', 'ruang kerja', 'pencahayaan', 'sekolah', 'smart home', 'keluarga'],
    highlightReason: 'Courtyard Alami & Smart Home',
    description:
      'Hunian modern dengan inner courtyard untuk sirkulasi udara dan cahaya alami maksimal, dekat Stasiun Sudimara dan pusat kuliner Bintaro.',
  },
];

const DEFAULT_PREFERENCES = {
  location: 'Semua',
  budgetMin: 450,
  budgetMax: 900,
  rooms: '2KT-1KM',
  facilities: [
    'Dekat Stasiun/Tol',
    'Bebas Banjir',
    'One Gate System',
    'Smart Home',
    'Taman & Jogging Track',
  ],
  notes: '',
};

const DEFAULT_WEIGHTS = {
  location: 0.28,
  budget: 0.28,
  rooms: 0.16,
  facilities: 0.28,
};

const WEIGHT_LABELS = {
  location: 'Lokasi Kawasan',
  budget: 'Kesesuaian Budget',
  rooms: 'Kamar & Ruang',
  facilities: 'Fasilitas Klaster',
};

/* ==========================================================================
   Application State
   ========================================================================== */
let state = {
  preferences: { ...DEFAULT_PREFERENCES, facilities: [...DEFAULT_PREFERENCES.facilities] },
  weights: { ...DEFAULT_WEIGHTS },
  dislikedIds: [],
  interactions: 0,
  history: [],
};

/* ==========================================================================
   Persistence (localStorage)
   ========================================================================== */
function loadSavedState() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return;
    const parsed = JSON.parse(raw);
    if (parsed.preferences) {
      state.preferences = {
        ...DEFAULT_PREFERENCES,
        ...parsed.preferences,
        facilities: Array.isArray(parsed.preferences.facilities)
          ? parsed.preferences.facilities
          : [...DEFAULT_PREFERENCES.facilities],
      };
      delete state.preferences.type;
    }
    if (parsed.weights) {
      state.weights = normalizeWeights({ ...DEFAULT_WEIGHTS, ...parsed.weights });
    }
    if (Array.isArray(parsed.dislikedIds)) state.dislikedIds = parsed.dislikedIds;
    if (typeof parsed.interactions === 'number') state.interactions = parsed.interactions;
    if (Array.isArray(parsed.history)) state.history = parsed.history;
  } catch {
    // Ignore malformed storage
  }
}

function persistState() {
  try {
    localStorage.setItem(
      STORAGE_KEY,
      JSON.stringify({
        preferences: state.preferences,
        weights: state.weights,
        dislikedIds: state.dislikedIds,
        interactions: state.interactions,
        history: state.history.slice(0, 12),
      })
    );
  } catch {
    // Storage quota fallback
  }
}

async function syncDislikeToServer(unit, isAiUnit, disliked) {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const headers = {
    'Content-Type': 'application/json',
    Accept: 'application/json',
    'X-CSRF-TOKEN': csrf,
    'X-Requested-With': 'XMLHttpRequest',
  };
  try {
    if (disliked) {
      await fetch('/api/feedback', {
        method: 'POST',
        headers,
        body: JSON.stringify({
          unit_id: unit.id,
          source: isAiUnit ? 'ai' : 'static',
          payload: {
            name: unit.name,
            typeLabel: unit.typeLabel,
            price: unit.priceIdr ?? unit.priceJuta ?? null,
            image: unit.image || null,
          },
        }),
      });
    } else {
      await fetch('/api/feedback', {
        method: 'DELETE',
        headers,
        body: JSON.stringify({ unit_id: unit.id }),
      });
    }
  } catch {
    // Feedback tetap tersimpan di localStorage sebagai fallback
  }
}

async function loadDislikesFromServer() {
  try {
    const res = await fetch('/api/feedback', {
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    if (!res.ok) return;
    const data = await res.json();
    const serverIds = (data.disliked || []).map((d) => d.unit_id);
    const merged = [...new Set([...state.dislikedIds, ...serverIds])];
    if (merged.length !== state.dislikedIds.length) {
      state.dislikedIds = merged;
      persistState();
      renderAll();
    }
  } catch {
    // Abaikan jika endpoint belum tersedia
  }
}

/* ==========================================================================
   Formatting & Helpers
   ========================================================================== */
function formatRupiahJuta(juta) {
  if (juta >= 1000) {
    const milyar = juta / 1000;
    const formatted = Number.isInteger(milyar) ? milyar.toString() : milyar.toFixed(1).replace('.', ',');
    return `Rp ${formatted} Miliar`;
  }
  return `Rp ${juta} Juta`;
}

function normalizeWeights(w) {
  const keys = Object.keys(DEFAULT_WEIGHTS);
  const sum = keys.reduce((s, k) => s + Math.max(0, w[k] || 0), 0);
  if (!sum) return { ...DEFAULT_WEIGHTS };
  const out = {};
  keys.forEach((k) => {
    out[k] = Math.max(0, w[k] || 0) / sum;
  });
  return out;
}

function showToast(message) {
  const toast = document.getElementById('toastBanner');
  if (!toast) return;
  toast.textContent = message;
  toast.hidden = false;
  clearTimeout(showToast._timer);
  showToast._timer = setTimeout(() => {
    toast.hidden = true;
  }, 3200);
}

/* ==========================================================================
   Content-Based Filtering & Learning Agent Engine
   ========================================================================== */
function computeMatchBreakdown(unit, prefs, weights) {
  // 1. Location Similarity (0 - 1)
  let locScore = 0.35;
  if (prefs.location === 'Semua' || unit.city === prefs.location) {
    locScore = 1.0;
  } else if (
    (prefs.location === 'Bekasi' && unit.city === 'Depok') ||
    (prefs.location === 'Depok' && (unit.city === 'Bekasi' || unit.city === 'Jakarta Selatan')) ||
    (prefs.location === 'Jakarta Selatan' && (unit.city === 'Depok' || unit.city === 'Tangerang Selatan'))
  ) {
    locScore = 0.62;
  }

  // 2. Budget Fit Similarity (0 - 1)
  let budgetScore = 0;
  const { budgetMin, budgetMax } = prefs;
  if (unit.priceJuta >= budgetMin && unit.priceJuta <= budgetMax) {
    // Sedikit bonus jika berada di tengah-tengah rentang anggaran ideal
    const mid = (budgetMin + budgetMax) / 2;
    const halfSpan = Math.max((budgetMax - budgetMin) / 2, 50);
    const dist = Math.abs(unit.priceJuta - mid) / halfSpan;
    budgetScore = 0.92 + (1 - dist) * 0.08;
  } else {
    const gap = unit.priceJuta < budgetMin ? budgetMin - unit.priceJuta : unit.priceJuta - budgetMax;
    budgetScore = Math.max(0.15, 1 - gap / 550);
  }

  // 3. Room Configuration Similarity (0 - 1)
  const targetRooms = Number(prefs.rooms.charAt(0));
  const roomDiff = Math.abs(unit.bedrooms - targetRooms);
  const roomScore = roomDiff === 0 ? 1.0 : roomDiff === 1 ? 0.65 : 0.3;

  // 4. Facility Cosine Overlap (0 - 1)
  let facScore = 0.7;
  if (prefs.facilities.length > 0) {
    const matchedFacs = prefs.facilities.filter((f) => unit.facilities.includes(f));
    facScore = matchedFacs.length / prefs.facilities.length;
  }

  // 5. Optional NLP Keyword Bonus from "Catatan Khusus untuk AI"
  let noteBonus = 0;
  const noteMatches = [];
  const rawNotes = (prefs.notes || '').trim().toLowerCase();
  if (rawNotes.length > 1) {
    const tokens = rawNotes
      .split(/[\s,.;:/!?]+/)
      .filter((t) => t.length >= 3);
    unit.keywords.forEach((kw) => {
      if (tokens.some((tok) => kw.includes(tok) || tok.includes(kw))) {
        noteMatches.push(kw);
      }
    });
    if (noteMatches.length > 0) {
      noteBonus = Math.min(0.06, noteMatches.length * 0.025);
    }
  }

  const isDisliked = state.dislikedIds.includes(unit.id);
  const dislikePenalty = isDisliked ? -0.05 : 0;

  const weightedRaw =
    locScore * weights.location +
    budgetScore * weights.budget +
    roomScore * weights.rooms +
    facScore * weights.facilities +
    noteBonus +
    dislikePenalty;

  const finalPercent = Math.min(99, Math.max(15, Math.round(weightedRaw * 100)));

  // Build transparent explanation string
  const reasons = [];
  if (locScore === 1 && prefs.location !== 'Semua') reasons.push(unit.district);
  if (budgetScore >= 0.92) reasons.push('Budget Fit');
  const matchedFacilities = prefs.facilities.filter((f) => unit.facilities.includes(f));
  if (matchedFacilities.length > 0) {
    reasons.push(matchedFacilities[0].replace('Taman & Jogging Track', 'Taman').replace('One Gate System', 'One Gate'));
  }
  if (noteMatches.length > 0) {
    reasons.push(`Sesuai catatan (${noteMatches[0]})`);
  }

  const reasonText =
    reasons.length >= 2
      ? `${reasons[0]} & ${reasons[1]}`
      : unit.highlightReason;

  return {
    percent: finalPercent,
    reasonText,
    breakdown: {
      location: Math.round(locScore * 100),
      budget: Math.round(budgetScore * 100),
      rooms: Math.round(roomScore * 100),
      facilities: Math.round(facScore * 100),
    },
  };
}

function getRankedProperties() {
  return PROPERTIES.filter((unit) => !state.dislikedIds.includes(unit.id))
    .map((unit) => {
    const match = computeMatchBreakdown(unit, state.preferences, state.weights);
    return { ...unit, match };
  }).sort((a, b) => b.match.percent - a.match.percent);
}

/**
 * Learning Agent: menyesuaikan bobot fitur secara adaptif berdasarkan sinyal pengguna
 */
function adaptAgentWeights(unit, signalStrength = 0.03) {
  const { breakdown } = computeMatchBreakdown(unit, state.preferences, state.weights);
  const next = { ...state.weights };

  // Tingkatkan bobot pada dimensi di mana unit unggul
  Object.keys(next).forEach((key) => {
    const dimScore = breakdown[key] / 100;
    if (dimScore >= 0.85) {
      next[key] += signalStrength;
    } else if (dimScore < 0.5) {
      next[key] = Math.max(0.08, next[key] - signalStrength * 0.4);
    }
  });

  state.weights = normalizeWeights(next);
  state.interactions += 1;
  persistState();
  renderAll();
}

function recordPreferenceHistory() {
  const entry = {
    id: Date.now(),
    timestamp: new Date().toISOString(),
    preferences: {
      ...state.preferences,
      facilities: [...state.preferences.facilities],
    },
  };
  state.history.unshift(entry);
  state.history = state.history.slice(0, 10);
  persistState();
  syncHistoryToServer(entry.preferences);
}

async function syncHistoryToServer(preferences) {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  try {
    await fetch('/api/history', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest',
      },
      body: JSON.stringify({ preferences }),
    });
  } catch {
    // Riwayat tetap tersimpan di localStorage sebagai fallback
  }
}

/* ==========================================================================
   PREMA AI Engine (FastAPI) Integration
   ========================================================================== */
const AI_IMAGES = [
  '/assets/images/house_damai_asri_1796815662245.jpg',
  '/assets/images/house_griya_harmoni_1796815663364.jpg',
  '/assets/images/house_surya_residence_1796815663500.jpg',
  '/assets/images/hero_tropical_villa_1796815661895.jpg',
  '/assets/images/house_alam_sutera_1796815664737.jpg',
];

// Foto ilustrasi dari dataset Mewah (1000 foto hunian mewah).
// Unit CSV dipetakan deterministik ke satu foto berdasarkan ID numeriknya.
const HOUSE_DATASET_COUNT = 1000;
const HOUSE_PHOTO_BASE = '/houses';
const KITCHEN_COUNT = 10;
const BATHROOM_COUNT = 34;
const INTERIOR_BASE = '/interior';

function housePhotosFor(unitId) {
  const num = parseInt(String(unitId || '').replace(/\D/g, ''), 10) || 0;
  const n = (num % HOUSE_DATASET_COUNT) + 1;
  const k = (num % KITCHEN_COUNT) + 1;
  const b = (num % BATHROOM_COUNT) + 1;
  return [
    { label: 'Tampak Depan', src: `${HOUSE_PHOTO_BASE}/Mewah_${String(n).padStart(4, '0')}.jpg` },
    { label: 'Dapur', src: `${INTERIOR_BASE}/dapur/dapur_${String(k).padStart(2, '0')}.jpg` },
    { label: 'Kamar Mandi', src: `${INTERIOR_BASE}/kamar-mandi/km_${String(b).padStart(3, '0')}.jpg` },
  ];
}

// Pemetaan lokasi lama (Jabodetabek) → city_regency dataset, untuk migrasi nilai tersimpan
const LEGACY_LOCATION_MAP = {
  Bekasi: 'KAB BEKASI',
  Depok: 'KOTA DEPOK',
  'Jakarta Selatan': 'KOTA ADM JAKARTA SELATAN',
  'Tangerang Selatan': 'KOTA TANGERANG SELATAN',
  Bogor: 'KAB BOGOR',
};

const LOCATION_PREFIX = { kab: 'Kab.', kota: 'Kota', adm: 'Adm.' };

function formatLocationName(raw) {
  return String(raw || '')
    .toLowerCase()
    .split(/\s+/)
    .filter(Boolean)
    .map((w) => LOCATION_PREFIX[w] || w.charAt(0).toUpperCase() + w.slice(1))
    .join(' ');
}

// Pemetaan lokasi form → nama city_regency di dataset FastAPI (legacy)
const AI_LOCATION_MAP = {
  Bekasi: 'BEKASI',
  Depok: 'DEPOK',
  'Jakarta Selatan': 'JAKARTA SELATAN',
  'Tangerang Selatan': 'TANGERANG SELATAN',
  Bogor: 'BOGOR',
  Semua: 'Semua',
};

let aiUnits = [];
let aiMeta = null;

function formatIDR(idr) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(idr || 0);
}

function buildAiPayload() {
  const roomsMatch = String(state.preferences.rooms || '').match(/(\d)KT-(\d)KM/);
  return {
    location: AI_LOCATION_MAP[state.preferences.location] || state.preferences.location,
    budget_min: state.preferences.budgetMin * 1_000_000,
    budget_max: state.preferences.budgetMax * 1_000_000,
    bedrooms: roomsMatch ? Number(roomsMatch[1]) : 2,
    bathrooms: roomsMatch ? Number(roomsMatch[2]) : null,
    top_n: 9,
    exclude_ids: state.dislikedIds.filter((id) => id.startsWith('PREMA-')),
  };
}

async function loadAiLocations() {
  const select = document.getElementById('locationSelect');
  if (!select) return;
  try {
    const res = await fetch('/api/locations', { headers: { Accept: 'application/json' } });
    if (!res.ok) return;
    const data = await res.json();
    const provinces = Array.isArray(data.provinces) ? data.provinces : [];
    if (!provinces.length) return;

    select.innerHTML = '';
    const allOpt = document.createElement('option');
    allOpt.value = 'Semua';
    allOpt.textContent = 'Semua Kawasan Indonesia';
    select.appendChild(allOpt);

    provinces.forEach((prov) => {
      const group = document.createElement('optgroup');
      group.label = formatLocationName(prov.province || '');
      (prov.cities || []).forEach((city) => {
        const opt = document.createElement('option');
        opt.value = city.name; // nama mentah dataset agar cocok dengan normalize di FastAPI
        opt.textContent = `${formatLocationName(city.name)} (${city.count.toLocaleString('id-ID')} unit)`;
        group.appendChild(opt);
      });
      if (group.children.length) select.appendChild(group);
    });

    // Migrasi nilai lama (Jabodetabek) ke nama city_regency dataset; fallback 'Semua'
    const validValues = new Set([...select.options].map((o) => o.value));
    let current = LEGACY_LOCATION_MAP[state.preferences.location] || state.preferences.location;
    if (current !== 'Semua' && !validValues.has(current)) current = 'Semua';
    state.preferences.location = current;
    select.value = current;
    persistState();
    syncFormUIWithPreferences();
  } catch {
    // Biarkan opsi fallback jika endpoint mati
  }
}

async function fetchAiRecommendations() {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const res = await fetch('/api/recommend', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      Accept: 'application/json',
      'X-CSRF-TOKEN': csrf,
      'X-Requested-With': 'XMLHttpRequest',
    },
    body: JSON.stringify(buildAiPayload()),
  });
  if (!res.ok) {
    const body = await res.json().catch(() => ({}));
    throw new Error(body.message || `HTTP ${res.status}`);
  }
  return res.json();
}

function createAiCardHTML(unit) {
  const isDisliked = state.dislikedIds.includes(unit.id);
  return `
    <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-[#e0e0e0] hover:border-taupe" data-unit-id="${unit.id}">
      <div class="relative overflow-hidden">
        <img
          src="${unit.image}"
          alt="${unit.name} di ${unit.city}"
          loading="lazy"
          referrerpolicy="no-referrer"
          class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500"
        />
        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm rounded-lg px-3 py-1.5 shadow-lg">
          <span class="font-display font-bold text-taupe text-sm">${unit.score}% Kecocokan</span>
        </div>
      </div>
      <div class="p-5">
        <div class="flex items-center justify-between mb-3">
          <span class="font-display font-bold text-xl text-taupe">${formatIDR(unit.priceIdr)}</span>
          <span class="text-sm text-[#666] bg-[#f5f5f5] px-2 py-1 rounded-md">${unit.city || '-'}</span>
        </div>
        <h3 class="font-display font-semibold text-lg text-[#1a1a1a] mb-2 cursor-pointer hover:text-taupe transition-colors" data-action="open-ai-detail" data-unit-id="${unit.id}">
          ${unit.name} · ${unit.typeLabel}
        </h3>
        <div class="flex items-center gap-3 text-sm text-[#666] mb-3">
          <span class="flex items-center gap-1">${unit.bedrooms ?? '-'} KT</span>
          <span class="flex items-center gap-1">${unit.bathrooms ?? '-'} KM</span>
          <span class="flex items-center gap-1">LT ${unit.landArea ?? '-'}m²</span>
        </div>
        <div class="bg-taupe-soft rounded-lg p-3 mb-4">
          <p class="text-sm text-taupe">
            <span class="font-semibold">Skor AI:</span> Cosine ${Math.round((unit.similarity || 0) * 100)}% · Lokasi ${Math.round((unit.locationScore || 0) * 100)}%
          </p>
        </div>
        <button type="button" class="w-full py-2.5 rounded-lg bg-taupe text-white font-display font-semibold hover:bg-taupe-hover transition-colors flex items-center justify-center gap-2" data-action="open-ai-detail" data-unit-id="${unit.id}">
          Lihat Detail
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7" />
          </svg>
        </button>
        <button type="button" class="w-full py-2.5 mt-2 rounded-lg border ${isDisliked ? 'border-red-300 bg-red-50 text-red-600' : 'border-[#e0e0e0] bg-white text-[#666] hover:border-red-300 hover:text-red-600'} font-display font-semibold transition-colors flex items-center justify-center gap-2" data-action="toggle-dislike" data-unit-id="${unit.id}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M10 15v4a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-4M14 15l1.5 8a1 1 0 0 0 1 .9H19a1 1 0 0 0 1-1.1l-1.6-6.4A2 2 0 0 0 16.5 14H14" />
            <path d="M4 15h7l1.5-9.5A1.5 1.5 0 0 1 13 4h1.5" />
          </svg>
          ${isDisliked ? 'Batal Tidak Suka' : 'Tidak Suka'}
        </button>
      </div>
    </article>
  `;
}

function renderAiResults(data) {
  const grid = document.getElementById('topRecommendationsGrid');
  if (!grid) return;

  aiMeta = data.meta || null;
  aiUnits = (data.recommendations || [])
    .filter((rec) => !state.dislikedIds.includes(rec.prema_unit_id))
    .map((rec, i) => {
    const photos = housePhotosFor(rec.prema_unit_id);
    return {
    id: rec.prema_unit_id,
    name: rec.housing_name || 'Unit Hunian',
    typeLabel: rec.property_type || 'Hunian',
    priceIdr: rec.price_idr,
    city: rec.city_regency,
    province: rec.province,
    district: rec.district,
    bedrooms: rec.bedrooms,
    bathrooms: rec.bathrooms,
    landArea: rec.land_area_m2,
    buildingArea: rec.building_area_m2,
    developer: rec.developer_name,
    description: rec.description,
    score: Math.round(rec.recommendation_score || 0),
    similarity: rec.similarity_score,
    locationScore: rec.location_score,
    image: photos[0].src,
    photos,
    raw: rec,
    };
  });

  grid.innerHTML = aiUnits.map(createAiCardHTML).join('');

  const summaryEl = document.getElementById('recommendationSummaryText');
  if (summaryEl && aiMeta) {
    summaryEl.textContent = aiMeta.relaxation_used
      ? `Budget direlaksasi — ${aiMeta.filtered_count} unit cocok dari ${aiMeta.total_dataset.toLocaleString('id-ID')} data.`
      : `${aiMeta.filtered_count.toLocaleString('id-ID')} unit memenuhi preferensimu dari ${aiMeta.total_dataset.toLocaleString('id-ID')} data.`;
  }
}

// Pilih unit lain dari hasil rekomendasi yang paling mirip atributnya
function getSimilarAiUnits(unit, n = 4) {
  return aiUnits
    .filter((u) => u.id !== unit.id && !state.dislikedIds.includes(u.id))
    .map((u) => {
      let sim = 0;
      if (u.city === unit.city) sim += 3;
      if (u.bedrooms === unit.bedrooms) sim += 2;
      if (u.bathrooms === unit.bathrooms) sim += 1;
      if (u.typeLabel === unit.typeLabel) sim += 1;
      const base = Math.max(unit.priceIdr || 1, 1);
      sim += Math.max(0, 2 - (Math.abs((u.priceIdr || 0) - base) / base) * 4);
      return { u, sim };
    })
    .sort((a, b) => b.sim - a.sim)
    .slice(0, n)
    .map((x) => x.u);
}

// State galeri slider yang sedang tampil di modal
let activeGallery = { photos: [], index: 0, name: '' };

function updateGallerySlide() {
  const { photos, index, name } = activeGallery;
  if (!photos.length) return;
  const photo = photos[index];
  const img = document.getElementById('galleryMainImg');
  if (img) {
    img.src = photo.src;
    img.alt = `${photo.label} ${name}`;
  }
  const caption = document.getElementById('galleryCaption');
  if (caption) caption.textContent = `${photo.label} · ${index + 1}/${photos.length}`;
  document.querySelectorAll('[data-gallery-dot]').forEach((dot, i) => {
    dot.classList.toggle('active', i === index);
  });
}

function galleryNavigate(delta) {
  const { photos } = activeGallery;
  if (photos.length < 2) return;
  activeGallery.index = (activeGallery.index + delta + photos.length) % photos.length;
  updateGallerySlide();
}

function openAiUnitDetail(unitId) {
  const unit = aiUnits.find((u) => u.id === unitId);
  if (!unit) return;
  activeGallery = { photos: unit.photos || [], index: 0, name: unit.name };

  const body = document.getElementById('unitDetailBody');
  if (!body) return;

  const breakdownRows = [
    ['Kemiripan Numerik (Cosine)', unit.similarity],
    ['Kecocokan Lokasi', unit.locationScore],
    ['Skor Rekomendasi Akhir', unit.score / 100],
  ]
    .map(
      ([label, val]) => `
      <div class="breakdown-row">
        <div class="breakdown-row-head">
          <span>${label}</span>
          <strong class="tabular-nums">${Math.round((val || 0) * 100)}%</strong>
        </div>
        <div class="weight-track">
          <div class="weight-fill" style="width: ${Math.round((val || 0) * 100)}%"></div>
        </div>
      </div>`
    )
    .join('');

  body.innerHTML = `
    <div class="detail-layout">
      <div class="detail-media">
        <img src="${unit.image}" alt="${unit.name}" class="detail-side-img" referrerpolicy="no-referrer" />
      </div>
      <div class="detail-content">
    <div class="detail-top-meta">
      <div>
        <h2 class="modal-title" id="modalUnitTitle">${unit.name} · ${unit.typeLabel}</h2>
        <p class="modal-subtitle">${unit.district || '-'}, ${unit.city || '-'}, ${unit.province || '-'}</p>
      </div>
      <span class="detail-match-pill tabular-nums">${unit.score}% Kecocokan AI</span>
    </div>

    <p style="margin: 10px 1.5rem 0; color: #666; font-size: 14px;">
      ${unit.developer ? `Dikembangkan oleh ${unit.developer}. ` : ''}ID Unit: ${unit.id}
    </p>

    ${unit.description ? `
    <div style="margin: 14px 1.5rem 0; padding: 14px 16px; background: #faf8f5; border: 1px solid #e0e0e0; border-radius: 12px;">
      <h3 class="detail-breakdown-title" style="margin-bottom: 6px;">Deskripsi Hunian</h3>
      <p style="color: #444; font-size: 14px; line-height: 1.6; margin: 0;">${unit.description}</p>
    </div>` : ''}

    <div class="detail-specs-grid">
      <div>
        <span class="spec-cell-label">Harga Unit</span>
        <span class="spec-cell-val tabular-nums">${formatIDR(unit.priceIdr)}</span>
      </div>
      <div>
        <span class="spec-cell-label">Luas Tanah / Bangunan</span>
        <span class="spec-cell-val tabular-nums">${unit.landArea ?? '-'}m² / ${unit.buildingArea ?? '-'}m²</span>
      </div>
      <div>
        <span class="spec-cell-label">Kamar</span>
        <span class="spec-cell-val tabular-nums">${unit.bedrooms ?? '-'} KT · ${unit.bathrooms ?? '-'} KM</span>
      </div>
      <div>
        <span class="spec-cell-label">Sumber Data</span>
        <span class="spec-cell-val">Dataset PERMATA · ${aiMeta ? aiMeta.total_dataset.toLocaleString('id-ID') : '-'} unit</span>
      </div>
    </div>

    ${unit.photos?.length ? `
    <div style="padding: 0 1.5rem;">
      <h3 class="detail-breakdown-title" style="margin-bottom: 10px;">Galeri Foto Hunian</h3>
      <div class="gallery-slider" data-gallery-root>
        <div class="gallery-viewport">
          <img id="galleryMainImg" src="${unit.photos[0].src}" alt="${unit.photos[0].label} ${unit.name}" loading="lazy" referrerpolicy="no-referrer" class="gallery-main-img" />
          ${unit.photos.length > 1 ? `
          <button type="button" class="gallery-nav gallery-nav-prev" data-gallery-nav="prev" aria-label="Foto sebelumnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
          </button>
          <button type="button" class="gallery-nav gallery-nav-next" data-gallery-nav="next" aria-label="Foto berikutnya">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
          </button>` : ''}
          <span id="galleryCaption" class="gallery-caption">${unit.photos[0].label}</span>
        </div>
        <div id="galleryDots" class="gallery-dots">
          ${unit.photos.map((_, i) => `<button type="button" class="gallery-dot${i === 0 ? ' active' : ''}" data-gallery-dot="${i}" aria-label="Foto ${i + 1}"></button>`).join('')}
        </div>
      </div>
    </div>` : ''}

    <div class="detail-breakdown">
      <h3 class="detail-breakdown-title">Analisis Weighted Cosine Similarity</h3>
      <div class="breakdown-list">${breakdownRows}</div>
    </div>

    ${(() => {
      const similar = getSimilarAiUnits(unit);
      if (!similar.length) return '';
      return `
      <div style="padding: 0 1.5rem 1rem;">
        <h3 class="detail-breakdown-title" style="margin-bottom: 10px;">Hunian Serupa</h3>
        <div class="flex gap-3 overflow-x-auto pb-2">
          ${similar
            .map(
              (s) => `
            <button type="button" data-action="open-ai-detail" data-unit-id="${s.id}"
              class="shrink-0 w-44 text-left bg-white border border-[#e0e0e0] rounded-xl overflow-hidden hover:border-taupe hover:shadow-md transition-all">
              <img src="${s.image}" alt="${s.name}" loading="lazy" referrerpolicy="no-referrer" class="w-full h-28 object-cover" />
              <div class="p-3">
                <p class="font-display font-semibold text-sm text-[#1a1a1a] truncate">${s.name}</p>
                <p class="text-xs text-[#666] mt-0.5">${s.city || '-'}</p>
                <p class="font-display font-bold text-sm text-taupe mt-1 tabular-nums">${formatIDR(s.priceIdr)}</p>
                <p class="text-xs text-taupe font-semibold mt-0.5">${s.score}% Kecocokan</p>
              </div>
            </button>`
            )
            .join('')}
        </div>
      </div>`;
    })()}

    <div class="detail-footer-actions">
      <button type="button" class="btn btn-primary" data-close-modal="unitDetailModal">
        Selesai Meninjau
      </button>
    </div>
      </div>
    </div>
  `;

  openModal('unitDetailModal');
}

/* ==========================================================================
   Rendering UI
   ========================================================================== */
function createPropertyCardHTML(unit) {
  const isDisliked = state.dislikedIds.includes(unit.id);
  const formattedPrice = formatRupiahJuta(unit.priceJuta);

  return `
    <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-[#e0e0e0] hover:border-taupe" data-unit-id="${unit.id}">
      <div class="relative overflow-hidden cursor-pointer" data-action="open-detail" data-unit-id="${unit.id}">
        <img
          src="${unit.image}"
          alt="${unit.name} ${unit.typeLabel} di ${unit.district}"
          loading="lazy"
          referrerpolicy="no-referrer"
          class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500"
        />
        <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm rounded-lg px-3 py-1.5 shadow-lg">
          <span class="font-display font-bold text-taupe text-sm">${unit.match.percent}% Kecocokan</span>
        </div>
      </div>
      <div class="p-5">
        <div class="flex items-center justify-between mb-3">
          <span class="font-display font-bold text-xl text-taupe">${formattedPrice}</span>
          <span class="text-sm text-[#666] bg-[#f5f5f5] px-2 py-1 rounded-md">${unit.district}</span>
        </div>
        <h3 class="font-display font-semibold text-lg text-[#1a1a1a] mb-2 cursor-pointer hover:text-taupe transition-colors" data-action="open-detail" data-unit-id="${unit.id}">
          ${unit.name} · ${unit.typeLabel}
        </h3>
        <div class="flex items-center gap-3 text-sm text-[#666] mb-3">
          <span class="flex items-center gap-1">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 7v11M22 11v7M2 14h20M6 10h6v4H6z" />
            </svg>
            ${unit.bedrooms} KT
          </span>
          <span class="flex items-center gap-1">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
            </svg>
            ${unit.bathrooms} KM
          </span>
          <span class="flex items-center gap-1">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="3" width="18" height="18" rx="2" />
            </svg>
            LT ${unit.landArea}m²
          </span>
        </div>
        <div class="bg-taupe-soft rounded-lg p-3 mb-4">
          <p class="text-sm text-taupe">
            <span class="font-semibold">Cocok karena:</span> ${unit.match.reasonText}
          </p>
        </div>
        <button type="button" class="w-full py-2.5 rounded-lg bg-taupe text-white font-display font-semibold hover:bg-taupe-hover transition-colors flex items-center justify-center gap-2" data-action="open-detail" data-unit-id="${unit.id}">
          Lihat Detail & Simulasi KPR
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M5 12h14M12 5l7 7-7 7" />
          </svg>
        </button>
        <button type="button" class="w-full py-2.5 mt-2 rounded-lg border ${isDisliked ? 'border-red-300 bg-red-50 text-red-600' : 'border-[#e0e0e0] bg-white text-[#666] hover:border-red-300 hover:text-red-600'} font-display font-semibold transition-colors flex items-center justify-center gap-2" data-action="toggle-dislike" data-unit-id="${unit.id}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M10 15v4a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-4M14 15l1.5 8a1 1 0 0 0 1 .9H19a1 1 0 0 0 1-1.1l-1.6-6.4A2 2 0 0 0 16.5 14H14" />
            <path d="M4 15h7l1.5-9.5A1.5 1.5 0 0 1 13 4h1.5" />
          </svg>
          ${isDisliked ? 'Batal Tidak Suka' : 'Tidak Suka'}
        </button>
      </div>
    </article>
  `;
}

function renderHeroMetrics(ranked) {
  const topUnit = ranked[0];
  const heroScoreEl = document.getElementById('heroMatchScore');
  const heroCaptionEl = document.getElementById('heroMatchCaption');
  const heroTagsEl = document.getElementById('heroAgentTags');

  if (heroScoreEl && topUnit) {
    heroScoreEl.textContent = `${topUnit.match.percent}%`;
  }
  if (heroCaptionEl && topUnit) {
    heroCaptionEl.textContent = `Kecocokan AI · ${topUnit.typeLabel}/${topUnit.landArea}`;
  }
  if (heroTagsEl) {
    const activeTags = state.preferences.facilities.slice(0, 2);
    const displayTags = [
      ...activeTags.map((t) => t.replace('Taman & Jogging Track', 'Taman Cluster').replace('Dekat Stasiun/Tol', 'Dekat Stasiun')),
      'Budget Fit',
    ].slice(0, 3);
    heroTagsEl.innerHTML = displayTags.map((t) => `<span class="agent-tag">${t}</span>`).join('');
  }
}

function renderRecommendations(ranked) {
  const grid = document.getElementById('topRecommendationsGrid');
  if (!grid) return;

  // Jika ada hasil dari FastAPI AI engine, tampilkan itu
  if (aiUnits.length > 0) {
    grid.innerHTML = aiUnits.map(createAiCardHTML).join('');
    return;
  }

  const topThree = ranked.slice(0, 3);
  grid.innerHTML = topThree.map(createPropertyCardHTML).join('');

  const summaryEl = document.getElementById('recommendationSummaryText');
  if (summaryEl) {
    const locLabel = state.preferences.location === 'Semua' ? 'Semua Jabodetabek' : state.preferences.location;
    summaryEl.textContent = `Menampilkan 3 kecocokan tertinggi untuk area ${locLabel} (${formatRupiahJuta(state.preferences.budgetMin)} – ${formatRupiahJuta(state.preferences.budgetMax)}).`;
  }

  const statusEl = document.getElementById('agentStatusIndicator');
  if (statusEl) {
    statusEl.innerHTML =
      state.interactions > 0
        ? `<span class="agent-status-text">Learning Agent: Terkalibrasi (${state.interactions} interaksi)</span>`
        : `<span class="agent-status-text">Learning Agent: Menyesuaikan Bobot</span>`;
  }
}

function renderAgentWeights() {
  const container = document.getElementById('agentWeightsContainer');
  if (!container) return;

  container.innerHTML = Object.entries(state.weights)
    .map(([key, val]) => {
      const pct = Math.round(val * 100);
      return `
        <div class="weight-item">
          <div class="weight-label-row">
            <span>${WEIGHT_LABELS[key]}</span>
            <span class="tabular-nums">${pct}%</span>
          </div>
          <div class="weight-track">
            <div class="weight-fill" style="width: ${Math.min(100, pct * 2.2)}%"></div>
          </div>
        </div>
      `;
    })
    .join('');

  const interactionsEl = document.getElementById('metricInteractionsCount');
  if (interactionsEl) {
    interactionsEl.textContent = `${state.interactions} Interaksi`;
  }

  const historyBadge = document.getElementById('historyCount');
  if (historyBadge) {
    const count = state.history.length;
    historyBadge.textContent = String(count);
    historyBadge.hidden = count === 0;
  }
}

function parseRooms(rooms) {
  const match = String(rooms || '').match(/(\d)KT-(\d)KM/);
  return {
    bedrooms: match ? Number(match[1]) : 2,
    bathrooms: match ? Number(match[2]) : 1,
  };
}

function syncFormUIWithPreferences() {
  const { location, budgetMin, budgetMax, rooms, facilities, notes } = state.preferences;

  const locSelect = document.getElementById('locationSelect');
  if (locSelect) locSelect.value = location;

  const { bedrooms, bathrooms } = parseRooms(rooms);
  const bedroomsSelect = document.getElementById('bedroomsSelect');
  const bathroomsSelect = document.getElementById('bathroomsSelect');
  if (bedroomsSelect) bedroomsSelect.value = String(bedrooms);
  if (bathroomsSelect) bathroomsSelect.value = String(bathrooms);

  const minInput = document.getElementById('budgetMin');
  const maxInput = document.getElementById('budgetMax');
  if (minInput) minInput.value = String(budgetMin);
  if (maxInput) maxInput.value = String(budgetMax);
  updateBudgetSliderUI();

  document.querySelectorAll('#facilityChipGroup .choice-chip').forEach((btn) => {
    btn.classList.toggle('is-selected', facilities.includes(btn.dataset.facility));
  });

  const notesInput = document.getElementById('aiNotesInput');
  if (notesInput) notesInput.value = notes;

  const summaryMeta = document.getElementById('activeFilterSummary');
  if (summaryMeta) {
    const locText = location === 'Semua' ? 'Seluruh Indonesia' : formatLocationName(location);
    const roomText = rooms.replace('-', ' · ').replace('KT', ' KT').replace('KM', ' KM');
    summaryMeta.textContent = `${locText} · ${roomText}`;
  }
}

function updateBudgetSliderUI() {
  const minInput = document.getElementById('budgetMin');
  const maxInput = document.getElementById('budgetMax');
  const readout = document.getElementById('budgetReadout');
  const trackFill = document.getElementById('rangeTrackFill');
  const minThumb = document.getElementById('budgetMinThumb');
  const maxThumb = document.getElementById('budgetMaxThumb');
  const wrap = document.getElementById('dualRangeWrap');
  if (!minInput || !maxInput || !readout || !trackFill) return;

  const minBound = Number(minInput.min);
  const maxBound = Number(minInput.max);
  const minVal = state.preferences.budgetMin;
  const maxVal = state.preferences.budgetMax;

  readout.textContent = `${formatRupiahJuta(minVal)} – ${formatRupiahJuta(maxVal)}`;

  // Posisi thumb & fill dalam piksel, di-clamp agar tidak keluar dari wrap
  const wrapWidth = wrap ? wrap.clientWidth : 0;
  const thumbHalf = 8; // thumb w-4 (16px)
  const usable = Math.max(wrapWidth - thumbHalf * 2, 1);
  const toX = (val) => thumbHalf + ((val - minBound) / (maxBound - minBound)) * usable;
  const xMin = toX(minVal);
  const xMax = toX(maxVal);

  if (wrapWidth > 0) {
    trackFill.style.left = `${xMin}px`;
    trackFill.style.width = `${Math.max(0, xMax - xMin)}px`;
    if (minThumb) minThumb.style.left = `${xMin - thumbHalf}px`;
    if (maxThumb) maxThumb.style.left = `${xMax - thumbHalf}px`;
  }

  const leftPct = ((minVal - minBound) / (maxBound - minBound)) * 100;
  const rightPct = ((maxVal - minBound) / (maxBound - minBound)) * 100;

  // Update clip-path for inputs - budgetMin covers left side up to its value, budgetMax covers right side from its value
  minInput.style.clipPath = `inset(0 ${100 - leftPct}% 0 0)`;
  maxInput.style.clipPath = `inset(0 0 0 ${rightPct}%)`;
}

function renderAll() {
  syncFormUIWithPreferences();
  const ranked = getRankedProperties();
  renderHeroMetrics(ranked);
  renderRecommendations(ranked);
  renderAgentWeights();
}

/* ==========================================================================
   Modals (Unit Detail, History, Consultation Wizard)
   ========================================================================== */
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  modal.classList.remove('hidden');
  document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  modal.classList.add('hidden');
  document.body.style.overflow = '';
}

function openUnitDetail(unitId) {
  const ranked = getRankedProperties();
  const unit = ranked.find((u) => u.id === unitId);
  if (!unit) return;

  // Catat interaksi ringan pada Learning Agent saat pengguna membuka detail
  adaptAgentWeights(unit, 0.015);

  const refreshed = getRankedProperties().find((u) => u.id === unitId) || unit;

  // Simulasi KPR (DP 15%, tenor 15 tahun, bunga efektif 7.25%/tahun)
  const loanPrincipal = refreshed.priceJuta * 0.85 * 1_000_000;
  const monthlyRate = 0.0725 / 12;
  const months = 15 * 12;
  const monthlyInstallment =
    (loanPrincipal * monthlyRate * Math.pow(1 + monthlyRate, months)) /
    (Math.pow(1 + monthlyRate, months) - 1);
  const kprFormatted = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(monthlyInstallment);

  const body = document.getElementById('unitDetailBody');
  if (!body) return;

  body.innerHTML = `
    <div class="detail-layout">
      <div class="detail-media">
        <img src="${refreshed.image}" alt="${refreshed.name}" class="detail-side-img" referrerpolicy="no-referrer" />
      </div>
      <div class="detail-content">
    <div class="detail-top-meta">
      <div>
        <h2 class="modal-title" id="modalUnitTitle">${refreshed.name} · ${refreshed.typeLabel}</h2>
        <p class="modal-subtitle">${refreshed.district}, ${refreshed.city}</p>
      </div>
      <span class="detail-match-pill tabular-nums">${refreshed.match.percent}% Kecocokan AI</span>
    </div>

    <p style="margin: 10px 0 0; color: var(--ink-secondary); font-size: 14px;">
      ${refreshed.description}
    </p>

    <div class="detail-specs-grid">
      <div>
        <span class="spec-cell-label">Harga Unit</span>
        <span class="spec-cell-val tabular-nums">${formatRupiahJuta(refreshed.priceJuta)}</span>
      </div>
      <div>
        <span class="spec-cell-label">Luas Tanah / Bangunan</span>
        <span class="spec-cell-val tabular-nums">${refreshed.landArea}m² / ${refreshed.buildingArea}m²</span>
      </div>
      <div>
        <span class="spec-cell-label">Kamar</span>
        <span class="spec-cell-val tabular-nums">${refreshed.bedrooms} KT · ${refreshed.bathrooms} KM</span>
      </div>
      <div>
        <span class="spec-cell-label">Fasilitas Utama</span>
        <span class="spec-cell-val">${refreshed.facilities.length} Fitur</span>
      </div>
    </div>

    <div class="detail-breakdown">
      <h3 class="detail-breakdown-title">Analisis Skor Content-Based Filtering</h3>
      <div class="breakdown-list">
        ${Object.entries(refreshed.match.breakdown)
          .map(
            ([k, score]) => `
          <div class="breakdown-row">
            <div class="breakdown-row-head">
              <span>${WEIGHT_LABELS[k]}</span>
              <strong class="tabular-nums">${score}%</strong>
            </div>
            <div class="weight-track">
              <div class="weight-fill" style="width: ${score}%"></div>
            </div>
          </div>
        `
          )
          .join('')}
      </div>
    </div>

    <div class="kpr-box">
      <div>
        <span class="spec-cell-label">Estimasi Cicilan KPR (DP 15%, Tenor 15 Thn)</span>
        <strong class="spec-cell-val tabular-nums">${kprFormatted} / bulan</strong>
      </div>
      <span style="font-size: 12px; color: var(--ink-muted);">Asumsi suku bunga 7,25% p.a.</span>
    </div>

    <div class="detail-footer-actions">
      <button type="button" class="btn btn-primary" data-close-modal="unitDetailModal">
        Selesai Meninjau
      </button>
    </div>
      </div>
    </div>
  `;

  openModal('unitDetailModal');
}

function formatHistoryTime(timestamp) {
  const date = new Date(timestamp);
  if (Number.isNaN(date.getTime())) return `Disimpan pukul ${timestamp}`;
  return `Disimpan ${date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' })} pukul ${date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}`;
}

function renderHistoryModal() {
  const body = document.getElementById('historyModalBody');
  if (!body) return;

  let html = '';

  if (state.history.length > 0) {
    html += `<strong style="font-size: 13px; color: var(--ink-secondary); margin-top: 6px;">Riwayat Konfigurasi Pencarian</strong>`;
    html += state.history
      .map(
        (h) => `
      <div class="history-entry">
        <div>
          <div class="history-entry-title">${h.preferences.location} · ${h.preferences.rooms || ''}</div>
          <div class="history-entry-meta tabular-nums">
            ${formatRupiahJuta(h.preferences.budgetMin)} – ${formatRupiahJuta(h.preferences.budgetMax)} · ${formatHistoryTime(h.timestamp)}
          </div>
        </div>
        <button type="button" class="btn btn-outline btn-sm" data-action="restore-history" data-history-id="${h.id}">
          Terapkan
        </button>
      </div>
    `
      )
      .join('');
  }

  if (!html) {
    html = `
      <div style="padding: 18px; text-align: center; color: var(--ink-secondary); font-size: 14px;">
        Belum ada riwayat pencarian. Klik <strong>Cari Rekomendasi Cerdas</strong> untuk memulai.
      </div>
    `;
  }

  body.innerHTML = html;
}

/* ==========================================================================
   Event Listeners & Initialization
   ========================================================================== */
function bindEvents() {
  // Sidebar toggle
  const sidebarToggle = document.getElementById('btnSidebarToggle');
  const sidebarClose = document.getElementById('btnSidebarClose');
  const sidebar = document.getElementById('sidebar');
  const sidebarOverlay = document.getElementById('sidebarOverlay');

  function openSidebar() {
    sidebar.classList.remove('hidden');
    sidebarOverlay.classList.remove('hidden');
    setTimeout(() => sidebar.classList.remove('translate-x-full'), 10);
    sidebarToggle.setAttribute('aria-expanded', 'true');
  }

  function closeSidebar() {
    sidebar.classList.add('translate-x-full');
    setTimeout(() => {
      sidebar.classList.add('hidden');
      sidebarOverlay.classList.add('hidden');
    }, 300);
    sidebarToggle.setAttribute('aria-expanded', 'false');
  }

  if (sidebarToggle && sidebar && sidebarOverlay) {
    sidebarToggle.addEventListener('click', openSidebar);
    sidebarOverlay.addEventListener('click', closeSidebar);
  }

  if (sidebarClose) {
    sidebarClose.addEventListener('click', closeSidebar);
  }

  // Logout button
  const logoutBtn = document.getElementById('btnLogout');
  if (logoutBtn) {
    logoutBtn.addEventListener('click', () => {
      if (confirm('Apakah Anda yakin ingin keluar?')) {
        const form = logoutBtn.closest('form');
        if (form) {
          form.submit();
        } else {
          window.location.href = '/login';
        }
      }
    });
  }

  // Location select
  document.getElementById('locationSelect')?.addEventListener('change', (e) => {
    state.preferences.location = e.target.value;
    persistState();
    renderAll();
  });

  // Dual-handle Budget Range Slider (custom pointer drag)
  const budgetMinEl = document.getElementById('budgetMin');
  const budgetMaxEl = document.getElementById('budgetMax');
  const dualRangeWrap = document.getElementById('dualRangeWrap');
  const BUDGET_MIN_BOUND = 300;
  const BUDGET_MAX_BOUND = 2500;
  const MIN_GAP = 100;
  let dragHandle = null;

  function budgetValueFromX(clientX) {
    const rect = dualRangeWrap.getBoundingClientRect();
    const pct = Math.min(1, Math.max(0, (clientX - rect.left) / rect.width));
    return (
      Math.round((BUDGET_MIN_BOUND + pct * (BUDGET_MAX_BOUND - BUDGET_MIN_BOUND)) / 25) * 25
    );
  }

  function syncBudgetInputs() {
    if (budgetMinEl) budgetMinEl.value = String(state.preferences.budgetMin);
    if (budgetMaxEl) budgetMaxEl.value = String(state.preferences.budgetMax);
  }

  function applyBudgetDrag(val) {
    if (dragHandle === 'min') {
      state.preferences.budgetMin = Math.min(
        Math.max(BUDGET_MIN_BOUND, val),
        state.preferences.budgetMax - MIN_GAP
      );
    } else {
      state.preferences.budgetMax = Math.max(
        Math.min(BUDGET_MAX_BOUND, val),
        state.preferences.budgetMin + MIN_GAP
      );
    }
    syncBudgetInputs();
    renderAll();
  }

  dualRangeWrap?.addEventListener('pointerdown', (e) => {
    if (e.button !== 0) return;
    const val = budgetValueFromX(e.clientX);
    const distMin = Math.abs(val - state.preferences.budgetMin);
    const distMax = Math.abs(val - state.preferences.budgetMax);
    dragHandle = distMin <= distMax ? 'min' : 'max';
    applyBudgetDrag(val);
    dualRangeWrap.setPointerCapture(e.pointerId);
    e.preventDefault();
  });

  dualRangeWrap?.addEventListener('pointermove', (e) => {
    if (dragHandle) applyBudgetDrag(budgetValueFromX(e.clientX));
  });

  ['pointerup', 'pointercancel'].forEach((evt) => {
    dualRangeWrap?.addEventListener(evt, () => {
      dragHandle = null;
    });
  });

  // Room Configuration selects (Kamar Tidur & Mandi)
  const syncRoomsFromSelects = () => {
    const b = document.getElementById('bedroomsSelect')?.value || '2';
    const m = document.getElementById('bathroomsSelect')?.value || '1';
    state.preferences.rooms = `${b}KT-${m}KM`;
    persistState();
    renderAll();
  };
  document.getElementById('bedroomsSelect')?.addEventListener('change', syncRoomsFromSelects);
  document.getElementById('bathroomsSelect')?.addEventListener('change', syncRoomsFromSelects);

  // Facilities multi-select chips
  document.getElementById('facilityChipGroup')?.addEventListener('click', (e) => {
    const chip = e.target.closest('.choice-chip');
    if (!chip) return;
    const fac = chip.dataset.facility;
    const exists = state.preferences.facilities.includes(fac);
    if (exists) {
      state.preferences.facilities = state.preferences.facilities.filter((f) => f !== fac);
    } else {
      state.preferences.facilities = [...state.preferences.facilities, fac];
    }
    persistState();
    renderAll();
  });

  // AI Notes live input
  document.getElementById('aiNotesInput')?.addEventListener('input', (e) => {
    state.preferences.notes = e.target.value;
    persistState();
    renderAll();
  });

  // Form submit: Cari Rekomendasi Cerdas (via FastAPI AI engine)
  document.getElementById('preferenceForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    recordPreferenceHistory();
    persistState();

    const btn = document.getElementById('btnFindRecommendations');
    const originalLabel = btn ? btn.innerHTML : '';
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<span>Menganalisis 82rb+ unit…</span>';
    }

    try {
      const data = await fetchAiRecommendations();
      // Simpan hasil agar juga tampil di halaman Home, lalu render di halaman ini
      sessionStorage.setItem('prema_ai_results_v1', JSON.stringify(data));
      renderAiResults(data);
      document.getElementById('rekomendasi')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      showToast(
        data.meta?.relaxation_used
          ? 'Budget direlaksasi — menampilkan kandidat terdekat.'
          : `Rekomendasi AI ditemukan dari ${data.meta?.total_dataset?.toLocaleString('id-ID') || ''} unit.`
      );
    } catch (err) {
      console.error('AI engine error:', err);
      aiUnits = [];
      aiMeta = null;
      renderAll();
      showToast('Mesin AI tidak tersedia — menampilkan rekomendasi lokal.');
    } finally {
      if (btn) {
        btn.disabled = false;
        btn.innerHTML = originalLabel;
      }
    }
  });

  // Reset parameters
  document.getElementById('btnResetParams')?.addEventListener('click', () => {
    state.preferences = {
      ...DEFAULT_PREFERENCES,
      facilities: [...DEFAULT_PREFERENCES.facilities],
    };
    persistState();
    renderAll();
    showToast('Parameter dikembalikan ke konfigurasi awal.');
  });

  // Reset Learning Agent Weights
  document.getElementById('btnResetAgentWeights')?.addEventListener('click', () => {
    state.weights = { ...DEFAULT_WEIGHTS };
    state.interactions = 0;
    persistState();
    renderAll();
    showToast('Bobot Learning Agent berhasil dikalibrasi ulang.');
  });

  // Swipe galeri foto dengan sentuhan (mobile)
  let galleryTouchX = null;
  document.addEventListener('touchstart', (e) => {
    galleryTouchX = e.target.closest?.('[data-gallery-root]') ? e.touches[0].clientX : null;
  }, { passive: true });
  document.addEventListener('touchend', (e) => {
    if (galleryTouchX === null) return;
    const dx = e.changedTouches[0].clientX - galleryTouchX;
    galleryTouchX = null;
    if (Math.abs(dx) > 40 && e.target.closest?.('[data-gallery-root]')) {
      galleryNavigate(dx < 0 ? 1 : -1);
    }
  }, { passive: true });

  // Delegated clicks for property cards & modal actions
  document.addEventListener('click', (e) => {
    const closeBtn = e.target.closest('[data-close-modal]');
    if (closeBtn) {
      closeModal(closeBtn.dataset.closeModal);
      return;
    }

    if (e.target.classList.contains('modal-backdrop')) {
      closeModal(e.target.id);
      return;
    }

    const galleryNavBtn = e.target.closest('[data-gallery-nav]');
    if (galleryNavBtn) {
      galleryNavigate(galleryNavBtn.dataset.galleryNav === 'next' ? 1 : -1);
      return;
    }

    const galleryDot = e.target.closest('[data-gallery-dot]');
    if (galleryDot) {
      activeGallery.index = Number(galleryDot.dataset.galleryDot) || 0;
      updateGallerySlide();
      return;
    }

    const actionEl = e.target.closest('[data-action]');
    if (!actionEl) return;

    const action = actionEl.dataset.action;
    const unitId = actionEl.dataset.unitId;

    if (action === 'open-detail') {
      openUnitDetail(unitId);
      return;
    }

    if (action === 'open-ai-detail') {
      openAiUnitDetail(unitId);
      return;
    }

    if (action === 'toggle-dislike') {
      e.stopPropagation();
      const isAiUnit = aiUnits.some((u) => u.id === unitId);
      const unit = isAiUnit
        ? aiUnits.find((u) => u.id === unitId)
        : PROPERTIES.find((p) => p.id === unitId);
      if (!unit) return;

      const alreadyDisliked = state.dislikedIds.includes(unitId);
      if (alreadyDisliked) {
        state.dislikedIds = state.dislikedIds.filter((id) => id !== unitId);
        persistState();
        renderAll();
        syncDislikeToServer(unit, isAiUnit, false);
        showToast(`${unit.name} dihapus dari daftar tidak suka.`);
      } else {
        state.dislikedIds = [...state.dislikedIds, unitId];
        if (!isAiUnit) {
          adaptAgentWeights(unit, -0.05);
        } else {
          persistState();
          renderAll();
        }
        syncDislikeToServer(unit, isAiUnit, true);
        showToast(`Tidak suka dicatat untuk ${unit.name}.`);
      }

      // Refresh rekomendasi AI agar unit yang di-dislike hilang / yang dibatalkan muncul kembali
      if (isAiUnit) {
        fetchAiRecommendations()
          .then((data) => {
            sessionStorage.setItem('prema_ai_results_v1', JSON.stringify(data));
            renderAiResults(data);
          })
          .catch(() => {});
      }
      return;
    }

    if (action === 'restore-history') {
      const hId = Number(actionEl.dataset.historyId);
      const entry = state.history.find((h) => h.id === hId);
      if (entry) {
        state.preferences = {
          ...entry.preferences,
          facilities: [...entry.preferences.facilities],
        };
        delete state.preferences.type;
        persistState();
        renderAll();
        closeModal('historyModal');
        showToast('Konfigurasi preferensi dari riwayat telah diterapkan.');
      }
    }
  });

  // History modal triggers
  ['btnOpenHistory', 'btnOpenHistoryMobile'].forEach((id) => {
    document.getElementById(id)?.addEventListener('click', () => {
      if (mobileDrawer) mobileDrawer.hidden = true;
      renderHistoryModal();
      openModal('historyModal');
    });
  });

  // Consult modal triggers
  ['btnOpenConsult', 'btnOpenConsultMobile', 'btnOpenConsultAbout'].forEach((id) => {
    document.getElementById(id)?.addEventListener('click', () => {
      if (mobileDrawer) mobileDrawer.hidden = true;
      openModal('consultModal');
    });
  });

  // Consult Wizard Submit
  document.getElementById('consultWizardForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const persona = document.getElementById('consultPersona').value;
    const region = document.getElementById('consultRegion').value;
    const tier = document.getElementById('consultBudgetTier').value;

    const budgetMap = {
      starter: [350, 650],
      mid: [450, 900],
      upper: [850, 1500],
      premium: [1300, 2500],
    };
    const [bMin, bMax] = budgetMap[tier] || [450, 900];

    state.preferences.location = region;
    state.preferences.budgetMin = bMin;
    state.preferences.budgetMax = bMax;

    if (persona === 'young-couple') {
      state.preferences.rooms = '2KT-1KM';
      state.preferences.facilities = ['Dekat Stasiun/Tol', 'Bebas Banjir', 'One Gate System'];
      state.preferences.notes = 'akses stasiun tol minimalis';
    } else if (persona === 'growing-family') {
      state.preferences.rooms = '3KT-2KM';
      state.preferences.facilities = ['Bebas Banjir', 'One Gate System', 'Taman & Jogging Track'];
      state.preferences.notes = 'keluarga taman sekolah aman';
    } else if (persona === 'remote-worker') {
      state.preferences.rooms = '3KT-2KM';
      state.preferences.facilities = ['Smart Home', 'Bebas Banjir', 'Taman & Jogging Track'];
      state.preferences.notes = 'butuh ruang kerja pencahayaan alami';
    } else {
      state.preferences.rooms = '4KT-3KM';
      state.preferences.facilities = [
        'Dekat Stasiun/Tol',
        'Bebas Banjir',
        'One Gate System',
        'Smart Home',
        'Taman & Jogging Track',
      ];
      state.preferences.notes = 'luas keluarga besar smart home';
    }

    recordPreferenceHistory();
    persistState();
    renderAll();
    closeModal('consultModal');
    document.getElementById('rekomendasi')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    showToast('Profil konsultasi AI berhasil diterapkan ke rekomendasi.');
  });

  // Recalculate slider thumb positions on viewport resize
  window.addEventListener('resize', () => updateBudgetSliderUI());

  // Escape key closes open modal
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      ['unitDetailModal', 'historyModal', 'consultModal'].forEach(closeModal);
    }
  });
}

/* ==========================================================================
   Boot
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
  loadSavedState();
  bindEvents();
  renderAll();
  loadAiLocations();
  loadDislikesFromServer();

  // Tampilkan kembali hasil rekomendasi AI terakhir (mis. setelah pindah halaman)
  try {
    const cached = sessionStorage.getItem('prema_ai_results_v1');
    if (cached) {
      renderAiResults(JSON.parse(cached));
      if (aiMeta?.relaxation_used) {
        showToast('Budget direlaksasi — menampilkan kandidat terdekat.');
      }
    }
  } catch {
    // Abaikan cache rusak
  }
});
