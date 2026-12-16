@extends('layouts.app')

@section('title', 'Masuk — PREMA')

@section('meta')
    <meta name="description" content="Masuk ke akun PREMA untuk mengakses sistem rekomendasi hunian cerdas.">
@endsection

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-bg-canvas to-bg-canvas-dark p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 max-w-[1000px] w-full bg-white rounded-[20px] shadow-[0_10px_40px_rgba(0,0,0,0.1)] overflow-hidden">
            <div class="bg-gradient-to-br from-taupe to-taupe-hover p-12 flex flex-col justify-center text-white relative overflow-hidden before:content-[''] before:absolute before:-top-1/2 before:-right-1/2 before:w-full before:h-full before:bg-[radial-gradient(circle,rgba(255,255,255,0.1)_0%,transparent_70%)]">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-3 mb-8">
                        <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5L12 3l9 7.5" />
                            <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5" />
                            <path d="M9.5 21v-6h5v6" />
                        </svg>
                        <span class="font-display font-bold text-[1.75rem]">PREMA</span>
                    </div>
                    <h2 class="font-display font-bold text-2xl mb-4 leading-tight">Temukan Tipe Ideal Rumah Anda</h2>
                    <p class="font-sans text-base leading-relaxed opacity-90 mb-8">
                        Sistem rekomendasi cerdas yang belajar dari preferensi Anda untuk menemukan tipe rumah yang sesuai.
                    </p>
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3 text-[0.95rem]">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            <span>Rekomendasi Personal</span>
                        </div>
                        <div class="flex items-center gap-3 text-[0.95rem]">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
                            </svg>
                            <span>Learning Agent Adaptif</span>
                        </div>
                        <div class="flex items-center gap-3 text-[0.95rem]">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span>Lokasi Jabodetabek</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-12 flex flex-col justify-center">
                <div class="mb-6">
                    <h1 class="font-display font-bold text-[1.75rem] text-[#1a1a1a] mb-2">Selamat Datang Kembali</h1>
                    <p class="font-sans text-[0.95rem] text-[#666]">Masuk untuk melanjutkan pencarian hunian ideal Anda</p>
                </div>

                @if (session('status'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-taupe-soft text-taupe text-sm font-medium">{{ session('status') }}</div>
                @endif

                <form class="flex flex-col gap-4" method="POST" action="{{ route('login.post') }}">
                    @csrf

                    <div class="flex flex-col gap-[0.35rem]">
                        <label for="email" class="font-sans font-medium text-[0.85rem] text-[#333]">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="px-[0.875rem] py-3 border {{ $errors->has('email') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.9rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                            placeholder="nama@email.com"
                            required
                        />
                        @error('email')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-[0.35rem]">
                        <label for="password" class="font-sans font-medium text-[0.85rem] text-[#333]">Kata Sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="px-[0.875rem] py-3 border {{ $errors->has('password') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.9rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                            placeholder="Masukkan kata sandi"
                            required
                        />
                        @error('password')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-between items-center text-[0.85rem]">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" value="1" class="w-[14px] h-[14px] accent-taupe" {{ old('remember') ? 'checked' : '' }} />
                            Ingat saya
                        </label>
                        <a href="#" class="text-taupe no-underline font-medium hover:underline">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="bg-taupe text-white border-none py-3 px-5 rounded-lg font-display font-semibold text-[0.95rem] cursor-pointer hover:bg-taupe-hover active:scale-[0.98] transition-all mt-2">
                        Masuk
                    </button>
                </form>

                <div class="flex items-center gap-4 my-5 text-[#999] text-[0.85rem] before:content-[''] before:flex-1 before:h-px before:bg-[#e0e0e0] after:content-[''] after:flex-1 after:h-px after:bg-[#e0e0e0]">
                    atau
                </div>

                <div class="text-center text-[0.85rem] text-[#666]">
                    Belum punya akun? <a href="{{ route('register') }}" class="text-taupe no-underline font-semibold hover:underline">Daftar sekarang</a>
                </div>
            </div>
        </div>
    </div>
@endsection
