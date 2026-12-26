@extends('layouts.app')
@section('title', 'السلة')

@section('content')
<div class="wrap">
    <div class="title-bar"><h1>السلة</h1></div>
    @if ($lines->isEmpty())
        <div class="section"><div class="empty"><p>سلتك فاضية.</p><a class="btn" href="{{ route('shop') }}">ابدأ التسوق</a></div></div>
    @else
        <div class="split">
            <div>
                @foreach ($lines as $line)
                    <div class="line">
                        <img src="{{ asset('storage/' . $line->variant->productColor->image) }}" alt="">
                        <div>
                            <h3>{{ $line->variant->productColor->product->name }}</h3>
                            <small>{{ $line->variant->productColor->color->name }} / مقاس {{ $line->variant->size }}</small>
                            <form method="POST" action="{{ route('cart.update', $line->variant) }}">
                                @csrf @method('PATCH')
                                <div class="qty" data-submit>
                                    <button type="button" data-step="-1" aria-label="قلل">−</button>
                                    <input type="number" name="quantity" value="{{ $line->quantity }}" min="1" max="{{ $line->variant->stock_qty }}" aria-label="الكمية">
                                    <button type="button" data-step="1" aria-label="زود">+</button>
                                </div>
                            </form>
                            <form method="POST" action="{{ route('cart.destroy', $line->variant) }}">
                                @csrf @method('DELETE')
                                <button class="textbtn">شيل من السلة</button>
                            </form>
                        </div>
                        <strong>{{ number_format($line->total, 2) }} جنيه</strong>
                    </div>
                @endforeach
            </div>
            <aside class="receipt">
                <h3>ملخص الطلب</h3>
                <div class="sum"><span>المنتجات</span><span>{{ number_format($subtotal, 2) }} جنيه</span></div>
                <div class="sum"><span>الشحن</span><span>حسب المحافظة</span></div>
                <p>&nbsp;</p>
                <a class="btn block" href="{{ route('checkout') }}">إتمام الطلب</a>
                <p style="text-align:center"><a class="link" href="{{ route('shop') }}">كمل تسوق</a></p>
            </aside>
        </div>
    @endif
</div>
@endsection
