@extends('layouts.app')

@section('title', 'Invoice Pembayaran - EcoSystem')

@section('content')
<main class="min-h-screen bg-[#F4F7FC] px-4 py-10">
    <section class="mx-auto max-w-4xl rounded-[30px] bg-white p-6 text-center shadow-xl md:p-10">
        <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-[#DDFBF0] text-[#10B981]">
            <i data-lucide="receipt-text" class="h-11 w-11"></i>
        </div>
        <h1 class="mt-6 text-3xl font-extrabold text-[#0B2F23]">Invoice Pembayaran Berhasil Dibuat</h1>
        <p class="mt-2 text-slate-600">Silakan selesaikan pembayaran untuk pesanan {{ $order->invoice_number }} sesuai instruksi di bawah.</p>
        @if($order->status === 'Menunggu Pembayaran' && ($autoPayment ?? true))
        <div id="payment-timer-card" class="mx-auto mt-6 max-w-md rounded-[24px] border border-emerald-200 bg-[#DDFBF0] p-5">
            <p class="text-xs font-extrabold uppercase tracking-widest text-[#0B2F23]" id="payment-timer-label">Simulasi Pembayaran Otomatis</p>
            <div class="mt-3 flex items-center justify-center gap-3 text-[#0B2F23]">
                <i data-lucide="timer" class="h-7 w-7" id="payment-timer-icon"></i>
                <strong class="text-4xl" id="payment-countdown">20</strong>
                <span class="text-sm font-bold" id="payment-countdown-unit">detik</span>
            </div>
            <p class="mt-3 text-sm font-semibold text-slate-600" id="payment-timer-note">Setelah waktu habis, pembayaran otomatis ditandai berhasil dan kamu akan diarahkan ke halaman akun.</p>
        </div>
        <form id="payment-confirm-form" method="POST" action="{{ route('invoice.confirm-payment', $order) }}" class="hidden">
            @csrf
        </form>
        @endif

        <div class="mt-10 grid gap-4 md:grid-cols-4">
            @foreach ([['Invoice Dibuat','check-circle',true], ['Menunggu Pembayaran','wallet',true], ['Diproses','package-check',false], ['Selesai','badge-check',false]] as $step)
            <div class="rounded-2xl border p-4 {{ $step[2] ? 'border-[#10B981] bg-[#DDFBF0]' : 'border-slate-200 bg-slate-50' }}">
                <i data-lucide="{{ $step[1] }}" class="mx-auto mb-2 h-6 w-6 {{ $step[2] ? 'text-[#10B981]' : 'text-slate-400' }}"></i>
                <span class="text-xs font-extrabold {{ $step[2] ? 'text-[#0B2F23]' : 'text-slate-400' }}">{{ $step[0] }}</span>
            </div>
            @endforeach
        </div>

        <div class="mx-auto mt-8 max-w-2xl rounded-[24px] bg-[#F4F7FC] p-6 text-left">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-extrabold text-[#0B2F23]">Invoice #{{ $order->invoice_number }}</h2>
                <span class="eco-badge">{{ $order->status }}</span>
            </div>
            <div class="mt-6 grid gap-1">
                <span class="text-xs font-extrabold uppercase tracking-wide text-slate-400">Pembeli</span>
                <strong>{{ $order->recipient_name }}</strong>
            </div>
            <div class="mt-6">
                <span class="text-xs font-extrabold uppercase tracking-wide text-slate-400">Produk yang dibeli</span>
                <div class="mt-3 grid gap-3 text-sm">
                    @foreach($order->items as $item)
                    <div class="flex justify-between gap-4"><span>{{ $item->product_name }} x {{ $item->quantity }}</span><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>
                    @endforeach
                </div>
            </div>
            <div class="my-6 border-t border-dashed border-slate-300"></div>
            <div class="flex justify-between text-xl font-extrabold text-[#0B2F23]">
                <span>Total Pembayaran</span>
                <span class="text-[#10B981]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mx-auto mt-6 max-w-2xl rounded-[24px] border border-emerald-950/10 bg-white p-6 text-left shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wide text-slate-400">Instruksi Pembayaran</span>
                    <h3 class="mt-2 text-xl font-extrabold text-[#0B2F23]">Bayar via {{ $order->payment_method }} - {{ $order->payment_channel }}</h3>
                </div>
                <span class="eco-badge">{{ $order->status }}</span>
            </div>

            @if($order->payment_method === 'QRIS')
            <div class="mt-5 flex flex-wrap items-center gap-5">
                <img class="h-44 w-44 rounded-2xl bg-[#F4F7FC] p-3" src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data={{ urlencode($order->payment_reference . '|Rp' . $order->total) }}" alt="QRIS invoice {{ $order->invoice_number }}">
                <div>
                    <p class="font-bold text-[#0B2F23]">Scan QRIS ini untuk membayar invoice.</p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Kode QR: <strong>{{ $order->payment_reference }}</strong></p>
                    <p class="mt-2 text-sm leading-7 text-slate-600">Nominal pembayaran: <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></p>
                </div>
            </div>
            @elseif($order->payment_method === 'Bank Transfer')
            <div class="mt-5 rounded-2xl bg-[#F4F7FC] p-5">
                <p class="text-sm font-semibold text-slate-500">Transfer ke Virtual Account {{ $order->payment_channel }}</p>
                <p class="mt-2 text-2xl font-extrabold tracking-wide text-[#0B2F23]">{{ $order->payment_reference }}</p>
                <p class="mt-3 text-sm text-slate-600">Transfer tepat sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> agar pesanan dapat diverifikasi.</p>
            </div>
            @else
            <div class="mt-5 rounded-2xl bg-[#F4F7FC] p-5">
                <p class="text-sm font-semibold text-slate-500">Tujuan pembayaran {{ $order->payment_channel }}</p>
                <p class="mt-2 text-2xl font-extrabold tracking-wide text-[#0B2F23]">{{ $order->payment_reference }}</p>
                <p class="mt-3 text-sm text-slate-600">Kirim pembayaran melalui aplikasi {{ $order->payment_channel }} sebesar <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>.</p>
            </div>
            @endif
        </div>

        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="{{ route('home') }}" class="eco-btn eco-btn-primary"><i data-lucide="home" class="h-5 w-5"></i> Kembali ke Beranda</a>
            <button onclick="window.print()" class="eco-btn eco-btn-outline"><i data-lucide="download" class="h-5 w-5"></i> Unduh Invoice (PDF)</button>
        </div>
        <p class="mt-6 text-sm text-slate-500">Detail invoice juga disimpan di akun Anda. Butuh bantuan? <a href="/#kontak" class="eco-link">Hubungi Kami</a></p>
    </section>
    <p class="mt-6 text-center text-xs text-slate-400">Copyright 2026 EcoSystem Industrial Waste Management.</p>
</main>

@if($order->status === 'Menunggu Pembayaran' && ($autoPayment ?? true))
<script>
(function () {
    function startPaymentCountdown() {
        var remaining = 20;
        var counter = document.getElementById('payment-countdown');
        var unit = document.getElementById('payment-countdown-unit');
        var label = document.getElementById('payment-timer-label');
        var note = document.getElementById('payment-timer-note');
        var form = document.getElementById('payment-confirm-form');

        if (!counter || !form) return;

        counter.textContent = remaining;
        var timer = window.setInterval(function () {
            remaining -= 1;
            counter.textContent = remaining;

            if (remaining <= 0) {
                window.clearInterval(timer);
                counter.textContent = '?';
                if (unit) unit.textContent = '';
                if (label) label.textContent = 'Pembayaran Selesai';
                if (note) note.textContent = 'Pembayaran berhasil. Kamu akan otomatis diarahkan ke halaman akun customer.';
                window.setTimeout(function () {
                    form.submit();
                }, 1200);
            }
        }, 1000);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startPaymentCountdown);
    } else {
        startPaymentCountdown();
    }
})();
</script>
@endif

@endsection