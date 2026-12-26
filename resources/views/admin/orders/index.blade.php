@extends('layouts.admin')
@section('title', 'الأوردرات')

@section('content')
<div class="panel scroll">
    <table>
        <tr><th>رقم الأوردر</th><th>العميل</th><th>المحافظة</th><th>الإجمالي</th><th>الحالة</th><th>التاريخ</th><th></th></tr>
        @forelse ($orders as $order)
            <tr>
<td dir="ltr">{{ $order->order_number }}</td>
<td>{{ $order->customer_name }}</td>
<td>{{ $order->governorate->name }}</td>
<td>{{ number_format($order->total, 2) }}</td>
<td>@include('admin.partials.status', ['status' => $order->status])</td>
<td>{{ $order->created_at->format('Y-m-d') }}</td>
<td><a class="btn ghost sm" href="{{ route('admin.orders.show', $order) }}">تفاصيل</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لسه مفيش بيانات.</td></tr>
        @endforelse
    </table>
</div>
{{ $orders->links('partials.pagination') }}
@endsection
