@extends('layouts.app')

@section('title', 'Pupuk Organik Padat - EcoSystem')

@section('content')
@include('partials.header')

<section class="eco-container py-8">
    <div class="relative grid min-h-[390px] overflow-hidden rounded-[30px] bg-[#123F2C] p-8 text-white md:p-12">
        <img class="absolute inset-0 h-full w-full object-cover opacity-45" src="https://images.unsplash.com/photo-1599599810769-bcde5a160d32?auto=format&fit=crop&w=1600&q=80" alt="Tanah dan tangan">
        <div class="relative max-w-3xl self-center">
            <span class="eco-badge bg-white/14 text-[#B8F10F]">Pupuk Organik Padat</span>
            <h1 class="mt-5 text-4xl font-extrabold md:text-5xl">Menghidupkan tanah, menyehatkan bumi.</h1>
            <p class="mt-4 leading-8 text-white/78">Restorasi lahan dengan proses dekomposisi alami, kontrol aerasi, dan standar kualitas untuk hasil panen berkelanjutan.</p>
        </div>
    </div>
</section>

<section class="py-14">
    <div class="eco-container">
        <h2 class="mb-8 text-2xl font-extrabold text-[#123F2C]">Katalog Produk Unggulan</h2>
        <div class="grid gap-6 md:grid-cols-2">
            @foreach ([['Kompos Sampah Hijau','Terpopuler','Meningkatkan kapasitas ikat air, mengembalikan mikroorganisme tanah.','https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=80'], ['Pupuk Kandang','','Kaya NPK, efek jangka panjang, meningkatkan porositas tanah.','https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=900&q=80'], ['Media Tanam Siap Pakai','','Top soil, sekam bakar, dan kompos matang untuk bibit.','https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=900&q=80'], ['Bokashi','','Fermentasi cepat dengan mikroorganisme efektif untuk hara instan.','https://images.unsplash.com/photo-1530595467537-0b5996c41f2d?auto=format&fit=crop&w=900&q=80']] as $product)
            <article class="eco-card overflow-hidden">
                <div class="h-56"><img class="eco-img" src="{{ $product[3] }}" alt="{{ $product[0] }}"></div>
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <h3 class="text-xl font-extrabold text-[#123F2C]">{{ $product[0] }}</h3>
                        @if($product[1])
                        <span class="eco-badge">{{ $product[1] }}</span>
                        @endif
                    </div>
                    <p class="mt-3 text-sm leading-7 text-slate-600">{{ $product[2] }}</p>
                </div>
            </article>
            @endforeach
        </div>
        <div class="mt-10 text-center"><a href="/shop" class="eco-btn eco-btn-primary">Visit & Shop</a></div>
    </div>
</section>

<section class="eco-dark py-20 text-white">
    <div class="eco-container">
        <div class="mb-9 text-center">
            <span class="eco-badge bg-white/12 text-[#B8F10F]">Keunggulan Padat</span>
            <h2 class="mt-4 text-3xl font-extrabold">Mengapa Memilih Pupuk Padat Kami?</h2>
        </div>
        <div class="grid gap-5 md:grid-cols-4">
            @foreach ([['Memperbaiki Struktur','Aerasi dan drainase tanah lebih sehat.','sprout'], ['Kaya Nutrisi','Hara makro dan mikro slow release.','droplet'], ['Biologi Aktif','Memperbanyak mikroba baik tanah.','activity'], ['Praktis','Langsung tabur atau benam.','hand']] as $item)
            <div class="rounded-2xl border border-white/10 bg-white/6 p-6">
                <i data-lucide="{{ $item[2] }}" class="mb-4 h-8 w-8 text-[#B8F10F]"></i>
                <h3 class="font-extrabold">{{ $item[0] }}</h3>
                <p class="mt-2 text-xs leading-6 text-white/65">{{ $item[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-20">
    <div class="eco-container grid gap-6 md:grid-cols-2">
        <div class="eco-card p-8">
            <span class="eco-badge">Teknologi Ramah Lingkungan</span>
            <h2 class="mt-4 text-3xl font-extrabold text-[#123F2C]">Proses Aerasi Modern</h2>
            <p class="mt-4 leading-8 text-slate-600">Sistem forced aeration memantau oksigenasi selama dekomposisi, meminimalkan emisi metana, dan mempercepat kematangan pupuk tanpa bau menyengat.</p>
            <div class="mt-8 flex items-center gap-3 font-extrabold text-[#123F2C]"><i data-lucide="badge-check" class="h-5 w-5 text-[#B8F10F]"></i> Zero Emissions Goal</div>
        </div>
        <div class="relative min-h-[330px] overflow-hidden rounded-[28px]">
            <img class="eco-img" src="https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=1000&q=80" alt="Kemasan pupuk">
            <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-[#123F2C] to-transparent p-8 text-white">
                <h3 class="text-xl font-extrabold">Kemasan Tahan Lama</h3>
                <p class="mt-2 text-sm leading-6 text-white/72">Karung polipropilena tebal menjaga kualitas produk selama pengiriman dan penyimpanan.</p>
            </div>
        </div>
    </div>
</section>

<section class="eco-container mb-20 rounded-[28px] bg-[#ECF7D4] p-8 text-center md:p-12">
    <h2 class="text-3xl font-extrabold text-[#123F2C]">Mulai Transformasi Lahan Anda</h2>
    <p class="mx-auto mt-3 max-w-2xl leading-7 text-slate-600">Konsultasikan kebutuhan restorasi tanah skala kebun, taman kota, atau proyek industri.</p>
    <div class="mt-7 flex flex-wrap justify-center gap-3">
        <a href="/shop" class="eco-btn eco-btn-primary">Beli Sekarang</a>
        <a href="/#kontak" class="eco-btn eco-btn-outline">Hubungi Tim Ahli</a>
    </div>
</section>

@include('partials.footer')
@endsection