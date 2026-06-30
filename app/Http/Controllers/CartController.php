<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('keranjang', $this->cartViewData());
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if ($product->stock < 1) {
            return back()->with('error', "{$product->name} sedang habis.");
        }

        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $cart[$product->id] = min($product->stock, ($cart[$product->id] ?? 0) + $quantity);

        session(['cart' => $cart]);

        return back()->with('success', "{$product->name} masuk ke keranjang.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $quantity = max(0, (int) $request->input('quantity', 1));
        $cart = session('cart', []);

        if ($quantity === 0) {
            unset($cart[$product->id]);
        } else {
            $quantity = min($quantity, $product->stock);

            if ($quantity < 1) {
                unset($cart[$product->id]);
            } else {
                $cart[$product->id] = $quantity;
            }
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public static function totals(): array
    {
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();
        $items = $products->map(function (Product $product) use ($cart) {
            $quantity = (int) $cart[$product->id];

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $product->price * $quantity,
            ];
        })->filter(fn (array $item) => $item['quantity'] > 0)->values();

        $subtotal = $items->sum('subtotal');
        $discount = $subtotal >= 100000 ? 20000 : 0;
        $total = max(0, $subtotal - $discount);
        $carbonSaving = round($items->sum('quantity') * 6.2, 2);

        return compact('items', 'subtotal', 'discount', 'total', 'carbonSaving');
    }

    private function cartViewData(): array
    {
        return self::totals();
    }
}
