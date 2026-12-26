<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderInvoice;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('governorate')->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'governorate');

        return view('admin.orders.show', compact('order'));
    }

    // كتابة سعر الشحن وإرسال الفاتورة (وإعادة الإرسال)
 // تأكيد الأوردر وإرسال الفاتورة (وإعادة الإرسال)
public function confirm(Order $order)
{
    abort_unless(in_array($order->status, ['new', 'confirmed']), 422);

    $order->update(['status' => 'confirmed', 'invoice_sent_at' => null]);

    try {
        Mail::to($order->email)->send(new OrderInvoice($order->load('items', 'governorate')));
    } catch (\Throwable $e) {
        report($e);

        return back()->withErrors(['email' => 'الأوردر اتأكد، بس الإيميل ما اتبعتش.']);
    }

    $order->update(['invoice_sent_at' => now()]);

    return back()->with('success', 'الفاتورة اتبعتت.');
}

    public function updateStatus(Request $request, Order $order)
    {
        $status = $request->validate(['status' => 'required|in:shipped,delivered,cancelled'])['status'];

        DB::transaction(function () use ($order, $status) {
            $order = Order::with('items.variant')->lockForUpdate()->findOrFail($order->id);

            $allowed = [
                'new' => ['cancelled'],
                'confirmed' => ['shipped', 'cancelled'],
                'shipped' => ['delivered', 'cancelled'],
            ];
            abort_unless(in_array($status, $allowed[$order->status] ?? []), 422);

            if ($status === 'cancelled') {
                foreach ($order->items as $item) {
                    $item->variant?->increment('stock_qty', $item->quantity);
                }
            }

            $order->update(['status' => $status]);
        });

        return back();
    }
}
