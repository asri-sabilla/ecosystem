<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search');
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category') && $request->category !== 'Semua Produk', fn ($query) => $query->where('category', $request->category))
            ->when($request->filled('min'), fn ($query) => $query->where('price', '>=', (int) $request->min))
            ->when($request->filled('max'), fn ($query) => $query->where('price', '<=', (int) $request->max))
            ->latest()
            ->get();

        $categories = Product::query()->select('category')->distinct()->orderBy('category')->pluck('category');
        $favorites = session('favorites', []);

        return view('shop', compact('products', 'categories', 'favorites'));
    }

    public function toggleFavorite(Product $product): RedirectResponse
    {
        $favorites = session('favorites', []);

        if (in_array($product->id, $favorites, true)) {
            $favorites = array_values(array_diff($favorites, [$product->id]));
        } else {
            $favorites[] = $product->id;
        }

        session(['favorites' => $favorites]);

        return back()->with('success', 'Favorit diperbarui.');
    }
}
