@extends('layouts.app')

@section('title', 'Pupuk Organik Cair - EcoSystem')

@section('content')
@include('partials.header')

<section class="eco-container py-8">
    <div class="relative grid min-h-[390px] overflow-hidden rounded-[30px] bg-[#0B2F23] p-8 text-white md:p-12">
        <img class="absolute inset-0 h-full w-full object-cover opacity-45" src="https://images.unsplash.com/photo-1592417817098-8f3d6eb18865?auto=format&fit=crop&w=1600&q=80" alt="Tetesan air dan tanaman">
        <div class="relative max-w-3xl self-center">
            <span class="eco-badge bg-white/14 text-[#26E6A3]">Pupuk Organik Cair</span>
            <h1 class="mt-5 text-4xl font-extrabold md:text-5xl">Nutrisi cair instan untuk pertumbuhan maksimal.</h1>
            <p class="mt-4 leading-8 text-white/78">Teknologi fermentasi limbah organik menjadi pupuk cair yang efisien, mudah diserap, dan mendukung pertanian modern.</p>
        </div>
    </div>
</section>

<section class="py-14">
    <div class="eco-container">
        <h2 class="mb-8 text-2xl font-extrabold text-[#0B2F23]">Katalog Produk Unggulan</h2>
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ([['POC Limbah Buah & Sayur','Kaya vitamin dan enzim pertumbuhan untuk regenerasi tanaman.','https://images.unsplash.com/photo-1608571423902-eed4a5ad8108?auto=format&fit=crop&w=900&q=80'], ['Lindi Terolah','Cairan fermentasi pekat untuk pemulihan struktur tanah.','https://images.unsplash.com/photo-1576086213369-97a306d36557?auto=format&fit=crop&w=900&q=80'], ['POC Perangsang Bunga/Buah','Formulasi generatif untuk mengurangi kerontokan bunga.','https://images.unsplash.com/photo-1463936575829-25148e1db1b8?auto=format&fit=crop&w=900&q=80'], ['Bio-Slurry','Mikrobia aktif untuk kesuburan tanah jangka panjang.','https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=900&q=80']] as $product)
            <article class="eco-card overflow-hidden">
                <div class="h-56"><img class="eco-img" src="{{ $product[2] }}" alt="{{ $product[0] }}"></div>
                <div class="p-6">
                    <h3 class="text-xl font-extrabold text-[#0B2F23]">{{ $product[0] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product[1] }}</p>
                    <a href="/shop" class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold text-[#10B981]">Selengkapnya <i data-lucide="arrow-right" class="h-4 w-4"></i></a>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-10 text-center"><a href="/shop" class="eco-btn eco-btn-primary">Visit & Shop</a></div>
    </div>
</section>

<section class="eco-ice py-18">
    <div class="eco-container">
        <div class="mb-9 text-center">
            <span class="eco-badge">Manfaat Cair</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#0B2F23]">Mengapa Memilih Pupuk Cair Kami?</h2>
        </div>
        <div class="grid gap-5 md:grid-cols-4">
            @foreach ([['Penyerapan Cepat','Mudah diserap akar dan daun.','zap'], ['Nutrisi Instan','Mengandung hormon alami.','flask-conical'], ['Ramah Lingkungan','Bebas bahan kimia berbahaya.','leaf'], ['Efisiensi Tinggi','Mudah diaplikasikan merata.','spray-can']] as $item)
            <div class="eco-card p-6">
                <i data-lucide="{{ $item[2] }}" class="mb-4 h-8 w-8 text-[#10B981]"></i>
                <h3 class="font-extrabold">{{ $item[0] }}</h3>
                <p class="mt-2 text-xs leading-6 text-slate-600">{{ $item[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="eco-container grid gap-10 md:grid-cols-2 md:items-center">
        <div class="h-[420px] overflow-hidden rounded-[30px]"><img class="eco-img" src="https://images.unsplash.com/photo-1581093450021-4a7360e9a6b5?auto=format&fit=crop&w=1000&q=80" alt="Proses produksi cair"></div>
        <div>
            <span class="eco-badge">Standar Industri</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#0B2F23]">Proses Production Berstandar Industri</h2>
            <div class="mt-8 grid gap-5">
                @foreach (['Sortasi sampah organik dengan kadar nutrisi tinggi.', 'Fermentasi terkontrol untuk menjaga mikroba aktif.', 'Filtrasi mikro agar pupuk bersih dan mudah diaplikasikan.', 'Pengemasan higienis untuk distribusi ritel maupun grosir.'] as $i => $step)
                <div class="flex gap-4">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#0B2F23] font-extrabold text-white">{{ $i + 1 }}</span>
                    <p class="leading-7 text-slate-600">{{ $step }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@include('partials.footer')
@endsection