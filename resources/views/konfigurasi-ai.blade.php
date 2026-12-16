@extends('layouts.app')

@section('title', 'Konfigurasi AI — PREMA')

@section('meta')
    <meta name="description" content="Konfigurasi preferensi AI untuk sistem rekomendasi tipe rumah dan unit hunian cerdas berbasis Content-Based Filtering dan Learning Agent.">
@endsection

@section('content')
    @include('partials.header', ['active' => 'konfigurasi'])
    @include('partials.sidebar', ['active' => 'konfigurasi'])

    <main class="min-h-screen bg-gradient-to-b from-bg-canvas to-bg-canvas-dark">
        <!-- Page Header -->
        <section class="py-8 bg-white border-b border-[#e0e0e0]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="p-2 rounded-lg border border-[#e0e0e0] bg-white hover:bg-[#f5f5f5] transition-colors" aria-label="Kembali">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5M12 19l-7-7 7-7" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="font-display font-bold text-2xl text-[#1a1a1a]">Konfigurasi Preferensi AI</h1>
                        <p class="text-[#666]">Atur parameter untuk sistem rekomendasi Content-Based Filtering</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- AI Preference Configurator Section -->
        <section class="py-16" id="preferensi">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-lg border border-[#e0e0e0] p-6 md:p-8">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-8">
                        <div>
                            <h2 class="font-display font-bold text-2xl text-[#1a1a1a] mb-2">Konfigurasi Preferensi AI</h2>
                            <p class="text-[#666]">
                                Isi parameter awal untuk menghitung skor kemiripan Content-Based Filtering.
                            </p>
                        </div>
                        <div class="px-3 py-1.5 bg-taupe-soft text-taupe text-sm rounded-lg" id="activeFilterSummary">
                            Bekasi, Jawa Barat · 2 KT · 1 KM
                        </div>
                    </div>

                    <form id="preferenceForm" class="space-y-6" novalidate>
                        <div class="grid md:grid-cols-2 gap-6">
                            <!-- Field 1: Lokasi -->
                            <div>
                                <label for="locationSelect" class="flex items-center gap-2 text-sm font-medium text-[#1a1a1a] mb-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    <span>Lokasi / Kawasan Pilihan</span>
                                </label>
                                <select id="locationSelect" name="location" class="w-full px-4 py-2.5 rounded-lg border border-[#e0e0e0] bg-white text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-taupe focus:border-transparent">
                                    <option value="Semua">Semua Kawasan Indonesia</option>
                                </select>
                            </div>

                            <!-- Field 2: Rentang Anggaran -->
                            <div>
                                <div class="flex items-center gap-2 text-sm font-medium text-[#1a1a1a] mb-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="6" width="20" height="12" rx="2" />
                                        <circle cx="12" cy="12" r="2" />
                                    </svg>
                                    <span>Rentang Anggaran (Budget)</span>
                                </div>
                                <div class="font-display font-semibold text-taupe mb-2" id="budgetReadout">
                                    Rp 450 Juta – Rp 900 Juta
                                </div>
                                <div class="relative h-8 cursor-pointer" id="dualRangeWrap">
                                    <div class="absolute top-1/2 left-0 right-0 h-1 bg-[#e0e0e0] -translate-y-1/2"></div>
                                    <div class="absolute top-1/2 left-0 h-1 bg-taupe -translate-y-1/2" id="rangeTrackFill"></div>
                                    <input
                                        type="range"
                                        id="budgetMin"
                                        min="300"
                                        max="2500"
                                        step="25"
                                        value="450"
                                        class="absolute top-0 left-0 w-full h-8 opacity-0 pointer-events-none"
                                        aria-label="Anggaran minimum dalam juta rupiah"
                                    />
                                    <input
                                        type="range"
                                        id="budgetMax"
                                        min="300"
                                        max="2500"
                                        step="25"
                                        value="900"
                                        class="absolute top-0 left-0 w-full h-8 opacity-0 pointer-events-none"
                                        aria-label="Anggaran maksimum dalam juta rupiah"
                                    />
                                    <div class="absolute top-1/2 -translate-y-1/2 w-4 h-4 bg-taupe rounded-full shadow-md border-2 border-white pointer-events-none" id="budgetMinThumb" style="left: 0%"></div>
                                    <div class="absolute top-1/2 -translate-y-1/2 w-4 h-4 bg-taupe rounded-full shadow-md border-2 border-white pointer-events-none" id="budgetMaxThumb" style="left: 0%"></div>
                                </div>
                                <div class="flex justify-between text-xs text-[#666] mt-1">
                                    <span>Rp 300 Juta</span>
                                    <span>Rp 2,5 Miliar</span>
                                </div>
                            </div>

                            <!-- Field 3: Kamar Tidur & Mandi -->
                            <div>
                                <span class="flex items-center gap-2 text-sm font-medium text-[#1a1a1a] mb-2">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M2 7v11M22 11v7M2 14h20M6 10h6v4H6z" />
                                    </svg>
                                    <span>Kamar Tidur &amp; Mandi</span>
                                </span>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label for="bedroomsSelect" class="block text-xs text-[#666] mb-1">Kamar Tidur</label>
                                        <select id="bedroomsSelect" class="w-full px-3 py-2.5 rounded-lg border border-[#e0e0e0] bg-white text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-taupe focus:border-transparent">
                                            @for ($i = 1; $i <= 6; $i++)
                                                <option value="{{ $i }}">{{ $i }} KT</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div>
                                        <label for="bathroomsSelect" class="block text-xs text-[#666] mb-1">Kamar Mandi</label>
                                        <select id="bathroomsSelect" class="w-full px-3 py-2.5 rounded-lg border border-[#e0e0e0] bg-white text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-taupe focus:border-transparent">
                                            @for ($i = 1; $i <= 6; $i++)
                                                <option value="{{ $i }}">{{ $i }} KM</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Field 4: Catatan Khusus -->
                        <div>
                            <label for="aiNotesInput" class="flex items-center gap-2 text-sm font-medium text-[#1a1a1a] mb-2">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                </svg>
                                <span>Catatan Khusus untuk AI</span>
                            </label>
                            <textarea
                                id="aiNotesInput"
                                class="w-full px-4 py-2.5 rounded-lg border border-[#e0e0e0] bg-white text-[#1a1a1a] focus:outline-none focus:ring-2 focus:ring-taupe focus:border-transparent resize-none"
                                rows="3"
                                placeholder="Contoh: butuh ruang kerja, pencahayaan alami maksimal, dekat sekolah..."
                            ></textarea>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-3 pt-4">
                            <button type="button" class="px-6 py-2.5 rounded-lg border border-[#e0e0e0] bg-white text-[#666] font-medium hover:bg-[#f5f5f5] transition-colors" id="btnResetParams">
                                Reset Parameter
                            </button>
                            <button type="submit" class="px-6 py-2.5 rounded-lg bg-taupe text-white font-display font-semibold hover:bg-taupe-hover transition-colors flex items-center justify-center gap-2" id="btnFindRecommendations">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 3l1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9L12 3z" />
                                </svg>
                                <span>Cari Rekomendasi Cerdas</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Top Recommendations Section -->
        <section class="py-16 bg-gradient-to-b from-bg-canvas to-white" id="rekomendasi">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-taupe-soft text-taupe text-sm font-medium mb-4">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 3l1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9L12 3z" />
                        </svg>
                        <span>Rekomendasi Personal</span>
                    </div>
                    <h2 class="font-display font-bold text-3xl md:text-4xl text-[#1a1a1a] mb-3">Hunian Terbaik Untukmu</h2>
                    <p class="text-[#666] text-lg max-w-2xl mx-auto" id="recommendationSummaryText">
                        Atur preferensimu di atas, lalu klik "Cari Rekomendasi Cerdas" untuk melihat hasil dari 82.000+ unit hunian.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="topRecommendationsGrid">
                    <!-- Populated dynamically by resources/js/prema-app.js -->
                </div>
            </div>
        </section>
    </main>

    <!-- Modal: Detail Unit & Analisis AI -->
    @include('partials.unit-modal')

    <!-- Toast Notification -->
    <div class="fixed bottom-4 right-4 bg-[#1a1a1a] text-white px-4 py-3 rounded-lg shadow-lg hidden" id="toastBanner" role="status" aria-live="polite"></div>
@endsection
