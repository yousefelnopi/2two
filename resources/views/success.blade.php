@extends('layouts.app')
@section('title', 'تم الطلب')

@section('content')
<div class="wrap narrow section">
    <div class="empty">
        <h1>طلبك وصلنا</h1>
        <p>رقم الأوردر: <strong dir="ltr">{{ $orderNumber }}</strong></p>
        <p>هنأكد الطلب ونبعتلك الفاتورة على الإيميل.</p>
        <a class="btn" href="{{ route('shop') }}">كمل تسوق</a>
    </div>
</div>
@endsection
