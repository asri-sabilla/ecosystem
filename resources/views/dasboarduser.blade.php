@extends('layouts.app')

@section('title', 'Akun Pengguna - EcoSystem')

@section('content')
@include('partials.header')

@php
$user = auth()->user();
$initials = strtoupper(substr($user->name, 0, 2));
$activeOrders = $orders->whereIn('status', ['Menunggu Pembayaran', 'Pembayaran Berhasil', 'Processing', 'Shipped']);
@endphp

<main class="eco-ice min-h-screen py-10">
    <div class="eco-container grid gap-7 lg:grid-cols-[280px_1fr]">
        <aside class="eco-card h-fit p-5">
            <div class="mb-6 flex items-center gap-3">
                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[#DDFBF0] font-extrabold text-[#0B2F23]">{{ $initials }}</div>
                <div>
                    <h2 class="font-extrabold text-[#0B2F23]">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500">{{ $user->email }}</p>
                </div>
            </div>
            <nav class="grid gap-2 text-sm font-bold">
                @foreach ([['profile','Akun Saya','user'], ['orders','Pesanan Saya','package'], ['notifications','Notifikasi','bell'], ['vouchers','Voucher Saya','ticket-percent'], ['addresses','Alamat','map-pin']] as $item)
                <button type="button" data-dashboard-tab="{{ $item[0] }}" class="dashboard-tab flex items-center justify-between rounded-2xl px-4 py-3 text-left text-slate-600 hover:bg-[#DDFBF0] hover:text-[#0B2F23]">
                    <span class="flex items-center gap-3"><i data-lucide="{{ $item[2] }}" class="h-5 w-5"></i> {{ $item[1] }}</span>
                    @if($item[0] === 'notifications')<span class="rounded-full bg-[#26E6A3] px-2 py-0.5 text-xs text-[#0B2F23]">{{ $activeOrders->count() }}</span>@endif
                </button>
                @endforeach
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-left text-slate-600 hover:bg-red-50 hover:text-red-600"><i data-lucide="log-out" class="h-5 w-5"></i> Keluar</button>
                </form>
            </nav>
        </aside>

        <section class="grid gap-6">
            @if(session('success'))
            <div class="rounded-2xl bg-[#DDFBF0] p-4 text-sm font-bold text-[#0B2F23]">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ session('error') }}</div>
            @endif

            <div class="grid gap-5 md:grid-cols-3">
                <div class="eco-card p-6"><i data-lucide="shopping-bag" class="mb-4 h-8 w-8 text-[#10B981]"></i><span class="text-sm font-bold text-slate-500">Total Pesanan</span><strong class="mt-2 block text-2xl text-[#0B2F23]">{{ $orders->count() }}</strong></div>
                <div class="eco-card p-6"><i data-lucide="wallet" class="mb-4 h-8 w-8 text-[#10B981]"></i><span class="text-sm font-bold text-slate-500">Total Belanja</span><strong class="mt-2 block text-2xl text-[#0B2F23]">Rp {{ number_format($orders->sum('total'), 0, ',', '.') }}</strong></div>
                <div class="eco-card p-6"><i data-lucide="leaf" class="mb-4 h-8 w-8 text-[#10B981]"></i><span class="text-sm font-bold text-slate-500">Eco-Impact</span><strong class="mt-2 block text-2xl text-[#0B2F23]">{{ number_format($orders->sum('carbon_saving'), 1, ',', '.') }} kg CO2e</strong></div>
            </div>

            <div data-dashboard-panel="profile" class="dashboard-panel eco-card p-6">
                <h1 class="text-2xl font-extrabold text-[#0B2F23]">Akun Saya</h1>
                <p class="mt-1 text-sm text-slate-500">Informasi dasar akun pelanggan EcoSystem.</p>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <label class="grid gap-2 text-sm font-bold text-slate-600">Nama Lengkap<input class="eco-input-h1" value="{{ $user->name }}" readonly></label>
                    <label class="grid gap-2 text-sm font-bold text-slate-600">Email<input class="eco-input-h1" value="{{ $user->email }}" readonly></label>
                    <label class="grid gap-2 text-sm font-bold text-slate-600">Nomor Telepon<input class="eco-input-h1" value="{{ $user->phone ?? 'Belum diisi' }}" readonly></label>
                    <label class="grid gap-2 text-sm font-bold text-slate-600">Status Akun<input class="eco-input-h1" value="Aktif" readonly></label>
                </div>
            </div>

            <div data-dashboard-panel="orders" class="dashboard-panel hidden eco-card p-6">
                <h1 class="text-2xl font-extrabold text-[#0B2F23]">Riwayat Belanja Saya</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau status pesanan, invoice, dan item yang pernah dibeli.</p>

                <div class="mt-6 grid gap-5">
                    @forelse($orders as $order)
                    <article class="rounded-[22px] border border-emerald-950/10 bg-white p-5">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <span class="eco-badge">{{ $order->status }}</span>
                                <h2 class="mt-3 font-extrabold text-[#0B2F23]">PT Adil Makmur Sentosa Official Store</h2>
                                <p class="mt-1 text-sm text-slate-500">#{{ $order->invoice_number }} - {{ $order->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <strong class="text-xl text-[#10B981]">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                        </div>
                        <div class="mt-5 grid gap-3 rounded-2xl bg-[#F4F7FC] p-4">
                            @foreach($order->items as $item)
                            <div class="flex flex-wrap justify-between gap-3 text-sm">
                                <span class="font-bold text-[#0B2F23]">{{ $item->product_name }} <span class="font-semibold text-slate-500">x {{ $item->quantity }}</span></span>
                                <span class="font-bold text-slate-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>
                        <div class="mt-5 grid gap-3 sm:grid-cols-4">
                            <a href="{{ route('invoice.show', $order) }}" class="eco-btn eco-btn-outline py-3 text-sm">Lihat Detail</a>
                            <button class="eco-btn eco-btn-primary py-3 text-sm dashboard-jump" data-target-tab="notifications" type="button">Lacak</button>
                            <a href="/#kontak" class="eco-btn eco-btn-outline py-3 text-sm">Hubungi Penjual</a>
                            <a href="{{ route('shop.index') }}" class="eco-btn bg-[#26E6A3] py-3 text-sm text-[#0B2F23]">Beli Lagi</a>
                        </div>
                    </article>
                    @empty
                    <div class="rounded-[22px] bg-[#F4F7FC] p-10 text-center">
                        <i data-lucide="package-open" class="mx-auto mb-4 h-12 w-12 text-[#10B981]"></i>
                        <h2 class="text-xl font-extrabold text-[#0B2F23]">Belum ada riwayat belanja</h2>
                        <p class="mt-2 text-slate-500">Setelah checkout berhasil, pesanan akan muncul di sini seperti akun marketplace.</p>
                        <a href="{{ route('shop.index') }}" class="eco-btn eco-btn-primary mt-6">Belanja Sekarang</a>
                    </div>
                    @endforelse
                </div>
            </div>

            <div data-dashboard-panel="notifications" class="dashboard-panel hidden eco-card p-6">
                <h1 class="text-2xl font-extrabold text-[#0B2F23]">Notifikasi</h1>
                <div class="mt-6 grid gap-4">
                    @forelse($activeOrders as $order)
                    <div class="rounded-2xl border border-emerald-950/10 bg-[#F4F7FC] p-5">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <strong class="text-[#0B2F23]">Pesanan #{{ $order->invoice_number }}</strong>
                            <span class="eco-badge">{{ $order->status }}</span>
                        </div>
                        <p class="mt-2 text-sm leading-6 text-slate-600">@if($order->status === 'Pembayaran Berhasil') Pembayaran berhasil dan pesanan sedang menunggu diproses admin. @elseif($order->status === 'Menunggu Pembayaran') Pembayaran via {{ $order->payment_method }} - {{ $order->payment_channel }} menunggu konfirmasi. @else Status pesanan saat ini: {{ $order->status }}. @endif</p>
                    </div>
                    @empty
                    <p class="rounded-2xl bg-[#F4F7FC] p-5 text-sm font-semibold text-slate-500">Belum ada notifikasi aktif.</p>
                    @endforelse
                </div>
            </div>

            <div data-dashboard-panel="vouchers" class="dashboard-panel hidden eco-card p-6">
                <h1 class="text-2xl font-extrabold text-[#0B2F23]">Voucher Saya</h1>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    @foreach ([['ECOGREEN20','Diskon Rp 20.000 untuk produk pupuk organik'], ['BULKORDER','Prioritas konsultasi untuk pembelian industri']] as $voucher)
                    <div class="rounded-2xl border border-dashed border-[#10B981] bg-[#DDFBF0] p-5">
                        <strong class="text-xl text-[#0B2F23]">{{ $voucher[0] }}</strong>
                        <p class="mt-2 text-sm font-semibold text-slate-600">{{ $voucher[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div data-dashboard-panel="addresses" class="dashboard-panel hidden eco-card p-6">
                <h1 class="text-2xl font-extrabold text-[#0B2F23]">Alamat</h1>
                <p class="mt-1 text-sm text-slate-500">Alamat terbaru diambil dari pesanan terakhir Anda.</p>
                @php $latestOrder = $orders->first(); @endphp
                <div class="mt-6 rounded-2xl bg-[#F4F7FC] p-5">
                    @if($latestOrder)
                    <strong class="text-[#0B2F23]">{{ $latestOrder->recipient_name }}</strong>
                    <p class="mt-2 text-sm leading-7 text-slate-600">{{ $latestOrder->address }}, {{ $latestOrder->city }} {{ $latestOrder->postal_code }}</p>
                    <p class="mt-2 text-sm font-semibold text-slate-500">{{ $latestOrder->phone }}</p>
                    @else
                    <p class="text-sm font-semibold text-slate-500">Belum ada alamat tersimpan. Alamat akan muncul setelah checkout pertama.</p>
                    @endif
                </div>
            </div>
        </section>
    </div>
</main>

@include('partials.footer')
@push('scripts')
<script>
    const tabs = document.querySelectorAll('[data-dashboard-tab]');
    const panels = document.querySelectorAll('[data-dashboard-panel]');

    function openDashboardTab(tabName) {
        tabs.forEach((tab) => {
            const active = tab.dataset.dashboardTab === tabName;
            tab.classList.toggle('bg-[#DDFBF0]', active);
            tab.classList.toggle('text-[#0B2F23]', active);
        });
        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.dashboardPanel !== tabName));
    }

    tabs.forEach((tab) => tab.addEventListener('click', () => openDashboardTab(tab.dataset.dashboardTab)));
    document.querySelectorAll('.dashboard-jump').forEach((button) => {
        button.addEventListener('click', () => openDashboardTab(button.dataset.targetTab));
    });
    openDashboardTab('profile');
</script>
@endpush
@endsection