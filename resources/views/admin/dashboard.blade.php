@extends('layouts.admin')
@section('title', 'الرئيسية')

@section('content')
<div class="stats">
    <div class="stat">الزيارات<b>{{ number_format($visits) }}</b></div>
    <div class="stat">أوردرات جديدة<b>{{ $newOrders }}</b><a href="{{ route('admin.orders.index') }}">عرض الأوردرات</a></div>
    <div class="stat">المبيعات المسلّمة (شامل الشحن)<b>{{ number_format($sales, 2) }}</b>جنيه</div>
</div>
@endsection
