@extends('layouts.app')

@section('title', 'Daftar - EcoSystem')

@section('content')
<main class="relative min-h-screen overflow-hidden bg-[#0D241B]">
    <img class="absolute inset-0 h-full w-full object-cover" src="https://images.unsplash.com/photo-1473773508845-188df298d2d1?auto=format&fit=crop&w=1800&q=85" alt="Hutan hijau dengan kawasan industri">
    <div class="absolute inset-0 bg-gradient-to-r from-[#0D241B]/88 via-[#123F2C]/52 to-[#0D241B]/38"></div>
    <div class="absolute inset-0 bg-black/10"></div>

    <section class="eco-container relative grid min-h-screen items-center gap-10 py-12 text-white lg:grid-cols-[1.05fr_.95fr]">
        <div class="max-w-2xl">
            <a href="/" class="mb-10 inline-flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-white/12 text-[#B8F10F] backdrop-blur"><i data-lucide="recycle" class="h-6 w-6"></i></span>
                <span class="text-2xl font-extrabold">EcoSystem</span>
            </a>
            <h1 class="text-4xl font-extrabold leading-tight md:text-6xl">Inovasi Hijau untuk Ekonomi Berkelanjutan.</h1>
            <p class="mt-7 max-w-xl text-base leading-8 text-white/78 md:text-lg">Bangun akun untuk mulai bertransaksi produk hijau, mengelola pesanan, dan ikut memperkuat rantai pasok industri berkelanjutan.</p>
            <div class="mt-10 flex gap-12">
                <div>
                    <strong class="block text-3xl font-extrabold text-[#B8F10F]">85%</strong>
                    <span class="text-sm text-white/68">Efisiensi Limbah</span>
                </div>
                <div>
                    <strong class="block text-3xl font-extrabold text-[#B8F10F]">1.2k+</strong>
                    <span class="text-sm text-white/68">Mitra Industri</span>
                </div>
            </div>
        </div>

        <div class="w-full max-w-xl justify-self-center rounded-[10px] border border-white/25 bg-white/72 p-7 text-[#111D17] shadow-2xl shadow-black/25 backdrop-blur-xl md:p-10">
            <h2 class="text-2xl font-extrabold">Daftar Akun</h2>
            <p class="mt-3 leading-7 text-slate-700">Isi data berikut untuk membuat akun EcoSystem.</p>
            @if($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-5">
                @csrf

                <label class="relative">
                    <i data-lucide="user"
                        class="absolute left-6 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 z-10">
                    </i>

                    <input
                        name="name"
                        class="eco-input border-white/50 bg-[#EEF3E8]/90 py-4 pl-20"
                        placeholder="Nama lengkap">
                </label>

                <label class="relative">
                    <i data-lucide="phone"
                        class="absolute left-6 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 z-10">
                    </i>

                    <input
                        name="phone"
                        class="eco-input border-white/50 bg-[#EEF3E8]/90 py-4 pl-20"
                        placeholder="Nomor telepon">
                </label>

                <label class="relative">
                    <i data-lucide="mail"
                        class="absolute left-6 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 z-10">
                    </i>

                    <input
                        name="email"
                        class="eco-input border-white/50 bg-[#EEF3E8]/90 py-4 pl-20"
                        placeholder="nama@perusahaan.com">
                </label>

                <!-- PASSWORD -->

                <label class="relative">
                    <i data-lucide="lock"
                        class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 z-10">
                    </i>

                    <input
                        id="registerPassword"
                        name="password"
                        type="password"
                        class="eco-input border-white/50 bg-[#EEF3E8]/90 py-4 pl-20 pr-16"
                        placeholder="Kata sandi">

                    <button
                        type="button"
                        onclick="togglePassword('registerPassword','registerEye')"
                        class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-500 z-10">

                        <i id="registerEye"
                            data-lucide="eye-off"
                            class="h-5 w-5">
                        </i>

                    </button>
                </label>

                <!-- KONFIRMASI PASSWORD -->

                <label class="relative">
                    <i data-lucide="lock-keyhole"
                        class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500 z-10">
                    </i>

                    <input
                        id="confirmPassword"
                        name="password_confirmation"
                        type="password"
                        class="eco-input border-white/50 bg-[#EEF3E8]/90 py-4 pl-20 pr-16"
                        placeholder="Ulangi kata sandi">

                    <button
                        type="button"
                        onclick="togglePassword('confirmPassword','confirmEye')"
                        class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-500 z-10">

                        <i id="confirmEye"
                            data-lucide="eye-off"
                            class="h-5 w-5">
                        </i>

                    </button>
                </label>

                <button class="eco-btn mt-2 w-full rounded-md bg-[#123F2C] py-4 text-white shadow-xl shadow-emerald-950/20 hover:bg-[#0D241B]">
                    Daftar Sekarang
                </button>
            </form>
            @push('scripts')
            <script>
                function togglePassword(inputId, eyeId) {

                    const input = document.getElementById(inputId);
                    const eye = document.getElementById(eyeId);

                    if (input.type === 'password') {

                        input.type = 'text';
                        eye.setAttribute('data-lucide', 'eye');

                    } else {

                        input.type = 'password';
                        eye.setAttribute('data-lucide', 'eye-off');

                    }

                    lucide.createIcons();
                }
            </script>
            @endpush
            @endsection