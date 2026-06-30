@php
$showCart = request()->is('shop') && !request()->is('products');
$showGuestLogin = request()->is('shop');
$navItems = [
['/shop', 'Marketplace', 'marketplace'],
['/products', 'Produk', 'produk'],
['/#layanan', 'Layanan', 'layanan'],
['/#kontak', 'Kontak', 'kontak'],
];
$activeNav = request()->is('shop*') ? 'marketplace' : (request()->is('products*') || request()->is('pupuk-*') || request()->is('kerajinan') ? 'produk' : '');
@endphp

<header class="sticky top-0 z-50 border-b border-[#123F2C]/10 bg-[#F8FAF2]/88 backdrop-blur-xl">
    <div class="eco-container flex h-[84px] items-center justify-between gap-4">
        <a href="/" class="group flex items-center gap-3" aria-label="EcoSystem Home">
            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-[#123F2C] text-[#C6FF00] shadow-lg shadow-emerald-950/12 transition duration-300 group-hover:scale-105">
                <i data-lucide="leaf" class="h-6 w-6"></i>
            </span>
            <span>
                <span class="block text-xl font-black tracking-tight text-[#123F2C]">EcoSystem</span>
                <span class="block text-[10px] font-extrabold uppercase tracking-[.22em] text-[#657366]">PT Adil Makmur Sentosa</span>
            </span>
        </a>

        <nav class="hidden items-center gap-2 rounded-full border border-[#123F2C]/10 bg-white/72 p-1 text-sm shadow-sm md:flex">
            @foreach ($navItems as $item)
            <a href="{{ $item[0] }}" data-nav-key="{{ $item[2] }}" class="site-nav-link {{ $activeNav === $item[2] ? 'is-active' : '' }}">{{ $item[1] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-3">
            @if (!request()->is('products') && $showCart)
            <a href="/keranjang" class="relative grid h-11 w-11 place-items-center rounded-2xl border border-[#123F2C]/12 bg-white text-[#123F2C] transition hover:bg-[#E7F3D0]" aria-label="Keranjang belanja">
                <i data-lucide="shopping-cart" class="h-5 w-5"></i>
                @php($cartCount = array_sum(session('cart', [])))
                @if($cartCount > 0)
                <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-[#C6FF00] px-1 text-[10px] font-black text-[#092016]">{{ $cartCount }}</span>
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
            @if ($showGuestLogin)
            <a href="{{ route('login') }}" class="eco-btn eco-btn-primary hidden px-5 py-3 text-sm sm:inline-flex">Masuk</a>
            @else
            <a href="{{ route('login') }}" class="eco-btn eco-btn-primary hidden px-5 py-3 text-sm sm:inline-flex">
                    Masuk
                </a>
                @endif
            @endauth

            <button type="button" data-mobile-menu-toggle class="grid h-11 w-11 place-items-center rounded-2xl border border-[#123F2C]/12 bg-white text-[#123F2C] md:hidden" aria-label="Buka menu">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>
        </div>
    </div>

    <div data-mobile-menu class="hidden border-t border-[#123F2C]/10 bg-[#F8FAF2] md:hidden">
        <nav class="eco-container grid gap-2 py-4 text-sm">
            @foreach ($navItems as $item)
            <a href="{{ $item[0] }}" data-nav-key="{{ $item[2] }}" class="site-nav-link mobile {{ $activeNav === $item[2] ? 'is-active' : '' }}">{{ $item[1] }}</a>
            @endforeach
        </nav>
    </div>
</header>
