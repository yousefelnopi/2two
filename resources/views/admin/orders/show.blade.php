@extends('layouts.admin')
@section('title', 'تفاصيل الأوردر')

@section('content')
<div class="panel">
    <h2 dir="ltr">{{ $order->order_number }}</h2>
    @include('admin.partials.status', ['status' => $order->status])
    <p>{{ $order->customer_name }}<br><span dir="ltr">{{ $order->phone }}</span><br>{{ $order->email }}<br>{{ $order->governorate->name }}: {{ $order->address }}</p>
</div>
<div class="panel scroll">
    <table>
        <tr><th>المنتج</th><th>اللون</th><th>المقاس</th><th>الكمية</th><th>سعر القطعة</th></tr>
        @foreach ($order->items as $item)
            <tr><td>{{ $item->product_name }}</td><td>{{ $item->color_name }}</td><td>{{ $item->size }}</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->unit_price, 2) }}</td></tr>
        @endforeach
    </table>
    <p>المنتجات: {{ number_format($order->subtotal, 2) }}<br>الشحن: {{ number_format($order->shipping_fee, 2) }}<br><strong>الإجمالي: {{ number_format($order->total, 2) }} جنيه</strong></p>
</div>

@php
    $next = ['new' => ['cancelled'], 'confirmed' => ['shipped', 'cancelled'], 'shipped' => ['delivered', 'cancelled']];
    $actions = ['shipped' => 'تم الشحن', 'delivered' => 'تم التسليم', 'cancelled' => 'إلغاء الأوردر'];
@endphp
<div class="inline">
    @if (in_array($order->status, ['new', 'confirmed']))
        <form method="POST" action="{{ route('admin.orders.confirm', $order) }}">
            @csrf
            <button class="btn ok">{{ $order->status === 'new' ? 'تأكيد وإرسال الفاتورة' : 'إعادة إرسال الفاتورة' }}</button>
        </form>
    @endif
    @foreach ($next[$order->status] ?? [] as $status)
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" data-confirm="متأكد؟">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="{{ $status }}">
            <button class="btn {{ $status === 'cancelled' ? 'danger' : '' }}">{{ $actions[$status] }}</button>
        </form>
    @endforeach
</div>
@endsection
