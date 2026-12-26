@extends('layouts.app')
@section('title', 'إتمام الطلب')

@section('content')
<div class="wrap">
    <div class="title-bar"><h1>إتمام الطلب</h1></div>
    <form class="split" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div>
            <h2>بيانات التوصيل</h2>
            <label class="field"><span>الاسم بالكامل</span><input name="customer_name" value="{{ old('customer_name') }}" autocomplete="name" required></label>
            <div class="two">
                <label class="field"><span>الإيميل</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></label>
                <label class="field"><span>رقم الموبايل</span><input type="tel" name="phone" value="{{ old('phone') }}" placeholder="01xxxxxxxxx" pattern="01[0125][0-9]{8}" dir="ltr" required></label>
            </div>
            <label class="field"><span>المحافظة</span>
                <select name="governorate_id" id="governorate" required>
                    <option value="">اختار المحافظة</option>
                    @foreach ($governorates as $g)
                        <option value="{{ $g->id }}" data-fee="{{ $g->shipping_fee }}" @selected(old('governorate_id') == $g->id)>{{ $g->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field"><span>العنوان بالتفصيل</span><textarea name="address" rows="3" placeholder="الشارع، رقم العمارة، الدور، علامة مميزة" required>{{ old('address') }}</textarea></label>
        </div>
        <aside class="receipt" id="receipt" data-subtotal="{{ (float) $subtotal }}">
            <h3>طلبك</h3>
            @foreach ($lines as $line)
                <div class="sum">
                    <span>{{ $line->variant->productColor->product->name }} ({{ $line->variant->productColor->color->name }} / {{ $line->variant->size }}) × {{ $line->quantity }}</span>
                    <span>{{ number_format($line->total, 2) }}</span>
                </div>
            @endforeach
            <div class="sum"><span>المنتجات</span><span>{{ number_format($subtotal, 2) }} جنيه</span></div>
            <div class="sum"><span>الشحن</span><span id="fee"></span></div>
            <div class="sum total"><span>الإجمالي</span><span id="total"></span></div>
            <p>الدفع نقدًا عند الاستلام.</p>
            <button class="btn block">تأكيد الطلب</button>
        </aside>
    </form>
</div>
@endsection
