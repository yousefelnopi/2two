@extends('layouts.app')
@section('title', $category->name)

@section('content')
<img class="cover" src="{{ asset('storage/' . $category->image) }}" alt="">
<div class="wrap">
<div class="title-bar"><h1>{{ $category->name }}</h1></div>
<div class="section">
<div class="grid">
    @foreach ($products as $product)
        @include('partials.product-card', ['product' => $product])
    @endforeach
</div>
@if ($products->isEmpty())
    <div class="empty"><p>لسه مفيش منتجات هنا.</p><a class="btn" href="{{ route('home') }}">ارجع للرئيسية</a></div>
@endif
{{ $products->links('partials.pagination') }}
</div>
</div>
@endsection
