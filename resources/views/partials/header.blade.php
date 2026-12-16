@php($active = $active ?? 'home')
<header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-[#e0e0e0]" id="siteHeader">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="PREMA Beranda">
                <div class="w-8 h-8 rounded-lg bg-taupe flex items-center justify-center text-white">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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

            <nav class="hidden md:flex items-center gap-6" aria-label="Navigasi utama">
                <a href="{{ route('home') }}" class="{{ $active === 'home' ? 'text-taupe font-medium' : 'text-[#666] font-medium hover:text-taupe transition-colors' }}">Beranda</a>
                <a href="{{ route('konfigurasi') }}" class="{{ $active === 'konfigurasi' ? 'text-taupe font-medium' : 'text-[#666] font-medium hover:text-taupe transition-colors' }}">Konfigurasi AI</a>
            </nav>

            <button
                type="button"
                class="p-2 rounded-lg border border-[#e0e0e0] bg-white hover:bg-[#f5f5f5] transition-colors"
                id="btnSidebarToggle"
                aria-label="Buka sidebar"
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
