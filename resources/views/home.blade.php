@extends('layouts.app')

@section('title', 'EcoSystem - PT Adil Makmur Sentosa')

@section('content')
@include('partials.header')

@php
$rdfImages = [
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-4.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-5.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-1.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-2.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-3.png',
];
$clientLogos = [
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/PLTU-tanjung-jati-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/merdeka-copper-gold-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/pt-scm-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/j-resources-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/pt-madhani-talatah-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/pt-bukit-makmur-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/darul-quran-ungaran-768x672.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/02/darul-quran-cikarang-768x672.png',
];
@endphp

<section class="relative min-h-[720px] overflow-hidden">
    <video class="absolute inset-0 h-full w-full object-cover" preload="auto" playsinline autoplay muted loop>
        <source src="https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/Profile-Hero-Banner-compress.mp4" type="video/mp4">
    </video>
    <div class="absolute inset-0 bg-[#0B2F23]/70"></div>
    <div class="eco-container relative grid min-h-[720px] items-center py-20 text-white">
        <div class="max-w-4xl">
            <span class="eco-badge mb-6 bg-white/12 text-[#26E6A3]"><i data-lucide="shield-check" class="h-4 w-4"></i> PT Adil Makmur Sentosa</span>
            <h1 class="text-4xl font-extrabold leading-tight md:text-6xl">Harmonisasi antara Industri, Energi & Konservasi Lingkungan</h1>
            <p class="mt-6 max-w-3xl text-base leading-8 text-white/82 md:text-lg">
                Kami bergerak dalam usaha instalasi pengolahan air, pengelolaan limbah B3 dan non B3, serta pekerjaan sipil konstruksi, dengan konsep layanan dan usaha berbasis integrated logistic & water management system.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="#visi-misi" class="eco-btn bg-[#26E6A3] px-6 py-4 text-[#0B2F23]">Lihat Visi Misi <i data-lucide="arrow-right" class="h-5 w-5"></i></a>
                <a href="/products" class="eco-btn border border-white/25 bg-white/10 px-6 py-4 text-white hover:bg-white/20">Produk Kami</a>
            </div>
        </div>
    </div>
</section>

