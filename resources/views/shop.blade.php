@extends('layouts.app')

@section('title', 'Toko EcoSystem')

@section('content')
@include('partials.header')

<section class="eco-dark text-white">
    <div class="eco-container grid gap-8 py-16 md:grid-cols-[1fr_.9fr] md:items-center">
        <div>
            <span class="eco-badge bg-white/12 text-[#26E6A3]">Marketplace</span>
            <h1 class="mt-5 text-4xl font-extrabold md:text-6xl">Katalog EcoSystem</h1>
            <p class="mt-4 max-w-2xl leading-8 text-white/72">Produk hijau dari limbah industri dan organik yang siap dibeli langsung.</p>
        </div>
        <form method="GET" action="{{ route('shop.index') }}" class="relative">
            <i data-lucide="search" class="absolute left-5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400"></i>
            <input name="search" value="{{ request('search') }}" class="w-full rounded-2xl border border-white/15 bg-white px-14 py-5 text-[#0B2F23] outline-none" placeholder="Cari pupuk atau kerajinan...">
        </form>
    </div>
</section>

<main class="eco-container grid gap-7 py-12 lg:grid-cols-[280px_1fr]">
    <aside class="eco-card h-fit p-6">
        <form method="GET" action="{{ route('shop.index') }}">
            <h2 class="mb-5 text-lg font-extrabold text-[#0B2F23]">Filter Produk</h2>
            <div class="grid gap-3">
                <h3 class="text-sm font-extrabold">Kategori</h3>
                <label class="flex items-center gap-3 text-sm text-slate-600">
                    <input type="radio" name="category" value="Semua Produk" class="h-4 w-4 accent-[#10B981]" {{ !request('category') || request('category') === 'Semua Produk' ? 'checked' : '' }}>
                    Semua Produk
                </label>
                @foreach ($categories as $cat)
                <label class="flex items-center gap-3 text-sm text-slate-600">
                    <input type="radio" name="category" value="{{ $cat }}" class="h-4 w-4 accent-[#10B981]" {{ request('category') === $cat ? 'checked' : '' }}>
                    {{ $cat }}
                </label>
                @endforeach
            </div>
            <div class="mt-7">
                <h3 class="mb-3 text-sm font-extrabold">Rentang Harga</h3>
                <div class="grid grid-cols-2 gap-3">
                    <input name="min" value="{{ request('min') }}" class="eco-input px-3" placeholder="Min">
                    <input name="max" value="{{ request('max') }}" class="eco-input px-3" placeholder="Max">
                </div>
            </div>
            <button class="eco-btn eco-btn-primary mt-5 w-full">Terapkan Filter</button>
            <a href="{{ route('shop.index') }}" class="eco-btn eco-btn-outline mt-3 w-full">Reset</a>
        </form>
    </aside>

    <section>
        @if(session('success'))
        <div class="mb-5 rounded-2xl bg-[#DDFBF0] p-4 text-sm font-bold text-[#0B2F23]">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="mb-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ session('error') }}</div>
        @endif
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-2xl font-extrabold text-[#0B2F23]">Produk Terpilih</h2>
            <span class="text-sm font-semibold text-slate-500">Menampilkan {{ $products->count() }} produk</span>
        </div>
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($products as $product)
            <article class="eco-card group overflow-hidden">
                <div class="relative h-52 overflow-hidden">
                    <img class="eco-img transition duration-500 group-hover:scale-105" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <span class="eco-badge absolute left-4 top-4">{{ $product->badge ?? $product->category }}</span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-extrabold text-[#0B2F23]">{{ $product->name }}</h3>
                    <p class="mt-2 min-h-12 text-sm leading-6 text-slate-600">{{ $product->description }}</p>
                    <div class="mt-4 flex items-center justify-between gap-3">
                        <strong class="text-xl text-[#10B981]">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                        <form method="POST" action="{{ route('shop.favorite', $product) }}">
                            @csrf
                            <button class="grid h-11 w-11 place-items-center rounded-xl border border-emerald-950/10 text-[#0B2F23] hover:bg-[#DDFBF0]" aria-label="Favorit">
                                <i data-lucide="heart" class="h-5 w-5 {{ in_array($product->id, $favorites, true) ? 'fill-[#10B981] text-[#10B981]' : '' }}"></i>
                            </button>
                        </form>
                    </div>
                    <div class="mt-2 text-xs font-semibold text-slate-500">Stok: {{ $product->stock }}</div>
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button class="eco-btn eco-btn-primary mt-5 w-full" {{ $product->stock < 1 ? 'disabled' : '' }}>
                            <i data-lucide="shopping-cart" class="h-5 w-5"></i> Tambah
                        </button>
                    </form>
                </div>
            </article>
            @empty
            <div class="eco-card col-span-full p-10 text-center">
                <h3 class="text-xl font-extrabold text-[#0B2F23]">Produk tidak ditemukan</h3>
                <p class="mt-2 text-slate-500">Coba kata kunci atau filter harga lain.</p>
            </div>
            @endforelse
        </div>
    </section>
</main>

@include('partials.footer')
@endsection