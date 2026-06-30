<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $cart = CartController::totals();

        if ($cart['items']->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang masih kosong.');
        }

        foreach ($cart['items'] as $item) {
            if ($item['quantity'] > $item['product']->stock) {
                return redirect()->route('cart.index')->with('error', "Stok {$item['product']->name} tidak mencukupi.");
            }
        }

        return view('checkout', $cart);
    }

    public function store(Request $request): RedirectResponse
    {
        $cart = CartController::totals();

        if ($cart['items']->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Keranjang masih kosong.');
        }

        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:160'],
            'city' => ['required', 'string', 'max:120'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'payment_method' => ['required', 'in:Bank Transfer,E-Wallet,QRIS'],
            'payment_channel' => ['nullable', 'string', 'max:40', 'required_unless:payment_method,QRIS'],
        ]);

        $data['payment_channel'] = $data['payment_method'] === 'QRIS' ? 'QRIS EcoSystem' : $data['payment_channel'];
        $data['payment_reference'] = $this->paymentReference($data['payment_method'], $data['payment_channel']);

        try {
            $order = DB::transaction(function () use ($cart, $data) {
                $order = Order::create($data + [
                    'user_id' => Auth::id(),
                    'invoice_number' => 'ECO-INV-' . now()->format('YmdHis'),
                    'status' => 'Menunggu Pembayaran',
                    'subtotal' => $cart['subtotal'],
                    'discount' => $cart['discount'],
                    'total' => $cart['total'],
                    'carbon_saving' => $cart['carbonSaving'],
                ]);

                foreach ($cart['items'] as $item) {
                    $product = $item['product'];
                    $product->refresh();

                    if ($item['quantity'] > $product->stock) {
                        throw new \RuntimeException("Stok {$product->name} tidak mencukupi.");
                    }

                    $order->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'variant' => $product->category,
                        'quantity' => $item['quantity'],
                        'price' => $product->price,
                        'subtotal' => $item['subtotal'],
                    ]);
                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });
        } catch (\RuntimeException $exception) {
            return redirect()->route('cart.index')->with('error', $exception->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('invoice.show', $order)->with('success', 'Invoice pembayaran berhasil dibuat.');
    }

    public function invoice(Order $order): View
    {
        abort_unless($order->user_id === Auth::id(), 403);

        return view('invoice', ['order' => $order->load('items'), 'autoPayment' => true]);
    }

    public function latestInvoice(): RedirectResponse
    {
        $order = Auth::user()->orders()->latest()->first();

        if (! $order) {
            return redirect()->route('account')->with('error', 'Belum ada invoice untuk akun ini.');
        }

        return redirect()->route('invoice.show', $order);
    }

    public function confirmPayment(Order $order): RedirectResponse
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status === 'Menunggu Pembayaran') {
            $order->update(['status' => 'Pembayaran Berhasil']);
        }

        return redirect()->route('account')->with('success', 'Pembayaran berhasil. Pesanan Anda sudah masuk ke admin untuk diproses.');
    }

    private function paymentReference(string $method, string $channel): string
    {
        if ($method === 'QRIS') {
            return 'ECO-QRIS-' . now()->format('YmdHis');
        }

        if ($method === 'E-Wallet') {
            return match ($channel) {
                'OVO' => '0812-9000-1122',
                'DANA' => '0812-9000-3344',
                'GoPay' => '0812-9000-5566',
                default => '0812-9000-0000',
            };
        }

        return match ($channel) {
            'Mandiri' => '88008 1234 5678 9001',
            'BCA' => '3901 1234 5678 9001',
            'BNI' => '8808 1234 5678 9001',
            'Bank Jago' => '7460 1234 5678 9001',
            'BRI' => 'BRIVA 12345 67890 01',
            default => 'VA 1234 5678 9001',
        };
    }
}
