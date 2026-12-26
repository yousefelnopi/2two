@extends('layouts.app')
@section('title', 'الرئيسية')

@section('content')
<section class="hero">
    @if ($video)
        <video autoplay muted loop playsinline src="{{ asset('storage/' . $video->video_path) }}"></video>
    @endif
    <div class="wrap">
        <a class="btn light" href="{{ route('shop') }}">تسوق الآن</a>
    </div>
</section>

@if ($categories->isNotEmpty())
    <section class="section wrap">
        <div class="section-head"><h2>الأقسام</h2><a class="link" href="{{ route('shop') }}">كل المنتجات</a></div>
        <div class="cats">
            @foreach ($categories as $category)
                <a class="cat" href="{{ route('category', $category) }}">
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" loading="lazy">
                    <span>{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>
@endif

@if ($featured->isNotEmpty())
    <section class="section wrap">
        <div class="section-head"><h2>عروض مختارة</h2></div>
        <div class="grid">
            @foreach ($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
@endif

<section class="section join">
    <div class="wrap">
        <h2>عندك سؤال؟ كلمنا</h2>
        <form method="GET" action="{{ route('contact') }}">
            <input type="email" name="email" placeholder="اكتب إيميلك" aria-label="الإيميل" required>
            <button class="btn light">تواصل معنا</button>
        </form>
    </div>
</section>
@endsection
