@php($active = $active ?? 'home')
<div class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm hidden" id="sidebarOverlay"></div>
<aside class="fixed top-0 right-0 bottom-0 z-50 w-80 bg-white shadow-xl transform translate-x-full transition-transform duration-300 hidden" id="sidebar">
    <div class="flex flex-col h-full">
        <div class="flex justify-end p-4 border-b border-[#e0e0e0]">
            <button type="button" class="p-2 rounded-lg border border-[#e0e0e0] hover:bg-[#f5f5f5] transition-colors" id="btnSidebarClose" aria-label="Tutup sidebar">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto">
            <!-- Profile Section -->
            <div class="p-4 border-b border-[#e0e0e0]">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-full bg-taupe-soft flex items-center justify-center text-taupe">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-display font-semibold text-[#1a1a1a]">{{ auth()->user()->name }}</div>
                        <div class="text-sm text-[#666]">{{ auth()->user()->email }}</div>
                    </div>
                </div>
            </div>

            <!-- Konfigurasi AI (Mobile Only) -->
            <div class="p-4 border-b border-[#e0e0e0] md:hidden">
                <a href="{{ route('konfigurasi') }}" class="flex items-center gap-3 p-3 rounded-lg {{ $active === 'konfigurasi' ? 'bg-taupe-soft text-taupe' : 'hover:bg-[#f5f5f5] transition-colors text-[#1a1a1a]' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3l1.9 5.8L20 10.7l-6.1 1.9L12 18.4l-1.9-5.8L4 10.7l6.1-1.9L12 3z" />
                    </svg>
                    <span class="font-medium">Konfigurasi AI</span>
                </a>
            </div>

            <!-- Riwayat Referensi -->
            <div class="p-4 border-b border-[#e0e0e0]">
                <a href="{{ route('riwayat') }}" class="flex items-center gap-3 p-3 rounded-lg {{ $active === 'riwayat' ? 'bg-taupe-soft text-taupe' : 'hover:bg-[#f5f5f5] transition-colors text-[#1a1a1a]' }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                    </svg>
                    <span class="font-medium">Riwayat Referensi</span>
                </a>
            </div>

            <!-- Logout -->
            <div class="p-4 mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors text-red-600 w-full" id="btnLogout">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        <span class="font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>
