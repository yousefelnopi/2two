<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $lines = Cart::lines();
        $subtotal = $lines->sum('total');

        return view('cart', compact('lines', 'subtotal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::findOrFail($data['variant_id']);
        $cart = session('cart', []);
        $quantity = ($cart[$variant->id] ?? 0) + $data['quantity'];

        if ($quantity > $variant->stock_qty) {
            return back()->withErrors(['quantity' => 'الكمية مش متاحة في المخزون.']);
        }

        $cart[$variant->id] = $quantity;
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function update(Request $request, ProductVariant $variant)
    {
        $data = $request->validate([
            'quantity' => "required|integer|min:1|max:{$variant->stock_qty}",
        ]);

        $cart = session('cart', []);

        if (isset($cart[$variant->id])) {
            $cart[$variant->id] = (int) $data['quantity'];
            session(['cart' => $cart]);
        }

        return back();
    }

    public function destroy(ProductVariant $variant)
    {
        session()->forget("cart.{$variant->id}");

        return back();
    }
}
