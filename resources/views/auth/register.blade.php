@extends('layouts.app')

@section('title', 'Daftar — PREMA')

@section('meta')
    <meta name="description" content="Daftar akun PREMA untuk mulai menggunakan sistem rekomendasi hunian cerdas.">
@endsection

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-bg-canvas to-bg-canvas-dark p-8">
        <div class="grid grid-cols-1 md:grid-cols-2 max-w-[1000px] w-full bg-white rounded-[20px] shadow-[0_10px_40px_rgba(0,0,0,0.1)] overflow-hidden">
            <div class="bg-gradient-to-br from-taupe to-taupe-hover p-12 flex flex-col justify-center text-white relative overflow-hidden before:content-[''] before:absolute before:-top-1/2 before:-right-1/2 before:w-full before:h-full before:bg-[radial-gradient(circle,rgba(255,255,255,0.1)_0%,transparent_70%)] hidden md:flex">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-3 mb-8">
                        <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 10.5L12 3l9 7.5" />
                            <path d="M5 9.5V20a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V9.5" />
                            <path d="M9.5 21v-6h5v6" />
                        </svg>
                        <span class="font-display font-bold text-[1.75rem]">PREMA</span>
                    </div>
                    <h2 class="font-display font-bold text-2xl mb-4 leading-tight">Mulai Perjalanan Cari Hunian</h2>
                    <p class="font-sans text-base leading-relaxed opacity-90 mb-8">
                        Daftar sekarang untuk akses penuh ke sistem rekomendasi AI yang belajar dari preferensi Anda.
                    </p>
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3 text-[0.95rem]">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="8.5" cy="7" r="4" />
                                <line x1="20" y1="8" x2="20" y2="14" />
                                <line x1="23" y1="11" x2="17" y2="11" />
                            </svg>
                            <span>Daftar Gratis</span>
                        </div>
                        <div class="flex items-center gap-3 text-[0.95rem]">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                            <span>Data Aman & Terlindungi</span>
                        </div>
                        <div class="flex items-center gap-3 text-[0.95rem]">
                            <svg class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z" />
                            </svg>
                            <span>Rekomendasi Instan</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-12 flex flex-col justify-center">
                <div class="mb-6">
                    <h1 class="font-display font-bold text-[1.75rem] text-[#1a1a1a] mb-2">Buat Akun Baru</h1>
                    <p class="font-sans text-[0.95rem] text-[#666]">Daftar untuk mulai menemukan hunian ideal Anda</p>
                </div>

                <form class="flex flex-col gap-[0.875rem]" method="POST" action="{{ route('register.post') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="flex flex-col gap-[0.35rem]">
                            <label for="firstName" class="font-sans font-medium text-[0.8rem] text-[#333]">Nama Depan</label>
                            <input
                                type="text"
                                id="firstName"
                                name="firstName"
                                value="{{ old('firstName') }}"
                                class="px-3 py-[0.65rem] border {{ $errors->has('firstName') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.85rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                                placeholder="Nama depan"
                                required
                            />
                            @error('firstName')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-[0.35rem]">
                            <label for="lastName" class="font-sans font-medium text-[0.8rem] text-[#333]">Nama Belakang</label>
                            <input
                                type="text"
                                id="lastName"
                                name="lastName"
                                value="{{ old('lastName') }}"
                                class="px-3 py-[0.65rem] border {{ $errors->has('lastName') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.85rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                                placeholder="Nama belakang"
                                required
                            />
                            @error('lastName')
                                <span class="text-red-500 text-xs">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-[0.35rem]">
                        <label for="email" class="font-sans font-medium text-[0.8rem] text-[#333]">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="px-3 py-[0.65rem] border {{ $errors->has('email') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.85rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                            placeholder="nama@email.com"
                            required
                        />
                        @error('email')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-[0.35rem]">
                        <label for="phone" class="font-sans font-medium text-[0.8rem] text-[#333]">Nomor Telepon</label>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            class="px-3 py-[0.65rem] border {{ $errors->has('phone') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.85rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                            placeholder="08xxxxxxxxxx"
                            required
                        />
                        @error('phone')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-[0.35rem]">
                        <label for="password" class="font-sans font-medium text-[0.8rem] text-[#333]">Kata Sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="px-3 py-[0.65rem] border {{ $errors->has('password') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.85rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                            placeholder="Minimal 8 karakter"
                            required
                            minlength="8"
                        />
                        @error('password')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-[0.35rem]">
                        <label for="confirmPassword" class="font-sans font-medium text-[0.8rem] text-[#333]">Konfirmasi Kata Sandi</label>
                        <input
                            type="password"
                            id="confirmPassword"
                            name="password_confirmation"
                            class="px-3 py-[0.65rem] border {{ $errors->has('password_confirmation') ? 'border-red-400' : 'border-[#e0e0e0]' }} rounded-lg font-sans text-[0.85rem] focus:outline-none focus:border-taupe focus:ring-3 focus:ring-[rgba(156,126,99,0.16)] transition-all"
                            placeholder="Ulangi kata sandi"
                            required
                        />
                        @error('password_confirmation')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="text-[0.8rem]">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="terms" value="1" class="w-[14px] h-[14px] accent-taupe" {{ old('terms') ? 'checked' : '' }} required />
                            Saya setuju dengan <a href="#" class="text-taupe no-underline font-medium hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-taupe no-underline font-medium hover:underline">Kebijakan Privasi</a>
                        </label>
                        @error('terms')
                            <span class="text-red-500 text-xs block mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="bg-taupe text-white border-none py-[0.7rem] px-5 rounded-lg font-display font-semibold text-[0.9rem] cursor-pointer hover:bg-taupe-hover active:scale-[0.98] transition-all mt-2">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="flex items-center gap-4 my-5 text-[#999] text-[0.85rem] before:content-[''] before:flex-1 before:h-px before:bg-[#e0e0e0] after:content-[''] after:flex-1 after:h-px after:bg-[#e0e0e0]">
                    atau
                </div>

                <div class="text-center text-[0.85rem] text-[#666]">
                    Sudah punya akun? <a href="{{ route('login') }}" class="text-taupe no-underline font-semibold hover:underline">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
@endsection
