@extends('layouts.app')

@section('title', 'Checkout & Pembayaran - EcoSystem')

@section('content')
@include('partials.header')

<main class="eco-ice py-10">
    <div class="eco-container">
        <h1 class="text-3xl font-extrabold text-[#0B2F23]">Checkout & Pembayaran</h1>
        @if($errors->any())
        <div class="mt-5 rounded-2xl bg-red-50 p-4 text-sm font-bold text-red-700">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('checkout.store') }}" class="mt-7 grid gap-7 lg:grid-cols-[1fr_380px]">
            @csrf
            <section class="grid gap-6">
                <div class="eco-card p-6">
                    <h2 class="mb-5 text-xl font-extrabold text-[#0B2F23]">Informasi Pengiriman</h2>
                    <div class="grid gap-4 md:grid-cols-2">
                        <input name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" class="eco-input-h1" placeholder="Nama lengkap" required>
                        <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" class="eco-input-h1" placeholder="Nomor telepon" required>
                        <input name="email" value="{{ old('email', auth()->user()->email) }}" class="eco-input-h1 md:col-span-2" placeholder="Email" required>
                        <input name="city" value="{{ old('city') }}" class="eco-input-h1" placeholder="Kota" required>
                        <input name="postal_code" value="{{ old('postal_code') }}" class="eco-input-h1" placeholder="Kode pos">
                        <textarea name="address" class="eco-input-h1 min-h-28 md:col-span-2" placeholder="Alamat lengkap" required>{{ old('address') }}</textarea>
                    </div>
                </div>
                <div class="eco-card p-6">
                    <h2 class="mb-5 text-xl font-extrabold text-[#0B2F23]">Metode Pembayaran</h2>
                    <div class="grid gap-4 md:grid-cols-3">
                        @foreach ([['Bank Transfer','building-2'], ['E-Wallet','wallet'], ['QRIS','qr-code']] as $pay)
                        <label class="rounded-2xl border border-emerald-950/10 p-5 transition hover:border-[#10B981] hover:bg-[#DDFBF0]">
                            <input type="radio" name="payment_method" value="{{ $pay[0] }}" class="payment-method mb-4 accent-[#10B981]" {{ old('payment_method', 'Bank Transfer') === $pay[0] ? 'checked' : '' }}>
                            <i data-lucide="{{ $pay[1] }}" class="mb-3 h-7 w-7 text-[#10B981]"></i>
                            <span class="block font-extrabold">{{ $pay[0] }}</span>
                        </label>
                        @endforeach
                    </div>
                    <div class="mt-6 grid gap-5">
                        <div data-payment-panel="Bank Transfer" class="payment-panel rounded-2xl bg-[#F4F7FC] p-5">
                            <h3 class="mb-3 font-extrabold text-[#0B2F23]">Pilih Bank</h3>
                            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                                @foreach (['Mandiri','BCA','BNI','Bank Jago','BRI'] as $bank)
                                <label class="rounded-xl border border-emerald-950/10 bg-white p-3 text-sm font-bold text-slate-600 hover:border-[#10B981]">
                                    <input type="radio" name="payment_channel_bank" value="{{ $bank }}" class="mr-2 accent-[#10B981]" {{ old('payment_channel', 'Mandiri') === $bank ? 'checked' : '' }}>
                                    {{ $bank }}
                                </label>
                                @endforeach
                            </div>
                            <p class="mt-3 text-xs font-semibold text-slate-500">Nomor virtual account akan muncul di invoice setelah pembayaran dibuat.</p>
                        </div>
                        <div data-payment-panel="E-Wallet" class="payment-panel hidden rounded-2xl bg-[#F4F7FC] p-5">
                            <h3 class="mb-3 font-extrabold text-[#0B2F23]">Pilih Wallet</h3>
                            <div class="grid gap-3 sm:grid-cols-3">
                                @foreach (['OVO','DANA','GoPay'] as $wallet)
                                <label class="rounded-xl border border-emerald-950/10 bg-white p-3 text-sm font-bold text-slate-600 hover:border-[#10B981]">
                                    <input type="radio" name="payment_channel_wallet" value="{{ $wallet }}" class="mr-2 accent-[#10B981]" {{ old('payment_channel') === $wallet ? 'checked' : '' }}>
                                    {{ $wallet }}
                                </label>
                                @endforeach
                            </div>
                            <p class="mt-3 text-xs font-semibold text-slate-500">Nomor tujuan wallet akan muncul di invoice.</p>
                        </div>
                        <div data-payment-panel="QRIS" class="payment-panel hidden rounded-2xl bg-[#F4F7FC] p-5">
                            <h3 class="font-extrabold text-[#0B2F23]">QRIS EcoSystem</h3>
                            <div class="mt-4 flex flex-wrap items-center gap-5">
                                <img class="h-36 w-36 rounded-2xl bg-white p-2" src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=EcoSystem-QRIS-Checkout" alt="QRIS EcoSystem">
                                <p class="max-w-sm text-sm leading-7 text-slate-600">Scan QRIS ini dari mobile banking atau e-wallet favorit Anda. QR khusus invoice akan tampil lagi di halaman invoice.</p>
                            </div>
                        </div>
                        <input type="hidden" name="payment_channel" id="payment_channel" value="{{ old('payment_channel', 'Mandiri') }}">
                    </div>
                </div>
            </section>
            <aside class="grid h-fit gap-5">
                <div class="eco-card p-6">
                    <h2 class="text-xl font-extrabold text-[#0B2F23]">Ringkasan Pesanan</h2>
                    <div class="mt-5 grid gap-3 text-sm text-slate-600">
                        @foreach($items as $item)
                        <div class="flex justify-between gap-4"><span>{{ $item['product']->name }} x {{ $item['quantity'] }}</span><strong>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</strong></div>
                        @endforeach
                        <div class="flex justify-between"><span>Voucher</span><strong class="text-[#10B981]">- Rp {{ number_format($discount, 0, ',', '.') }}</strong></div>
                    </div>
                    <div class="my-5 border-t border-dashed"></div>
                    <div class="flex justify-between text-lg font-extrabold text-[#0B2F23]"><span>Total</span><span>Rp {{ number_format($total, 0, ',', '.') }}</span></div>
                    <button class="eco-btn eco-btn-primary mt-6 w-full">Bayar Sekarang</button>
                </div>
                <div class="rounded-[22px] bg-[#0B2F23] p-6 text-white">
                    <span class="eco-badge bg-white/12 text-[#26E6A3]">Dampak Ekosistem</span>
                    <h3 class="mt-4 text-2xl font-extrabold">{{ $carbonSaving }} kg CO2e</h3>
                    <p class="mt-2 text-sm leading-6 text-white/68">Estimasi emisi yang dihemat melalui pembelian produk hasil pengolahan limbah.</p>
                </div>
            </aside>
        </form>
    </div>
