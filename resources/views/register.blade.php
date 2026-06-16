@extends('layouts.app')

@section('title', 'Daftar - EcoSystem')

@section('content')
<main class="grid min-h-screen bg-[#0B2F23] md:grid-cols-[1fr_1fr]">
    <section class="relative hidden overflow-hidden md:block">
        <img class="eco-img" src="https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1500&q=80" alt="Hutan industri">
        <div class="absolute inset-0 bg-[#0B2F23]/45"></div>
        <div class="absolute bottom-12 left-12 max-w-xl text-white">
            <span class="eco-badge bg-white/14 text-[#26E6A3]">Akun Pembeli</span>
            <h1 class="mt-5 text-5xl font-extrabold">Bergabung dengan rantai pasok berkelanjutan.</h1>
        </div>
    </section>
    <section class="grid place-items-center p-6">
        <div class="w-full max-w-lg rounded-[28px] border border-white/18 bg-white/88 p-8 shadow-2xl backdrop-blur">
            <a href="/" class="mb-7 flex items-center gap-3 text-[#0B2F23]">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#0B2F23] text-[#26E6A3]"><i data-lucide="leaf" class="h-5 w-5"></i></span>
                <span class="text-xl font-extrabold">EcoSystem</span>
            </a>
            <h2 class="text-3xl font-extrabold text-[#0B2F23]">Daftar Akun</h2>
            @if($errors->any())
            <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ $errors->first() }}</div>
            @endif
            <form method="POST" action="{{ route('register.store') }}" class="mt-7 grid gap-4">
                @csrf
                <label class="relative"><i data-lucide="user" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i><input name="name" value="{{ old('name') }}" class="eco-input pl-12" placeholder="Nama lengkap" required></label>
                <label class="relative"><i data-lucide="phone" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i><input name="phone" value="{{ old('phone') }}" class="eco-input pl-12" placeholder="Nomor telepon"></label>
                <label class="relative"><i data-lucide="mail" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i><input name="email" value="{{ old('email') }}" class="eco-input pl-12" type="email" placeholder="Email" required></label>
                <label class="relative"><i data-lucide="lock" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i><input name="password" class="eco-input pl-12" type="password" placeholder="Kata sandi" required></label>
                <label class="relative"><i data-lucide="lock-keyhole" class="absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i><input name="password_confirmation" class="eco-input pl-12" type="password" placeholder="Ulangi kata sandi" required></label>
                <button class="eco-btn eco-btn-primary mt-2">Buat Akun</button>
            </form>
            <p class="mt-6 text-center text-sm text-slate-600">Sudah punya akun? <a href="/login" class="eco-link">Masuk</a></p>
        </div>
    </section>
</main>
@endsection