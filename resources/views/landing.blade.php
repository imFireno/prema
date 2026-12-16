@extends('layouts.app')

@section('title', 'PREMA — Sistem Rekomendasi Tipe Rumah')

@section('meta')
    <meta name="description" content="Sistem rekomendasi tipe rumah berbasis Content-Based Filtering dan Learning Agent yang terus beradaptasi dari preferensimu.">
    <meta property="og:title" content="PREMA — Sistem Rekomendasi Hunian">
    <meta property="og:description" content="Temukan tipe rumah dan unit hunian ideal dengan skor kecocokan Content-Based Filtering dan Learning Agent.">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
@endsection

@section('content')
    <!-- Header -->
    <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-[#e0e0e0]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('landing') }}#beranda" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 rounded-lg bg-taupe flex items-center justify-center text-white">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5L12 3l9 7.5" />
                            <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5" />
                            <path d="M9.5 21v-6h5v6" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-display font-bold text-lg text-[#1a1a1a]">PREMA</span>
                        <span class="text-xs text-[#666] hidden sm:block">Sistem Rekomendasi Tipe Rumah</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-6">
                    <a href="{{ route('landing') }}#beranda" class="text-taupe font-medium hover:text-taupe-hover transition-colors">Beranda</a>
                </nav>

                <button
                    type="button"
                    class="p-2 rounded-lg border border-[#e0e0e0] bg-white hover:bg-[#f5f5f5] transition-colors"
                    id="btnSidebarToggle"
                    aria-label="Buka menu"
                    aria-expanded="false"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6" />
                        <line x1="3" y1="12" x2="21" y2="12" />
                        <line x1="3" y1="18" x2="21" y2="18" />
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Sidebar Overlay -->
    <div class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm hidden" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="fixed top-0 right-0 bottom-0 z-50 w-80 bg-white shadow-xl transform translate-x-full transition-transform duration-300 hidden" id="sidebar">
        <div class="flex flex-col h-full">
            <div class="flex justify-end p-4 border-b border-[#e0e0e0]">
                <button type="button" class="p-2 rounded-lg border border-[#e0e0e0] hover:bg-[#f5f5f5] transition-colors" id="btnSidebarClose" aria-label="Tutup menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto">
                <!-- Guest Section -->
                <div class="p-4 border-b border-[#e0e0e0]">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-taupe-soft flex items-center justify-center text-taupe">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-display font-semibold text-[#1a1a1a]">{{ auth()->check() ? auth()->user()->name : 'Tamu' }}</div>
                            <div class="text-sm text-[#666]">{{ auth()->check() ? auth()->user()->email : 'Silakan login untuk akses penuh' }}</div>
                        </div>
                    </div>
                </div>

                @guest
                <div class="p-4 border-b border-[#e0e0e0]">
                    <a href="{{ route('login') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#f5f5f5] transition-colors text-[#1a1a1a]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                            <polyline points="10 17 15 12 10 7" />
                            <line x1="15" y1="12" x2="3" y2="12" />
                        </svg>
                        <span class="font-medium">Masuk</span>
                    </a>
                </div>

                <div class="p-4">
                    <a href="{{ route('register') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#f5f5f5] transition-colors text-[#1a1a1a]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="8.5" cy="7" r="4" />
                            <line x1="20" y1="8" x2="20" y2="14" />
                            <line x1="23" y1="11" x2="17" y2="11" />
                        </svg>
                        <span class="font-medium">Daftar Akun</span>
                    </a>
                </div>
                @else
                <div class="p-4 border-b border-[#e0e0e0]">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#f5f5f5] transition-colors text-[#1a1a1a]">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 10.5L12 3l9 7.5" />
                            <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5" />
                            <path d="M9.5 21v-6h5v6" />
                        </svg>
                        <span class="font-medium">Beranda</span>
                    </a>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors text-red-600 w-full">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                <polyline points="16 17 21 12 16 7" />
                                <line x1="21" y1="12" x2="9" y2="12" />
                            </svg>
                            <span class="font-medium">Keluar</span>
                        </button>
                    </form>
                </div>
                @endguest
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main>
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
                            Temukan Tipe Rumah Yang Sesuai Dengan Preferensimu
                        </h1>

                        <p class="text-[#666] text-lg mb-8 leading-relaxed">
                            Sistem rekomendasi properti cerdas yang menganalisis kebutuhan ruang, anggaran,
                            dan gaya hidupmu—serta terus beradaptasi dari setiap interaksi.
                        </p>

                        <a href="{{ auth()->check() ? route('home') : route('login') }}" class="inline-flex items-center gap-2 bg-taupe text-white px-6 py-3 rounded-lg font-display font-semibold hover:bg-taupe-hover transition-colors">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3l1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9L12 3z" />
                            </svg>
                            <span>Mulai</span>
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

        <!-- About Section -->
        <section class="py-16 bg-white" id="tentang-kami">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="max-w-3xl">
                    <h2 class="font-display font-bold text-3xl text-[#1a1a1a] mb-4">Tentang PREMA</h2>
                    <p class="text-[#666] text-lg mb-8 leading-relaxed">
                        PREMA dirancang untuk membantu calon pembeli rumah di kawasan Jabodetabek menyaring ratusan pilihan klaster tanpa kebingungan. Alih-alih hanya menampilkan daftar statis, sistem ini memadukan transparansi skor kecocokan dengan agen pembelajar adaptif.
                    </p>
                    <div class="grid sm:grid-cols-3 gap-6">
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
                    <a href="{{ route('landing') }}#beranda" class="text-[#999] hover:text-white transition-colors">Beranda</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div class="fixed bottom-4 right-4 bg-[#1a1a1a] text-white px-4 py-3 rounded-lg shadow-lg hidden" id="toastBanner" role="status" aria-live="polite"></div>
@endsection