<section class="border-y border-slate-200 bg-[#F8FAFC] py-8">
    <div class="eco-container grid gap-4 md:grid-cols-4">
        @foreach ([['recycle','Waste Management'], ['factory','Industrial Waste Processing'], ['droplets','Water Treatment System'], ['circle-dollar-sign','Green Economy']] as $item)
        <div class="flex items-center gap-4 rounded-3xl bg-white p-5 shadow-sm">
            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-[#DCFCE7] text-[#166534]"><i data-lucide="{{ $item[0] }}" class="h-6 w-6"></i></span>
            <strong class="text-sm leading-5 text-[#0F172A]">{{ $item[1] }}</strong>
        </div>
        @endforeach
    </div>
</section>

<section id="visi-misi" class="py-24">
    <div class="eco-container">
        <div class="mb-12 flex flex-wrap items-end justify-between gap-6">
            <div>
                <span class="eco-badge">Visi Misi</span>
                <h2 class="mt-4 max-w-3xl text-4xl font-extrabold tracking-tight text-[#0F172A] md:text-5xl">Layanan logistic dan waste management system terintegrasi.</h2>
            </div>
        </div>
        <div class="grid gap-6 lg:grid-cols-2">
            <article class="eco-card p-8">
                <i data-lucide="eye" class="mb-6 h-11 w-11 text-[#10B981]"></i>
                <h3 class="text-2xl font-extrabold text-[#0B2F23]">Visi</h3>
                <p class="mt-4 leading-8 text-slate-600">Menjadi mitra bisnis yang terpercaya dengan menyediakan layanan logistic dan waste management system yang terintegrasi untuk mendukung tercapainya Green Economy bagi mitra kegiatan usaha yang berkelanjutan.</p>
            </article>
            <article class="eco-card p-8">
                <i data-lucide="target" class="mb-6 h-11 w-11 text-[#10B981]"></i>
                <h3 class="text-2xl font-extrabold text-[#0B2F23]">Misi</h3>
                <p class="mt-4 leading-8 text-slate-600">Mengurangi limbah dengan cara mengolah berbagai macam limbah, mulai dari limbah organik dan non organik, limbah B3 dan non B3 industri & medis, serta limbah fly ash dan bottom ash (FABA), untuk dikelola dan dimanfaatkan kembali menjadi produk dengan nilai ekonomis tinggi.</p>
            </article>
        </div>
    </div>
</section>

<section id="tentang" class="bg-[#F8FAFC] py-24">
    <div class="eco-container">
        <div class="mx-auto mb-12 max-w-3xl text-center">
            <span class="eco-badge">About EcoSystem</span>
            <h2 class="mt-4 text-4xl font-extrabold tracking-tight text-[#0F172A] md:text-5xl">Green economy partner for responsible industrial growth.</h2>
            <p class="mt-5 leading-8 text-slate-600">Dokumentasi pengolahan RDF dan pemanfaatan kembali material limbah untuk rantai nilai yang lebih bersih.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($rdfImages as $image)
            <div class="eco-card overflow-hidden">
                <img class="h-56 w-full object-cover transition duration-500 hover:scale-105" src="{{ $image }}" alt="Dokumentasi RDF EcoSystem">
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-[#14532D] py-20 text-white">
    <div class="eco-container">
        <div class="mb-10 grid gap-6 lg:grid-cols-[.9fr_1.1fr] lg:items-end">
            <div>
                <span class="eco-badge bg-white/10 text-[#22C55E]">Trusted by Industrial Partners</span>
                <h2 class="mt-4 text-4xl font-extrabold tracking-tight md:text-5xl">Built for manufacturers, logistics operators, and corporate ESG teams.</h2>
            </div>
            <p class="leading-8 text-white/70">Mitra dan klien lintas industri yang mendukung pengelolaan limbah, energi, dan konservasi lingkungan.</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4">
            @foreach ($clientLogos as $logo)
            <div class="rounded-3xl border border-white/10 bg-white p-4 shadow-sm">
                <img class="h-28 w-full object-contain" src="{{ $logo }}" alt="Logo klien EcoSystem">
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="kontak">

    <!-- Banner Contact -->

    <div class="relative h-[350px] overflow-hidden">

        <img
            src="https://images.unsplash.com/photo-1521791136064-7986c2920216"
            class="absolute inset-0 h-full w-full object-cover">

        <div class="absolute inset-0 bg-[#0B2F23]/75"></div>

        <div class="eco-container relative flex h-full items-center justify-center text-center text-white">

            <div>

                <span class="eco-badge bg-white/10 text-[#22C55E]">
                    Contact Us
                </span>

                <h2 class="mt-5 text-5xl font-extrabold">
                    Hubungi Kami
                </h2>

                <p class="mt-4 text-white/80">
                    EcoSystem - PT Adil Makmur Sentosa
                </p>

            </div>

        </div>

    </div>

    <!-- Contact Form -->

    <div class="bg-white py-24">

        <div class="eco-container">

            <div class="grid gap-12 lg:grid-cols-2">

                <!-- Form -->

                <div>

                    <h3 class="mb-8 text-3xl font-extrabold text-[#14532D]">
                        Kirim Pesan
                    </h3>

                    <form class="space-y-5">

                        <input
                            type="text"
                            placeholder="Nama Lengkap"
                            class="eco-input">

                        <input
                            type="email"
                            placeholder="Email"
                            class="eco-input">

                        <input
                            type="text"
                            placeholder="Perusahaan"
                            class="eco-input">

                        <textarea
                            rows="6"
                            placeholder="Tulis pesan Anda..."
                            class="eco-input"></textarea>

                        <button
                            class="eco-btn eco-btn-primary px-8 py-4">

                            Kirim Pesan

                        </button>

                    </form>

                </div>

                <!-- Contact Info -->

                <div>

                    <span class="eco-badge">
                        Contact Information
                    </span>

                    <h3 class="mt-4 text-4xl font-extrabold text-[#14532D]">
                        Get In Touch
                    </h3>

                    <p class="mt-5 leading-8 text-slate-600">

                        Tim EcoSystem siap membantu kebutuhan pengelolaan limbah,
                        pengolahan air, energi alternatif, serta program CSR dan
                        sustainability perusahaan Anda.

                    </p>

                    <div class="mt-10 grid gap-6">

                        <div class="flex items-start gap-4">

                            <div class="rounded-2xl bg-[#DCFCE7] p-3">
                                <i data-lucide="phone" class="h-5 w-5 text-[#166534]"></i>
                            </div>

                            <div>

                                <h4 class="font-bold text-[#14532D]">
                                    Telepon
                                </h4>

                                <p class="text-slate-600">
                                    +62 812 3456 7890
                                </p>

                            </div>

                        </div>

                        <div class="flex items-start gap-4">

                            <div class="rounded-2xl bg-[#DCFCE7] p-3">
                                <i data-lucide="mail" class="h-5 w-5 text-[#166534]"></i>
                            </div>

                            <div>

                                <h4 class="font-bold text-[#14532D]">
                                    Email
                                </h4>

                                <p class="text-slate-600">
                                    info@ecosystem.id
                                </p>

                            </div>

                        </div>

                        <div class="flex items-start gap-4">

                            <div class="rounded-2xl bg-[#DCFCE7] p-3">
                                <i data-lucide="map-pin" class="h-5 w-5 text-[#166534]"></i>
                            </div>

                            <div>

                                <h4 class="font-bold text-[#14532D]">
                                    Alamat
                                </h4>

                                <p class="text-slate-600">
                                    Jakarta Industrial Green Hub,
                                    Indonesia
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Maps -->

    <div class="h-[450px]">

        <iframe
            src="https://maps.google.com/maps?q=Jakarta&t=&z=10&ie=UTF8&iwloc=&output=embed"
            class="h-full w-full border-0"
            loading="lazy">
        </iframe>

    </div>

</section>

@include('partials.footer')
@endsection