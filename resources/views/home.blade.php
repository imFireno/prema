@extends('layouts.app')

@section('title', 'PREMA — Sistem Rekomendasi Tipe Rumah')

@section('meta')
    <meta name="description" content="Sistem rekomendasi tipe rumah dan unit hunian cerdas berbasis Content-Based Filtering dan Learning Agent yang terus beradaptasi dari preferensimu.">
    <meta property="og:title" content="PREMA — Sistem Rekomendasi Hunian">
    <meta property="og:description" content="Temukan tipe rumah dan unit hunian ideal dengan skor kecocokan Content-Based Filtering dan Learning Agent.">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
@endsection

@section('content')
    @include('partials.header', ['active' => 'home'])
    @include('partials.sidebar', ['active' => 'home'])

    <main class="min-h-screen bg-gradient-to-b from-bg-canvas to-bg-canvas-dark">
        <!-- Hero Section -->
        <section class="py-16 md:py-24" id="beranda">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-taupe-soft text-taupe text-sm font-medium mb-6">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                            </svg>
                            <span>Didukung Content-Based Filtering &amp; Learning Agent</span>
                        </div>

                        <h1 class="font-display font-bold text-4xl md:text-5xl text-[#1a1a1a] mb-4 leading-tight">
                            Temukan Tipe Rumah &amp; Unit Hunian yang Belajar dari Preferensimu
                        </h1>

                        <p class="text-[#666] text-lg mb-8 leading-relaxed">
                            Sistem rekomendasi properti cerdas yang menganalisis kebutuhan ruang, anggaran,
                            dan gaya hidupmu—serta terus beradaptasi dari setiap interaksi.
                        </p>

                        <a href="{{ route('konfigurasi') }}" class="inline-flex items-center gap-2 bg-taupe text-white px-6 py-3 rounded-lg font-display font-semibold hover:bg-taupe-hover transition-colors">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3l1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9L12 3z" />
                            </svg>
                            <span>Konfigurasi Preferensi</span>
                        </a>
                    </div>

                    <div class="relative">
                        <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                            <img
                                src="/assets/images/hero_tropical_villa_1796815661895.jpg"
                                alt="Hunian modern tropis dua lantai dengan pencahayaan alami dan taman hijau"
                                class="w-full h-80 md:h-96 object-cover"
                                referrerpolicy="no-referrer"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>

                            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-sm rounded-lg px-4 py-3 shadow-lg">
                                <div class="font-display font-bold text-2xl text-taupe" id="heroMatchScore">96%</div>
                                <div class="text-xs text-[#666]" id="heroMatchCaption">Kecocokan AI · Tipe 45/72</div>
                            </div>

                            <div class="absolute bottom-4 left-4 right-4 bg-white/95 backdrop-blur-sm rounded-lg p-4 shadow-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <div class="flex items-center gap-2">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-taupe">
                                            <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4" />
                                        </svg>
                                        <span class="font-display font-semibold text-sm text-[#1a1a1a]">Learning Agent Aktif</span>
                                    </div>
                                    <svg class="w-20 h-6" viewBox="0 0 84 28" fill="none">
                                        <path d="M4 22 C 18 20, 26 15, 38 14 C 50 13, 62 7, 80 4" stroke="#9c7e63" stroke-width="2.2" stroke-linecap="round" />
                                        <circle cx="80" cy="4" r="3" fill="#9c7e63" />
                                    </svg>
                                </div>
                                <div class="flex flex-wrap gap-1" id="heroAgentTags">
                                    <span class="px-2 py-0.5 bg-taupe-soft text-taupe text-xs rounded-full">Dekat Stasiun</span>
                                    <span class="px-2 py-0.5 bg-taupe-soft text-taupe text-xs rounded-full">Bebas Banjir</span>
                                    <span class="px-2 py-0.5 bg-taupe-soft text-taupe text-xs rounded-full">Budget Fit</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- How AI Works Section -->
        <section class="py-16" id="cara-kerja">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl mx-auto mb-12">
                    <h2 class="font-display font-bold text-3xl text-[#1a1a1a] mb-2">Cara Kerja Content-Based Filtering &amp; Learning Agent</h2>
                    <p class="text-[#666] text-lg">
                        Setiap rekomendasi dihitung secara transparan berdasarkan kesamaan atribut properti dan umpan balik interaksimu.
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-6 mb-12">
                    <article class="bg-white rounded-xl p-6 border border-[#e0e0e0]">
                        <div class="text-taupe font-semibold text-sm mb-3">01. Ekstraksi Vektor Preferensi</div>
                        <h3 class="font-display font-bold text-lg text-[#1a1a1a] mb-2">Pemetaan Kebutuhan Hunian</h3>
                        <p class="text-[#666] text-sm">
                            Parameter lokasi, rentang anggaran, jumlah kamar, fasilitas prioritas, dan catatan khusus diubah menjadi vektor fitur numerik.
                        </p>
                    </article>

                    <article class="bg-white rounded-xl p-6 border border-[#e0e0e0]">
                        <div class="text-taupe font-semibold text-sm mb-3">02. Content-Based Filtering</div>
                        <h3 class="font-display font-bold text-lg text-[#1a1a1a] mb-2">Perhitungan Cosine Similarity</h3>
                        <p class="text-[#666] text-sm">
                            Sistem menghitung kemiripan antara vektor preferensimu dan seluruh unit properti untuk menghasilkan skor kecocokan (%) serta alasan rekomendasi.
                        </p>
                    </article>

                    <article class="bg-white rounded-xl p-6 border border-[#e0e0e0]">
                        <div class="text-taupe font-semibold text-sm mb-3">03. Adaptive Learning Agent</div>
                        <h3 class="font-display font-bold text-lg text-[#1a1a1a] mb-2">Kalibrasi Bobot Otomatis</h3>
                        <p class="text-[#666] text-sm">
                            Ketika kamu menyukai, menyimpan, atau membuka detail unit tertentu, Learning Agent memperbarui bobot prioritas agar hasil berikutnya semakin akurat.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="py-16 bg-white" id="tentang-kami">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-2 gap-8 items-start">
                    <div>
                        <h2 class="font-display font-bold text-3xl text-[#1a1a1a] mb-4">Tentang PREMA</h2>
                        <p class="text-[#666] text-lg mb-6 leading-relaxed">
                            PREMA dirancang untuk membantu calon pembeli rumah di kawasan Jabodetabek menyaring ratusan pilihan klaster tanpa kebingungan. Alih-alih hanya menampilkan daftar statis, sistem ini memadukan transparansi skor kecocokan dengan agen pembelajar adaptif.
                        </p>
                        <div class="grid sm:grid-cols-3 gap-4">
                            <div class="p-4 bg-taupe-soft rounded-lg">
                                <div class="font-display font-bold text-2xl text-taupe mb-1" id="metricUnitsCount">9 Unit</div>
                                <div class="text-sm text-[#666]">Klaster Terkurasi Jabodetabek</div>
                            </div>
                            <div class="p-4 bg-taupe-soft rounded-lg">
                                <div class="font-display font-bold text-2xl text-taupe mb-1">5 Dimensi</div>
                                <div class="text-sm text-[#666]">Parameter Content-Based Filtering</div>
                            </div>
                            <div class="p-4 bg-taupe-soft rounded-lg">
                                <div class="font-display font-bold text-2xl text-taupe mb-1" id="metricInteractionsCount">0 Interaksi</div>
                                <div class="text-sm text-[#666]">Adaptasi Learning Agent Tersimpan</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-[#1a1a1a] text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="text-center md:text-left">
                    <strong class="font-display font-semibold">PREMA</strong> — Sistem Rekomendasi Hunian Berbasis Content-Based Filtering &amp; Learning Agent.
                </div>
                <div class="flex gap-4">
                    <a href="#beranda" class="text-[#999] hover:text-white transition-colors">Beranda</a>
                    <a href="#preferensi" class="text-[#999] hover:text-white transition-colors">Preferensi</a>
                    <a href="#cara-kerja" class="text-[#999] hover:text-white transition-colors">Cara Kerja AI</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div class="fixed bottom-4 right-4 bg-[#1a1a1a] text-white px-4 py-3 rounded-lg shadow-lg hidden" id="toastBanner" role="status" aria-live="polite"></div>
@endsection
