@php
    $showCart = request()->is('shop', 'products', 'keranjang', 'cart', 'checkout', 'invoice', 'invoice/*', 'pupuk-padat', 'pupuk-cair', 'kerajinan');
@endphp

<header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="eco-container flex h-20 items-center justify-between gap-4">
        <a href="/" class="flex items-center gap-3">
            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-[#14532D] text-[#22C55E]">
                <i data-lucide="leaf" class="h-5 w-5"></i>
            </span>
            <span class="text-xl font-extrabold tracking-tight text-[#14532D]">EcoSystem</span>
        </a>

        <nav class="hidden items-center gap-8 text-sm md:flex">
            <a href="/" class="nav-link">Beranda</a>
            <a href="/products" class="nav-link">Produk</a>
            <a href="/shop" class="nav-link">Marketplace</a>
            <a href="/account" class="nav-link">Akun</a>
            <a href="/#kontak" class="nav-link">Kontak</a>
        </nav>

        <div class="flex items-center gap-3">
            @if ($showCart)
            <a href="/keranjang" class="relative grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 text-[#14532D] hover:bg-[#DCFCE7]" aria-label="Keranjang belanja">
                <i data-lucide="shopping-cart" class="h-5 w-5"></i>
                @php($cartCount = array_sum(session('cart', [])))
                @if($cartCount > 0)
                    <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#22C55E] px-1 text-[10px] font-extrabold text-white">{{ $cartCount }}</span>
                @endif
            </a>
            @endif
            @auth
                <a href="{{ route('account') }}" class="eco-btn eco-btn-outline hidden px-5 py-3 text-sm sm:inline-flex">
                    <i data-lucide="user" class="h-4 w-4"></i>
                    {{ \Illuminate\Support\Str::limit(auth()->user()->name, 12) }}
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button class="eco-btn eco-btn-primary px-5 py-3 text-sm">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="eco-btn eco-btn-primary hidden px-5 py-3 text-sm sm:inline-flex">
                    Masuk
                </a>
            @endauth
        </div>
    </div>
</header>
