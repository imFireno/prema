@extends('layouts.app')

@section('title', 'Riwayat Referensi — PREMA')

@section('meta')
    <meta name="description" content="Lihat riwayat referensi dan preferensi hunian Anda di PREMA.">
@endsection

@section('content')
    <div class="min-h-screen bg-gradient-to-b from-bg-canvas to-bg-canvas-dark">
        <!-- Header -->
        <header class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-[#e0e0e0]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="w-8 h-8 rounded-lg bg-taupe flex items-center justify-center text-white">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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

        @include('partials.sidebar', ['active' => 'riwayat'])

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="max-w-4xl mx-auto">
                <!-- Page Header -->
                <div class="mb-8">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-taupe hover:text-taupe-hover font-medium mb-4 transition-colors bg-white px-4 py-2 rounded-lg border border-[#e0e0e0] hover:border-taupe hover:bg-taupe-soft">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 12H5M12 19l-7-7 7-7" />
                        </svg>
                        Kembali
                    </a>
                    <h1 class="font-display font-bold text-3xl text-[#1a1a1a] mb-2">Riwayat Referensi</h1>
                    <p class="font-sans text-[#666]">Daftar preferensi dan unit yang pernah Anda lihat</p>
                </div>

                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-[#e0e0e0]">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-taupe-soft flex items-center justify-center">
                                <svg class="w-5 h-5 text-taupe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                                </svg>
                            </div>
                            <span class="font-sans text-[#666] text-sm">Total Pencarian</span>
                        </div>
                        <div class="font-display font-bold text-2xl text-[#1a1a1a]" id="totalSearches">0</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-[#e0e0e0]">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-taupe-soft flex items-center justify-center">
                                <svg class="w-5 h-5 text-taupe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                </svg>
                            </div>
                            <span class="font-sans text-[#666] text-sm">Unit Disukai</span>
                        </div>
                        <div class="font-display font-bold text-2xl text-[#1a1a1a]" id="totalLiked">0</div>
                    </div>
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-[#e0e0e0]">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-taupe-soft flex items-center justify-center">
                                <svg class="w-5 h-5 text-taupe" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                            </div>
                            <span class="font-sans text-[#666] text-sm">Lokasi Dicari</span>
                        </div>
                        <div class="font-display font-bold text-2xl text-[#1a1a1a]" id="totalLocations">0</div>
                    </div>
                </div>

                <!-- History List -->
                <div class="bg-white rounded-xl shadow-sm border border-[#e0e0e0] overflow-hidden">
                    <div class="p-6 border-b border-[#e0e0e0] flex items-center justify-between">
                        <h2 class="font-display font-semibold text-lg text-[#1a1a1a]">Riwayat Pencarian</h2>
                        <button type="button" id="btnClearHistory" class="text-sm text-red-600 hover:text-red-700 font-medium hidden">
                            Hapus Semua
                        </button>
                    </div>
                    <div id="historyList" class="divide-y divide-[#e0e0e0]">
                        <!-- Empty State -->
                        <div class="p-12 text-center" id="emptyState">
                            <svg class="w-16 h-16 mx-auto mb-4 text-[#ccc]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z" />
                            </svg>
                            <h3 class="font-display font-semibold text-[#1a1a1a] mb-2">Belum Ada Riwayat</h3>
                            <p class="font-sans text-[#666] text-sm">Mulai pencarian hunian untuk melihat riwayat di sini</p>
                            <a href="{{ route('home') }}" class="inline-block mt-4 bg-taupe text-white px-6 py-2 rounded-lg font-display font-semibold text-sm hover:bg-taupe-hover transition-colors">
                                Mulai Pencarian
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection

@push('scripts')
<script>
    // Riwayat pencarian dimuat dari database (per user yang login).
    // Jumlah unit disukai masih dari localStorage (state frontend).
    async function loadHistory() {
        const historyList = document.getElementById('historyList');
        const emptyState = document.getElementById('emptyState');
        const totalSearches = document.getElementById('totalSearches');
        const totalLiked = document.getElementById('totalLiked');
        const totalLocations = document.getElementById('totalLocations');
        const btnClear = document.getElementById('btnClearHistory');

        try {
            const state = JSON.parse(localStorage.getItem('prema_agent_state_v1')) || {};
            totalLiked.textContent = state.likedIds?.length || 0;
        } catch {
            totalLiked.textContent = '0';
        }

        let history = [];
        try {
            const res = await fetch('{{ route('api.history.index') }}', {
                headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (res.ok) {
                history = (await res.json()).history || [];
            }
        } catch {
            // Biarkan empty state tampil
        }

        totalSearches.textContent = history.length;

        const uniqueLocations = new Set();
        history.forEach((h) => {
            if (h.preferences?.location) uniqueLocations.add(h.preferences.location);
        });
        totalLocations.textContent = uniqueLocations.size;

        if (history.length > 0) {
            emptyState.style.display = 'none';
            btnClear.classList.remove('hidden');
            historyList.innerHTML = history.map((item) => `
              <div class="p-6 hover:bg-[#fafafa] transition-colors">
                <div class="flex items-start justify-between gap-4">
                  <div class="flex-1">
                    <div class="flex items-center gap-2 mb-2">
                      <span class="text-xs text-[#999] font-sans">${new Date(item.timestamp).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })}</span>
                    </div>
                    <div class="font-display font-semibold text-[#1a1a1a] mb-1">
                      ${item.preferences?.location || 'Semua Lokasi'}
                    </div>
                    <div class="font-sans text-sm text-[#666]">
                      Budget: ${item.preferences?.budgetMin || 0} - ${item.preferences?.budgetMax || 0} Juta
                    </div>
                    ${item.preferences?.rooms ? `<div class="font-sans text-sm text-[#666]">Tipe: ${item.preferences.rooms}</div>` : ''}
                  </div>
                  <a href="{{ route('home') }}" class="text-taupe hover:text-taupe-hover text-sm font-sans font-medium">
                    Lihat Detail
                  </a>
                </div>
              </div>
            `).join('');
        }
    }

    document.getElementById('btnClearHistory')?.addEventListener('click', async () => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
        if (!confirm('Hapus seluruh riwayat pencarian?')) return;
        try {
            await fetch('{{ route('api.history.destroy') }}', {
                method: 'DELETE',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
        } finally {
            loadHistory();
        }
    });

    document.addEventListener('DOMContentLoaded', loadHistory);
</script>
@endpush
