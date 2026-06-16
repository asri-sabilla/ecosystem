@extends('layouts.app')

@section('title', 'Produk Kami - EcoSystem')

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
$fiberImages = [
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/fiber-3.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/fiber-2.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/fiber-5.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/fiber-4.png',
'https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/fiber-1.png',
];
@endphp

<section class="eco-dark text-white">
    <div class="eco-container grid gap-10 py-20 md:grid-cols-[1fr_.8fr] md:items-center">
        <div>
            <span class="eco-badge bg-white/12 text-[#26E6A3]">Produk Kami</span>
            <h1 class="mt-5 text-4xl font-extrabold md:text-6xl">Teknologi Pengolahan Sampah</h1>
            <p class="mt-5 max-w-2xl leading-8 text-white/72">Produk dan teknologi pengolahan limbah untuk menghasilkan material bernilai, bahan bakar alternatif, serta peralatan operasional yang tahan lama.</p>
        </div>
        <div class="h-72 overflow-hidden rounded-[28px]">
            <img class="eco-img" src="https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-4.png" alt="Teknologi pengolahan sampah RDF">
        </div>
    </div>
</section>

<section class="py-20">
    <div class="eco-container grid gap-10 lg:grid-cols-[.95fr_1.05fr] lg:items-center">
        <div>
            <span class="eco-badge">Produk Kami</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#0B2F23] md:text-5xl">Teknologi Pengolahan Sampah</h2>
            <p class="mt-5 leading-8 text-slate-600">Teknologi pengolahan sampah yang digunakan menggunakan berbagai proses untuk mengolah sampah menjadi bahan bakar alternatif (Refuse Derived Fuel).</p>
            <p class="mt-4 leading-8 text-slate-600">Dengan mekanisme pemilahan, pencacahan, pengayakan hingga pengeringan, sampah organik maupun anorganik bisa diolah menjadi sesuatu yang bisa dimanfaatkan kembali untuk bahan bakar, pakan ternak, atau pupuk organik.</p>
        </div>
        <div class="relative overflow-hidden rounded-[30px] bg-[#0B2F23] shadow-2xl shadow-emerald-950/15">
            <video class="h-[380px] w-full object-cover opacity-90" controls playsinline poster="https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/rdf-1.png">
                <source src="https://adilmakmursentosa.co.id/wp-content/uploads/2025/01/Pengolahan-Air-AMS_compress.mp4" type="video/mp4">
            </video>
        </div>
    </div>
    <div class="eco-container mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ($rdfImages as $image)
        <div class="eco-card overflow-hidden">
            <img class="h-56 w-full object-cover transition duration-500 hover:scale-105" src="{{ $image }}" alt="Foto RDF EcoSystem">
        </div>
        @endforeach
    </div>
</section>

<section class="eco-ice py-20">
    <div class="eco-container">
        <div class="mx-auto max-w-4xl text-center">
            <span class="eco-badge">Produk Kami</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#0B2F23] md:text-5xl">Mesin dan Peralatan Berbahan Fiber</h2>
            <p class="mt-5 leading-8 text-slate-600">FRP atau Fiber Reinforced Polymer merupakan bahan komposit yang menggabungkan serat (fiber) dan resin (matriks polymer) untuk menghasilkan material yang kuat, ringan, dan tahan korosi. FRP memiliki keunggulan lebih ringan dari material tradisional seperti baja, sehingga memudahkan transportasi dan pemasangan. FRP juga memiliki daya tahan terhadap korosi dan bahan kimia.</p>
            <p class="mt-4 leading-8 text-slate-600">Dengan menggunakan FRP, produk dapat dirancang untuk memiliki umur panjang dengan biaya perawatan yang lebih rendah dibandingkan dengan produk berbahan dasar logam atau beton, serta mampu menahan berbagai kondisi lingkungan dan kimiawi yang korosif dan reaktif.</p>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ($fiberImages as $image)
            <div class="eco-card overflow-hidden">
                <img class="h-56 w-full object-cover transition duration-500 hover:scale-105" src="{{ $image }}" alt="Produk fiber EcoSystem">
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="eco-container">
        <div class="mb-10 text-center">
            <span class="eco-badge">Kategori Produk</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#0B2F23] md:text-5xl">Pilih Kategori Produk EcoSystem</h2>
            <p class="mx-auto mt-4 max-w-2xl leading-7 text-slate-600">Tiga kategori utama untuk kebutuhan pertanian organik, nutrisi cair, serta produk kerajinan dan peralatan berbahan fiber.</p>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ([['Pupuk Organik Padat','Untuk lahan, kebun, dan media tanam produktif.','/pupuk-padat','sprout'], ['Pupuk Organik Cair','Nutrisi cair hasil fermentasi berstandar industri.','/pupuk-cair','droplets'], ['Kerajinan & FRP','Produk estetis dan peralatan fiber dari material daur ulang.','/kerajinan','hammer']] as $item)
            <a href="{{ $item[2] }}" class="eco-card group p-8">
                <i data-lucide="{{ $item[3] }}" class="mb-8 h-11 w-11 text-[#10B981]"></i>
                <h2 class="text-2xl font-extrabold text-[#0B2F23]">{{ $item[0] }}</h2>
                <p class="mt-3 min-h-14 text-sm leading-7 text-slate-600">{{ $item[1] }}</p>
                <span class="mt-8 inline-flex items-center gap-2 font-extrabold text-[#0B2F23] group-hover:text-[#10B981]">Selengkapnya <i data-lucide="arrow-right" class="h-4 w-4"></i></span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="eco-container grid gap-8 md:grid-cols-[.9fr_1.1fr] md:items-center">
        <div>
            <span class="eco-badge">Kontak Pembelian</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#0B2F23]">Butuh penawaran produk dalam jumlah besar?</h2>
            <p class="mt-4 leading-7 text-slate-600">Tim kami siap membantu kebutuhan RDF, FRP, kebun, proyek CSR, kantor, dan industri.</p>
        </div>
        <form class="eco-card grid gap-4 p-6">
            <input class="eco-input" placeholder="Nama Perusahaan">
            <input class="eco-input" placeholder="Email / WhatsApp">
            <textarea class="eco-input min-h-28" placeholder="Produk dan jumlah yang dibutuhkan"></textarea>
            <button class="eco-btn eco-btn-primary">Kirim Permintaan</button>
        </form>
    </div>
</section>

@include('partials.footer')
@endsection