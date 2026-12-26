<?php

namespace App\Http\Controllers;

use App\Models\Governorate;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create()
    {
        $lines = Cart::lines();

        if ($lines->isEmpty()) {
            return redirect()->route('cart.index');
        }

        return view('checkout', [
            'lines' => $lines,
            'subtotal' => $lines->sum('total'),
            'governorates' => Governorate::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => ['required', 'regex:/^01[0125][0-9]{8}$/'],
            'governorate_id' => 'required|exists:governorates,id,is_active,1',
            'address' => 'required|string|max:500',
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($data, $cart) {
            $variants = ProductVariant::with('productColor.product', 'productColor.color')
                ->whereIn('id', array_keys($cart))
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $items = [];
            $subtotal = 0;

            foreach ($cart as $id => $quantity) {
                $variant = $variants->firstWhere('id', $id);
                $product = $variant?->productColor->product;

                if (! $product || ! $product->is_active || $variant->stock_qty < $quantity) {
                    throw ValidationException::withMessages([
                        'cart' => 'فيه منتج في السلة مبقاش متاح بالكمية دي.',
                    ]);
                }

                $items[] = [
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'color_name' => $variant->productColor->color->name,
                    'size' => $variant->size,
                    'unit_price' => $product->final_price,
                    'quantity' => $quantity,
                ];
                $subtotal += $product->final_price * $quantity;
                $variant->decrement('stock_qty', $quantity);
            }

            // سعر الشحن من المحافظة اللي العميل اختارها
            $shippingFee = Governorate::findOrFail($data['governorate_id'])->shipping_fee;

            $order = Order::create($data + [
                'order_number' => 'ORD-' . Str::upper(Str::random(8)),
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $subtotal + $shippingFee,
                'status' => 'new',
            ]);
            $order->items()->createMany($items);

            return $order;
        });

        session()->forget('cart');
        session(['last_order' => $order->order_number]);

        return redirect()->route('checkout.success');
    }

    public function success()
    {
        abort_unless(session('last_order'), 404);

        return view('success', ['orderNumber' => session('last_order')]);
    }
}
