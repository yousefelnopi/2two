@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="wrap">
    <div class="product">
        <div class="stage">
            <img id="main-image" src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}">
        </div>
        <div class="info">
            <a class="link" href="{{ route('category', $product->category) }}">{{ $product->category->name }}</a>
            <h1>{{ $product->name }}</h1>
            <p class="price">
                {{ number_format($product->final_price, 2) }} جنيه
                @if ($product->discount_percent)
                    <del>{{ number_format($product->price, 2) }}</del>
                    <span class="tag">-{{ $product->discount_percent }}%</span>
                @endif
            </p>
            <p class="desc">{{ $product->description }}</p>

            @if ($product->colors->isEmpty())
                <div class="alert bad">المنتج ده مش متاح للطلب دلوقتي.</div>
            @else
                <form method="POST" action="{{ route('cart.store') }}">
                    @csrf
                    <fieldset class="options">
                        <legend>اللون</legend>
                        <div class="row">
                            @foreach ($product->colors as $item)
                                <button type="button" class="swatch" aria-pressed="false"
                                        data-id="{{ $item->id }}" data-image="{{ asset('storage/' . $item->image) }}">
                                    <i style="background: {{ $item->color->hex }}"></i>{{ $item->color->name }}
                                </button>
                            @endforeach
                        </div>
                    </fieldset>

                    @foreach ($product->colors as $item)
                        <fieldset class="options sizes" data-id="{{ $item->id }}" disabled hidden>
                            <legend>المقاس</legend>
                            <div class="row">
                                @foreach ($item->variants as $variant)
                                    <label class="size">
                                        <input type="radio" name="variant_id" value="{{ $variant->id }}" required @disabled($variant->stock_qty < 1)>
                                        <span>{{ $variant->size }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach

                    <div class="row">
                        <div class="qty">
                            <button type="button" data-step="-1" aria-label="قلل">−</button>
                            <input type="number" name="quantity" value="1" min="1" aria-label="الكمية">
                            <button type="button" data-step="1" aria-label="زود">+</button>
                        </div>
                        <button id="add" class="btn" disabled>أضف للسلة</button>
                    </div>
                    <p id="hint">اختار اللون الأول عشان تظهر المقاسات.</p>
                </form>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section">
            <div class="section-head"><h2>ممكن يعجبك كمان</h2></div>
            <div class="grid">
                @foreach ($related as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
