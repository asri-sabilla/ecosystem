@extends('layouts.app')

@section('title', 'Kerajinan Daur Ulang - EcoSystem')

@section('content')
@include('partials.header')

<section class="relative">
    <div class="eco-container py-8">
        <div class="relative grid min-h-[390px] overflow-hidden rounded-[30px] bg-[#123F2C] p-8 text-white md:p-12">
            <img class="absolute inset-0 h-full w-full object-cover opacity-45" src="https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=1600&q=80" alt="Kerajinan daur ulang">
            <div class="relative mt-auto max-w-2xl">
                <span class="eco-badge bg-white/14 text-[#B8F10F]">Kerajinan</span>
                <h1 class="mt-5 text-4xl font-extrabold md:text-5xl">Seni Pengolahan Kembali</h1>
                <p class="mt-4 leading-8 text-white/78">Transformasi limbah industri menjadi elemen estetika untuk ruang hidup dan fasilitas modern.</p>
            </div>
        </div>
    </div>
</section>

<section class="py-14">
    <div class="eco-container">
        <h2 class="mb-8 text-2xl font-extrabold text-[#123F2C]">Katalog Produk Unggulan</h2>
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ([['Eco-Pot','Aerasi akar maksimal, menjaga kelembapan, mencegah jamur akar.','https://images.unsplash.com/photo-1485955900006-10f4d324d411?auto=format&fit=crop&w=900&q=80'], ['Furniture Minimalis','Desain ergonomis, estetika modern, konstruksi kokoh.','https://images.unsplash.com/photo-1581428982868-e410dd047a90?auto=format&fit=crop&w=900&q=80'], ['Dekorasi Dinding','Karakter unik, bantu redam suara, mudah dipasang.','https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=900&q=80'], ['Bak Sampah Terpilah','Tahan korosi, modular, higienis untuk area publik.','https://images.unsplash.com/photo-1611284446314-60a58ac0deb9?auto=format&fit=crop&w=900&q=80']] as $product)
            <article class="eco-card overflow-hidden">
                <div class="h-56"><img class="eco-img" src="{{ $product[2] }}" alt="{{ $product[0] }}"></div>
                <div class="p-6">
                    <h3 class="text-xl font-extrabold text-[#123F2C]">{{ $product[0] }}</h3>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product[1] }}</p>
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
            <span class="eco-badge">Nilai Produk</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#123F2C]">Mengapa Memilih Produk Kerajinan Kami?</h2>
        </div>
        <div class="grid gap-5 md:grid-cols-4">
            @foreach ([['Estetika Berkelanjutan','Daur ulang yang tampil modern.','sparkles'], ['Ketahanan Material','Diuji untuk pemakaian panjang.','shield-check'], ['Kustomisasi Presisi','Ukuran dan warna dapat disesuaikan.','sliders-horizontal'], ['Dampak Lingkungan','Mengurangi beban limbah industri.','globe-2']] as $item)
            <div class="eco-card p-6 text-center">
                <i data-lucide="{{ $item[2] }}" class="mx-auto mb-4 h-8 w-8 text-[#B8F10F]"></i>
                <h3 class="font-extrabold">{{ $item[0] }}</h3>
                <p class="mt-2 text-xs leading-6 text-slate-600">{{ $item[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="eco-container grid overflow-hidden rounded-[30px] bg-[#123F2C] text-white md:grid-cols-2">
        <div class="p-8 md:p-12">
            <h2 class="text-3xl font-extrabold">Edukasi Proses & Material</h2>
            <div class="mt-8 grid gap-5">
                @foreach (['Pembersihan ultrasonik untuk menghilangkan residu mikro.', 'Rekayasa komposit untuk meningkatkan kekuatan material.', 'Finishing artisan agar detail produk rapi dan unik.'] as $i => $step)
                <div class="flex gap-4">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#B8F10F] font-extrabold text-[#123F2C]">{{ $i + 1 }}</span>
                    <p class="leading-7 text-white/75">{{ $step }}</p>
                </div>
                @endforeach
            </div>
        </div>
        <img class="min-h-[360px] w-full object-cover" src="https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1000&q=80" alt="Proses produksi kerajinan">
    </div>
</section>

@include('partials.footer')
@endsection