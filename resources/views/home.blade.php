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
$services = [
['recycle', 'Waste Management', 'Pengelolaan limbah B3 dan non B3 dengan pendekatan terukur untuk operasional industri.'],
['droplets', 'Water Treatment', 'Instalasi pengolahan air yang membantu menjaga standar kualitas dan efisiensi.'],
['factory', 'Industrial Processing', 'Pengolahan material organik, non organik, medis, dan FABA menjadi nilai baru.'],
['leaf', 'Green Economy', 'Solusi keberlanjutan untuk ESG, CSR, dan target ekonomi sirkular perusahaan.'],
];
@endphp

@push('styles')
<style>
    .hero-shell {
        min-height: calc(100vh - 84px);
    }

    .hero-video {
        filter: saturate(.82) contrast(1.06);
    }

    .hero-overlay {
        background:
            radial-gradient(circle at 18% 22%, rgba(198, 255, 0, .2), transparent 24%),
            linear-gradient(90deg, rgba(5, 27, 18, .96) 0%, rgba(9, 48, 31, .82) 47%, rgba(5, 27, 18, .42) 100%);
    }

    .metric-card {
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .18);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .14);
        backdrop-filter: blur(18px);
    }

    .section-kicker::before {
        content: "";
        width: 28px;
        height: 8px;
        border-radius: 999px;
        background: var(--acid);
        box-shadow: 14px 0 0 rgba(198, 255, 0, .32);
    }

    .service-card {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(16, 67, 45, .12);
        background: #fff;
    }

    .service-card::after {
        content: "";
        position: absolute;
        inset: auto 18px 0 18px;
        height: 3px;
        border-radius: 999px 999px 0 0;
        background: var(--acid);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .28s ease;
    }

    .service-card:hover::after,
    .service-card.is-active::after {
        transform: scaleX(1);
    }

    .dark-panel {
        background:
            linear-gradient(135deg, rgba(198, 255, 0, .12), transparent 32%),
            linear-gradient(145deg, #082318 0%, #123F2C 58%, #0A2D20 100%);
    }

    .vision-mission-visual {
        min-height: 300px;
        background-position: center;
        background-size: cover;
        background-repeat: no-repeat;
    }

    .gallery-card img,
    .story-image img {
        filter: saturate(.8) contrast(1.05);
    }

    .gallery-card:hover img,
    .story-image:hover img {
        filter: saturate(1) contrast(1.08);
    }

    .partner-logo-slider {
        position: relative;
        overflow: hidden;
        -webkit-mask-image: linear-gradient(90deg, transparent, #000 9%, #000 91%, transparent);
        mask-image: linear-gradient(90deg, transparent, #000 9%, #000 91%, transparent);
    }

    .partner-logo-track {
        display: flex;
        width: max-content;
        align-items: center;
        gap: clamp(3rem, 7vw, 5rem);
        animation: partnerLogoScroll 28s linear infinite;
    }

    .partner-logo-slider:hover .partner-logo-track {
        animation-play-state: paused;
    }

    .partner-logo-item {
        display: flex;
        width: clamp(9rem, 18vw, 13rem);
        height: 7rem;
        flex: 0 0 auto;
        align-items: center;
        justify-content: center;
        border-radius: 20px;
        background: #fff;
        border: 1px solid rgba(16, 67, 45, .08);
        box-shadow: 0 14px 34px rgba(7, 35, 24, .07);
    }

    .partner-logo-item img {
        max-height: 6.3rem;
        width: auto;
        max-width: 82%;
        object-fit: contain;
        opacity: .92;
        transition: transform .3s ease, opacity .3s ease;
    }

    .partner-logo-item:hover img {
        transform: scale(1.08);
        opacity: 1;
    }

    .marquee-band {
        display: flex;
        width: max-content;
        animation: marqueeBand 22s linear infinite;
    }

    .contact-panel {
        background:
            radial-gradient(circle at 12% 0%, rgba(198, 255, 0, .34), transparent 26%),
            linear-gradient(135deg, #C6FF00 0%, #A9E900 52%, #D8FF63 100%);
    }

    @keyframes partnerLogoScroll {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(calc(-50% - clamp(1.5rem, 3.5vw, 2.5rem)));
        }
    }

    @keyframes marqueeBand {
        from {
            transform: translateX(0);
        }

        to {
            transform: translateX(-50%);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .partner-logo-track,
        .marquee-band {
            animation: none;
        }
    }
</style>
@endpush

<section class="hero-shell relative overflow-hidden bg-[#061A12]">
    <video class="hero-video absolute inset-0 h-full w-full object-cover" preload="auto" playsinline autoplay muted loop>
        <source src="https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/Profile-Hero-Banner-compress.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay absolute inset-0"></div>
    <div class="eco-container relative grid min-h-[calc(100vh-84px)] items-center py-24 text-white lg:grid-cols-[1.05fr_.95fr] lg:gap-14">
        <div>
            <span class="section-kicker inline-flex items-center gap-3 text-xs font-extrabold uppercase tracking-[.24em] text-[#C6FF00]">PT Adil Makmur Sentosa</span>
            <h1 class="mt-7 max-w-4xl text-5xl font-black leading-[.98] tracking-tight md:text-7xl">
                Industrial waste solutions for a cleaner circular economy.
            </h1>
            <p class="mt-7 max-w-2xl text-base leading-8 text-white/78 md:text-lg">
                EcoSystem membantu perusahaan mengelola air, limbah industri, energi alternatif, dan pemanfaatan kembali material dengan sistem logistik terintegrasi.
            </p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="#layanan" class="eco-btn bg-[#C6FF00] px-6 py-4 text-[#092016] shadow-xl shadow-lime-950/20">Jelajahi Layanan <i data-lucide="arrow-right" class="h-5 w-5"></i></a>
                <a href="#kontak" class="eco-btn border border-white/20 bg-white/10 px-6 py-4 text-white backdrop-blur hover:bg-white/18">Konsultasi Sekarang</a>
            </div>
        </div>

        <div class="mt-14 grid gap-4 lg:mt-0">
            <div class="metric-card rounded-[28px] p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ([['3k+', 'Successful Projects'], ['200+', 'Expert Team'], ['350+', 'Happy Customers'], ['16+', 'Years Experience']] as $metric)
                    <div class="rounded-2xl border border-white/10 bg-white/8 p-5">
                        <strong class="block text-3xl font-black text-[#C6FF00]" data-count="{{ preg_replace('/\D/', '', $metric[0]) }}">{{ $metric[0] }}</strong>
                        <span class="mt-1 block text-sm font-semibold text-white/70">{{ $metric[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="metric-card rounded-[28px] p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <span class="text-sm font-bold text-white/62">Sustainability Readiness</span>
                        <strong class="mt-1 block text-2xl text-white">Integrated Logistic & Waste Management</strong>
                    </div>
                    <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-[#C6FF00] text-[#092016]"><i data-lucide="badge-check" class="h-7 w-7"></i></span>
                </div>
                <div class="mt-6 h-2 overflow-hidden rounded-full bg-white/14">
                    <div class="h-full w-[88%] rounded-full bg-[#C6FF00]"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="layanan" class="bg-[#F4F6EF] py-20">
    <div class="eco-container">
        <div class="mx-auto mb-10 max-w-4xl text-center">
            <div>
                <span class="section-kicker inline-flex items-center justify-center gap-3 text-xs font-extrabold uppercase tracking-[.2em] text-[#123F2C]">Our Services</span>
                <h2 class="mx-auto mt-4 max-w-3xl text-4xl font-black tracking-tight text-[#0B1F16] md:text-6xl">Built for industrial operations that need accountable environmental systems.</h2>
            </div>
            <p class="mx-auto mt-5 max-w-2xl leading-8 text-[#617064]">Solusi yang dirancang untuk membantu perusahaan bergerak lebih efisien, patuh, dan menarik di mata mitra ESG.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($services as $index => $service)
            <article class="service-card rounded-[28px] p-7 transition duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-emerald-950/10 {{ $index === 1 ? 'is-active' : '' }}">
                <span class="grid h-14 w-14 place-items-center rounded-2xl {{ $index === 1 ? 'bg-[#C6FF00]' : 'bg-[#E7F3D0]' }} text-[#123F2C]">
                    <i data-lucide="{{ $service[0] }}" class="h-7 w-7"></i>
                </span>
                <h3 class="mt-8 text-xl font-black text-[#123F2C]">{{ $service[1] }}</h3>
                <p class="mt-4 min-h-24 leading-7 text-[#667064]">{{ $service[2] }}</p>
                <a href="#kontak" class="mt-6 inline-flex items-center gap-2 text-sm font-black text-[#123F2C]">Diskusi kebutuhan <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section id="visi-misi" class="bg-white py-24">
    <div class="eco-container">
        <div class="mx-auto mb-14 max-w-4xl text-center">
            <span class="section-kicker inline-flex items-center justify-center gap-3 text-xs font-extrabold uppercase tracking-[.2em] text-[#123F2C]">Vision & Mission</span>
            <h2 class="mt-4 text-4xl font-black tracking-tight text-[#0B1F16] md:text-6xl">A cleaner operating model for modern industry.</h2>
        </div>

        <div class="grid gap-16 lg:gap-24">
            <article class="grid items-center gap-0 lg:grid-cols-[1.08fr_.92fr]">
                <div class="vision-mission-visual group relative overflow-hidden rounded-[28px] bg-[#123F2C] shadow-2xl shadow-emerald-950/12 md:min-h-[360px]" style="background-image: url('https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/visi2.png');" role="img" aria-label="Ilustrasi visi EcoSystem"></div>
                <div class="relative z-10 -mt-12 rounded-[24px] bg-[#008C3D] p-8 text-white shadow-2xl shadow-emerald-950/18 md:p-10 lg:-ml-24 lg:mt-0">
                    <div class="flex items-start gap-5">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-[#C6FF00] text-[#092016]"><i data-lucide="eye" class="h-6 w-6"></i></span>
                        <div>
                            <h3 class="text-3xl font-black">Visi</h3>
                            <p class="mt-4 leading-8 text-white/88">Menjadi mitra bisnis yang terpercaya dengan menyediakan layanan logistic dan waste management system yang terintegrasi untuk mendukung tercapainya Green Economy bagi mitra kegiatan usaha yang berkelanjutan.</p>
                        </div>
                    </div>
                </div>
            </article>

            <article class="grid items-center gap-0 lg:grid-cols-[.92fr_1.08fr]">
                <div class="relative z-10 order-2 -mt-12 rounded-[24px] bg-[#008C3D] p-8 text-white shadow-2xl shadow-emerald-950/18 md:p-10 lg:order-1 lg:-mr-24 lg:mt-0">
                    <div class="flex items-start gap-5">
                        <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-[#C6FF00] text-[#092016]"><i data-lucide="target" class="h-6 w-6"></i></span>
                        <div>
                            <h3 class="text-3xl font-black">Misi</h3>
                            <p class="mt-4 leading-8 text-white/88">Mengurangi limbah dengan cara mengolah berbagai macam limbah, mulai dari limbah organik dan non organik, limbah B3 dan non B3 industri & medis, serta limbah fly ash dan bottom ash (FABA), untuk dikelola dan dimanfaatkan kembali menjadi produk dengan nilai ekonomis tinggi.</p>
                        </div>
                    </div>
                </div>
                <div class="vision-mission-visual group relative order-1 overflow-hidden rounded-[28px] bg-[#123F2C] shadow-2xl shadow-emerald-950/12 md:min-h-[360px] lg:order-2" style="background-image: url('https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/misi-2.png');" role="img" aria-label="Ilustrasi misi EcoSystem"></div>
            </article>
        </div>
    </div>
</section>

<section id="tentang" class="dark-panel overflow-hidden py-24 text-white">
    <div class="eco-container">
        <div class="mx-auto max-w-4xl text-center">
            <div>
                <span class="section-kicker inline-flex items-center justify-center gap-3 text-xs font-extrabold uppercase tracking-[.2em] text-[#C6FF00]">About EcoSystem</span>
                <h2 class="mx-auto mt-4 text-4xl font-black tracking-tight md:text-6xl">Responsible growth starts with visible impact.</h2>
            </div>
            <p class="mx-auto mt-5 max-w-2xl leading-8 text-white/72">Dokumentasi pengolahan RDF dan pemanfaatan kembali material limbah untuk rantai nilai yang lebih bersih. Semua foto tetap digunakan sebagai bukti visual kegiatan EcoSystem.</p>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($rdfImages as $index => $image)
            <figure class="gallery-card group overflow-hidden rounded-[22px] border border-white/12 bg-white/8">
                <img class="h-52 w-full object-cover transition duration-700 group-hover:scale-105" src="{{ $image }}" alt="Dokumentasi RDF EcoSystem">
            </figure>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-[#F4F6EF] py-20">
    <div class="eco-container">
        <div class="mx-auto mb-12 max-w-3xl text-center">
            <span class="section-kicker inline-flex items-center justify-center gap-3 text-xs font-extrabold uppercase tracking-[.2em] text-[#123F2C]">Industrial Partners</span>
            <h2 class="mt-5 text-4xl font-black tracking-tight text-[#0B1F16] md:text-6xl">Trusted by companies that care about measurable sustainability.</h2>
            <p class="mt-5 leading-8 text-[#667064]">Dipercaya berbagai perusahaan dan institusi di Indonesia.</p>
        </div>

        <div class="partner-logo-slider py-6">
            <div class="partner-logo-track">
                @foreach($clientLogos as $logo)
                <div class="partner-logo-item">
                    <img src="{{ $logo }}" alt="Partner EcoSystem">
                </div>
                @endforeach

                @foreach($clientLogos as $logo)
                <div class="partner-logo-item" aria-hidden="true">
                    <img src="{{ $logo }}" alt="">
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="overflow-hidden border-y border-[#123F2C]/10 bg-[#123F2C] py-4 text-white">
    <div class="marquee-band gap-10">
        @foreach (array_merge($services, $services) as $service)
        <span class="inline-flex items-center gap-10 text-sm font-black uppercase tracking-[.18em] text-white/82">
            {{ $service[1] }}
            <i data-lucide="sparkle" class="h-4 w-4 text-[#C6FF00]"></i>
        </span>
        @endforeach
    </div>
</section>

<section class="bg-white py-24">
    <div class="eco-container">
        <div class="mx-auto mb-12 max-w-4xl text-center">
            <div>
                <span class="section-kicker inline-flex items-center justify-center gap-3 text-xs font-extrabold uppercase tracking-[.2em] text-[#123F2C]">Work Process</span>
                <h2 class="mx-auto mt-4 text-4xl font-black tracking-tight text-[#0B1F16] md:text-6xl">Step-by-step to sustainable growth.</h2>
            </div>
            <p class="mx-auto mt-5 max-w-2xl leading-8 text-[#667064]">Pendekatan kerja dibuat transparan agar customer memahami kebutuhan, solusi, dan impact yang bisa dicapai.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-3">
            @foreach ([['Discover & Strategize', 'Audit kebutuhan, jenis limbah, kondisi operasional, dan target keberlanjutan perusahaan.'], ['Execute & Optimize', 'Implementasi solusi pengolahan, logistik, dan pemanfaatan kembali material secara bertahap.'], ['Analyze & Grow', 'Evaluasi hasil, dampak, efisiensi, dan peluang pengembangan program jangka panjang.']] as $index => $step)
            <article class="eco-card p-8">
                <span class="text-6xl font-black text-[#123F2C]/10">0{{ $index + 1 }}</span>
                <h3 class="mt-6 text-2xl font-black text-[#123F2C]">{{ $step[0] }}</h3>
                <p class="mt-4 leading-8 text-[#667064]">{{ $step[1] }}</p>
            </article>
            @endforeach
        </div>
    </div>
</section>

<section id="kontak" class="bg-[#F4F6EF] pb-0 pt-6">
    <div class="eco-container">
        <div class="contact-panel overflow-hidden rounded-[28px] p-6 shadow-2xl shadow-emerald-950/12 md:p-8">
            <div class="grid items-center gap-6 lg:grid-cols-[1.25fr_.75fr]">
                <div>
                    <span class="inline-flex rounded-full bg-[#123F2C] px-3 py-1.5 text-[11px] font-black uppercase tracking-[.18em] text-white">Contact Us</span>
                    <h2 class="mt-4 max-w-3xl text-3xl font-black leading-tight text-[#092016] md:text-4xl">Berminat berkolaborasi untuk sistem lingkungan yang lebih kuat?</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-7 text-[#123F2C]/86 md:text-base">
                        Kami siap membantu kebutuhan pengelolaan limbah industri, pengolahan air, serta solusi Green Economy untuk perusahaan Anda.
                    </p>
                    <div class="mt-5 flex flex-wrap items-center gap-3 text-sm text-[#123F2C] md:text-base">
                        <span class="grid h-10 w-10 place-items-center rounded-2xl bg-white/72"><i data-lucide="mail" class="h-5 w-5"></i></span>
                        <span class="font-bold">Email Perusahaan:</span>
                        <a href="mailto:info@ecosystem.id" class="font-black underline decoration-[#123F2C]/30 underline-offset-4 hover:decoration-[#123F2C]">info@ecosystem.id</a>
                    </div>
                </div>

                <div class="flex justify-start lg:justify-end">
                    <a href="https://mail.google.com/mail/?view=cm&fs=1&to=info@ecosystem.id&su=Permintaan%20Kerjasama%20EcoSystem"
                        target="_blank"
                        class="eco-btn rounded-2xl bg-[#123F2C] px-7 py-4 text-base font-black text-white shadow-xl shadow-emerald-950/20 hover:bg-[#061A12]">
                        CONTACT US
                        <i data-lucide="arrow-right" class="h-5 w-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.service-card').forEach((card) => {
        card.addEventListener('mouseenter', () => {
            document.querySelectorAll('.service-card').forEach((item) => item.classList.remove('is-active'));
            card.classList.add('is-active');
        });
    });
</script>
@endpush
