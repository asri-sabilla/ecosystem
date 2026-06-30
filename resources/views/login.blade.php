@extends('layouts.app')

@section('title', 'Masuk - EcoSystem')

@section('content')

<main class="relative h-screen overflow-hidden bg-[#061C17]">

    <!-- Background -->
    <img
        class="absolute inset-0 h-full w-full object-cover"
        src="https://images.unsplash.com/photo-1473773508845-188df298d2d1?auto=format&fit=crop&w=1800&q=85"
        alt="Background">

    <div class="absolute inset-0 bg-gradient-to-r from-[#061C17]/90 via-[#0B2F23]/60 to-[#061C17]/40"></div>
    <div class="absolute inset-0 bg-black/10"></div>

    <section class="eco-container relative grid h-full items-center gap-16 lg:grid-cols-[1.1fr_.9fr]">

        <!-- LEFT -->
        <div class="text-white">

            <a href="/" class="mb-10 inline-flex items-center gap-3">
                <span class="grid h-11 w-11 place-items-center rounded-full bg-white/10 backdrop-blur">
                    <i data-lucide="recycle" class="h-6 w-6 text-[#34F5AF]"></i>
                </span>

                <span class="text-3xl font-extrabold">
                    EcoSystem
                </span>
            </a>

            <h1 class="max-w-xl text-6xl font-extrabold leading-tight">
                Inovasi Hijau untuk Ekonomi Berkelanjutan.
            </h1>

            <p class="mt-7 max-w-xl text-lg leading-8 text-white/80">
                Kelola limbah industri dengan efisiensi modern. Platform
                terintegrasi untuk transformasi ekosistem industri yang lebih
                cerdas dan ramah lingkungan.
            </p>

            <div class="mt-12 flex gap-16">

                <div>
                    <h3 class="text-4xl font-extrabold text-[#5EF0B3]">
                        85%
                    </h3>

                    <p class="mt-2 text-white/70">
                        Efisiensi Limbah
                    </p>
                </div>

                <div>
                    <h3 class="text-4xl font-extrabold text-[#5EF0B3]">
                        1.2k+
                    </h3>

                    <p class="mt-2 text-white/70">
                        Mitra Industri
                    </p>
                </div>

            </div>

        </div>

        <!-- RIGHT -->
        <div
            class="w-full max-w-lg justify-self-center rounded-2xl border border-white/20 bg-white/75 p-9 shadow-2xl backdrop-blur-xl">

            <h2 class="text-3xl font-extrabold text-slate-800">
                Masuk ke Akun
            </h2>

            <p class="mt-2 text-slate-600">
                Silakan masukkan kredensial Anda untuk melanjutkan.
            </p>

            @if($errors->any())
            <div class="mt-5 rounded-xl bg-red-100 p-4 text-red-700">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST"
                action="{{ route('login.store') }}"
                class="mt-8 space-y-6">

                @csrf

                <!-- EMAIL -->
                <div>

                    <label
                        for="email"
                        class="mb-2 block text-sm font-semibold text-slate-700">

                        Alamat Email

                    </label>

                    <div class="relative">

                    <i data-lucide="mail"
                        class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500">
                        </i>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="nama@perusahaan.com"
                            style="padding:16px 16px 16px 56px;"
                            class="eco-input rounded-xl border border-slate-300 bg-[#EEF4FF]/90"
                            required>

                    </div>
                </div>

                <!-- PASSWORD -->
                <div>

                    <div class="mb-2 flex items-center justify-between">

                        <label
                            for="password"
                            class="text-sm font-semibold text-slate-700">

                            Kata Sandi

                        </label>

                        <a
                            href="#"
                            class="text-sm font-semibold text-[#064E3B] hover:underline">

                            Lupa Sandi?

                        </a>

                    </div>

                    <div class="relative">

                    <i data-lucide="lock"
                    class="absolute left-5 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-500">
                    </i>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        placeholder="Kata Sandi"
                        style="padding:16px 56px 16px 56px;"
                        class="eco-input rounded-xl border border-slate-300 bg-[#EEF4FF]/90"
                        required>

                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-500">

                        <i id="togglePasswordIcon"
                        data-lucide="eye-off"
                        class="h-5 w-5">
                        </i>

                    </button>

                </div>

                </div>

                <!-- REMEMBER -->
                <label
                    class="flex items-center gap-3 text-sm font-medium text-slate-700">

                    <input
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 rounded accent-[#064E3B]">

                    Ingat Saya

                </label>

                <!-- BUTTON -->

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#064E3B] py-4 text-lg font-bold text-white transition hover:bg-[#043B2E]">

                    Masuk Sekarang

                </button>

            </form>

            <p class="mt-8 text-center text-sm text-slate-700">

                Belum punya akun?

                <a
                    href="/register"
                    class="font-bold text-[#064E3B]">

                    Daftar Sekarang

                </a>

            </p>

        </div>

    </section>

</main>

@endsection

@push('scripts')

<script>

function togglePassword(){

    const input=document.getElementById('password');

    const icon=document.getElementById('togglePasswordIcon');

    if(input.type==="password"){

        input.type="text";

        icon.setAttribute("data-lucide","eye");

    }else{

        input.type="password";

        icon.setAttribute("data-lucide","eye-off");

    }

    lucide.createIcons();

}

</script>

@endpush