</main>

@include('partials.footer')
@push('scripts')
<script>
    const methodInputs = document.querySelectorAll('.payment-method');
    const panels = document.querySelectorAll('.payment-panel');
    const channelInput = document.getElementById('payment_channel');
    const channelGroups = {
        'Bank Transfer': 'payment_channel_bank',
        'E-Wallet': 'payment_channel_wallet',
        'QRIS': null
    };

    function selectedMethod() {
        return document.querySelector('.payment-method:checked')?.value || 'Bank Transfer';
    }

    function syncPaymentPanels() {
        const method = selectedMethod();
        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.paymentPanel !== method));

        if (method === 'QRIS') {
            channelInput.value = 'QRIS EcoSystem';
            return;
        }

        const group = channelGroups[method];
        let selected = document.querySelector(`input[name="${group}"]:checked`);
        if (!selected) {
            selected = document.querySelector(`input[name="${group}"]`);
            if (selected) selected.checked = true;
        }
        channelInput.value = selected ? selected.value : '';
    }

    methodInputs.forEach((input) => input.addEventListener('change', syncPaymentPanels));
    document.querySelectorAll('input[name="payment_channel_bank"], input[name="payment_channel_wallet"]').forEach((input) => {
        input.addEventListener('change', syncPaymentPanels);
    });
    syncPaymentPanels();
</script>
@endpush
@endsection