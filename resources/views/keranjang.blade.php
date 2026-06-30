@extends('layouts.app')

@section('title', 'Keranjang Belanja - EcoSystem')

@section('content')
@include('partials.header')

<main class="eco-ice min-h-screen pb-28">
    <div class="eco-container py-10">
        <h1 class="text-3xl font-extrabold text-[#0B2F23]">Keranjang Belanja</h1>
        @if(session('success'))
        <div class="mt-5 rounded-2xl bg-[#DDFBF0] p-4 text-sm font-bold text-[#0B2F23]">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ session('error') }}</div>
        @endif

        @if($items->isEmpty())
        <div class="eco-card mt-6 p-10 text-center">
            <i data-lucide="shopping-cart" class="mx-auto mb-4 h-12 w-12 text-[#10B981]"></i>
            <h2 class="text-2xl font-extrabold text-[#0B2F23]">Keranjang masih kosong</h2>
            <p class="mt-2 text-slate-500">Pilih produk hijau dari marketplace EcoSystem.</p>
            <a href="{{ route('shop.index') }}" class="eco-btn eco-btn-primary mt-6">Mulai Belanja</a>
        </div>
        @else
        <div class="mt-6 overflow-hidden rounded-[24px] border border-emerald-950/10 bg-white shadow-sm">
            <div class="hidden grid-cols-[1.5fr_1fr_1fr_1fr_80px] gap-4 border-b bg-slate-50 p-5 text-sm font-extrabold text-slate-500 md:grid">
                <span>Produk</span><span>Varian</span><span>Jumlah</span><span>Harga</span><span></span>
            </div>
            @foreach ($items as $item)
            @php($product = $item['product'])
            <div class="grid gap-4 border-b p-5 md:grid-cols-[1.5fr_1fr_1fr_1fr_80px] md:items-center">
                <div class="flex items-center gap-4">
                    <img class="h-20 w-20 rounded-2xl object-cover" src="{{ $product->image_url }}" alt="{{ $product->name }}">
                    <div>
                        <h2 class="font-extrabold text-[#0B2F23]">{{ $product->name }}</h2>
                        <p class="text-sm text-slate-500">PT Adil Makmur Sentosa Official Store</p>
                    </div>
                </div>
                <span class="rounded-xl bg-slate-50 px-4 py-3 text-sm font-bold text-slate-600">{{ $product->category }}</span>
                <form method="POST" action="{{ route('cart.update', $product) }}" class="flex w-fit items-center rounded-xl border border-emerald-950/10">
                    @csrf
                    @method('PATCH')
                    <button name="quantity" value="{{ max(0, $item['quantity'] - 1) }}" class="px-4 py-3"><i data-lucide="minus" class="h-4 w-4"></i></button>
                    <span class="px-3 font-extrabold">{{ $item['quantity'] }}</span>
                    <button name="quantity" value="{{ $item['quantity'] + 1 }}" class="px-4 py-3"><i data-lucide="plus" class="h-4 w-4"></i></button>
                </form>
                <strong class="text-lg text-[#10B981]">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong>
                <form method="POST" action="{{ route('cart.remove', $product) }}">
                    @csrf
                    @method('DELETE')
                    <button class="grid h-11 w-11 place-items-center rounded-xl text-red-500 hover:bg-red-50" aria-label="Hapus"><i data-lucide="trash-2" class="h-5 w-5"></i></button>
                </form>
            </div>
            @endforeach
            <div class="flex flex-wrap items-center justify-between gap-4 p-5">
                <div class="eco-btn eco-btn-outline"><i data-lucide="ticket-percent" class="h-5 w-5"></i> Voucher EcoSystem</div>
                <span class="text-sm font-semibold text-slate-500">{{ $discount > 0 ? 'Voucher Rp 20.000 aktif' : 'Belanja Rp 100.000 untuk voucher Rp 20.000' }}</span>
            </div>
        </div>
        @endif
    </div>

    @if($items->isNotEmpty())
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-emerald-950/10 bg-white/95 backdrop-blur">
        <div class="eco-container flex flex-col gap-4 py-4 md:flex-row md:items-center md:justify-between">
            <div class="rounded-2xl bg-[#DDFBF0] px-5 py-3 text-sm font-bold text-[#0B2F23]"><i data-lucide="leaf" class="mr-2 inline h-4 w-4"></i> Eco-Impact: hemat estimasi {{ $carbonSaving }} kg CO2e.</div>
            <div class="flex items-center justify-between gap-6">
                <div><span class="block text-xs text-slate-500">Total</span><strong class="text-2xl text-[#0B2F23]">Rp {{ number_format($total, 0, ',', '.') }}</strong></div>
                <a href="{{ route('checkout.show') }}" class="eco-btn eco-btn-primary">Checkout</a>
            </div>
        </div>
    </div>
    @endif
</main>
@endsection
