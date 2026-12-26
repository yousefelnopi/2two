<?php

namespace App\Support;

use App\Models\ProductVariant;

class Cart
{
    // سطور السلة بالأسعار الحالية من الداتابيز
    public static function lines()
    {
        $cart = session('cart', []); // [variant_id => quantity]

        $variants = ProductVariant::with('productColor.product', 'productColor.color')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->filter(fn ($v) => $v->productColor->product?->is_active);

        // المنتجات اللي اتمسحت أو اتخفت تتشال من السلة
        session(['cart' => array_intersect_key($cart, $variants->keyBy('id')->all())]);

        return $variants
            ->map(fn ($v) => (object) [
                'variant' => $v,
                'quantity' => $cart[$v->id],
                'total' => $v->productColor->product->final_price * $cart[$v->id],
            ])
            ->values();
    }
}
