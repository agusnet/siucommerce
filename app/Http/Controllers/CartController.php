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
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0.0;

        foreach ($cart as $productId => $qty) {
            if (! isset($products[$productId])) {
                continue;
            }
            $product = $products[$productId];
            $quantity = min((int) $qty, max(1, $product->stock));
            $lineSubtotal = (float) $product->price * $quantity;
            $subtotal += $lineSubtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $lineSubtotal,
            ];
        }

        return view('store.cart', compact('items', 'subtotal'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'Este producto no está disponible.');
        }

        $qty = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);
        $newQty = min(($cart[$product->id] ?? 0) + $qty, $product->stock);
        $cart[$product->id] = $newQty;

        session(['cart' => $cart]);

        return back()->with('success', "Se agregó \"{$product->name}\" al carrito.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $qty = (int) $request->input('quantity', 1);
        $cart = session('cart', []);

        if ($qty <= 0) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = min($qty, max(1, $product->stock));
        }

        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Carrito vaciado.');
    }
}
