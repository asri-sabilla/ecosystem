@extends('layouts.app')

@section('title', 'Masuk - EcoSystem')

@section('content')
<main class="relative min-h-screen overflow-hidden bg-[#061C17]">
    <img class="absolute inset-0 h-full w-full object-cover" src="https://images.unsplash.com/photo-1473773508845-188df298d2d1?auto=format&fit=crop&w=1800&q=85" alt="Hutan hijau dengan kawasan industri">
    <div class="absolute inset-0 bg-gradient-to-r from-[#061C17]/88 via-[#0B2F23]/52 to-[#061C17]/38"></div>
    <div class="absolute inset-0 bg-black/10"></div>

    <section class="eco-container relative grid min-h-screen items-center gap-10 py-12 text-white lg:grid-cols-[1.05fr_.95fr]">
        <div class="max-w-2xl">
            <a href="/" class="mb-10 inline-flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-white/12 text-[#26E6A3] backdrop-blur"><i data-lucide="recycle" class="h-6 w-6"></i></span>
                <span class="text-2xl font-extrabold">EcoSystem</span>
            </a>
            <h1 class="text-4xl font-extrabold leading-tight md:text-6xl">Inovasi Hijau untuk Ekonomi Berkelanjutan.</h1>
            <p class="mt-7 max-w-xl text-base leading-8 text-white/78 md:text-lg">Kelola limbah industri dengan efisiensi modern. Platform terintegrasi untuk transformasi ekosistem industri yang lebih cerdas dan ramah lingkungan.</p>
            <div class="mt-10 flex gap-12">
                <div>
                    <strong class="block text-3xl font-extrabold text-[#5EF0B3]">85%</strong>
                    <span class="text-sm text-white/68">Efisiensi Limbah</span>
                </div>
                <div>
                    <strong class="block text-3xl font-extrabold text-[#5EF0B3]">1.2k+</strong>
                    <span class="text-sm text-white/68">Mitra Industri</span>
                </div>
            </div>
        </div>

        <div class="w-full max-w-xl justify-self-center rounded-[10px] border border-white/25 bg-white/72 p-7 text-[#0F172A] shadow-2xl shadow-black/25 backdrop-blur-xl md:p-10">
            <h2 class="text-2xl font-extrabold">Masuk ke Akun</h2>
            <p class="mt-3 leading-7 text-slate-700">Silakan masukkan kredensial Anda untuk melanjutkan.</p>
            @if($errors->any())
            <div class="mt-5 rounded-xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
                @csrf
                <label class="grid gap-2 text-sm font-bold text-slate-700">
                    Alamat Email
                    <span class="relative">
                        <i data-lucide="mail" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>
                        <input name="email" value="{{ old('email') }}" class="eco-input border-white/50 bg-[#EEF4FF]/90 py-4 pl-12" type="email" placeholder="nama@perusahaan.com" required>
                    </span>
                </label>
                <label class="grid gap-2 text-sm font-bold text-slate-700">
                    <span class="flex items-center justify-between gap-3">Kata Sandi <a href="#" class="text-xs font-extrabold text-[#064E3B]">Lupa Sandi?</a></span>
                    <span class="relative">
                        <label class="relative">
                            <i data-lucide="lock" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-500"></i>

                            <input
                                id="password"
                                name="password"
                                class="eco-input border-white/50 bg-[#EEF4FF]/90 py-4 pl-12 pr-12"
                                type="password"
                                placeholder="Kata sandi"
                                required>

                            <button
                                type="button"
                                onclick="togglePassword('password','togglePasswordIcon')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500">

                                <i
                                    id="togglePasswordIcon"
                                    data-lucide="eye-off"
                                    class="h-5 w-5">
                                </i>

                            </button>
                        </label>
                    </span>
                </label>
                <label class="flex items-center gap-3 text-sm font-semibold text-slate-700"><input name="remember" type="checkbox" class="h-4 w-4 rounded accent-[#064E3B]"> Ingat saya untuk 30 hari</label>
                <button class="eco-btn mt-1 w-full rounded-md bg-[#064E3B] py-4 text-white shadow-xl shadow-emerald-950/20 hover:bg-[#043B2E]">Masuk Sekarang</button>
            </form>
            <p class="mt-10 text-center text-sm text-slate-700">Belum punya akun? <a href="/register" class="font-extrabold text-[#064E3B]">Daftar Sekarang</a></p>
        </div>
    </section>
</main>
@push('scripts')
@push('scripts')
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye-off');
        }

        lucide.createIcons();
    }
</script>
@endpush
@endpush
@endsection