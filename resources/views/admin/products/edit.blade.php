@extends('layouts.admin')
@section('title', 'تعديل المنتج')

@section('content')
<form class="panel" method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="two">
        <label class="field"><span>الاسم</span><input name="name" value="{{ old('name', $product->name) }}" required></label>
        <label class="field"><span>القسم</span>
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="field"><span>السعر بالجنيه</span><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required></label>
        <label class="field"><span>نسبة الخصم %</span><input type="number" min="0" max="100" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent) }}" required></label>
    </div>
    <label class="field"><span>الوصف</span><textarea name="description" rows="4" required>{{ old('description', $product->description) }}</textarea></label>
    <img class="preview" src="{{ asset('storage/' . $product->main_image) }}" alt="">
    <label class="field"><span>الصورة الأساسية</span><input type="file" name="main_image" accept="image/*" ></label>
    <p class="inline">
        <label><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured)> يظهر في العروض</label>
        <label><input type="checkbox" name="is_active" value="1" @checked($product->is_active)> ظاهر في المتجر</label>
    </p>
    <button class="btn">حفظ المنتج</button>
</form>

@php
    $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
@endphp

<h2>الألوان والمخزون</h2>
@foreach ($product->colors as $item)
    <div class="panel">
        <div class="inline">
            <img class="thumb" src="{{ asset('storage/' . $item->image) }}" alt="">
            <strong>{{ $item->color->name }}</strong>
            <form method="POST" action="{{ route('admin.product-colors.destroy', $item) }}" data-confirm="متأكد من الحذف؟">
    @csrf @method('DELETE')
    <button class="btn danger sm">حذف اللون</button>
</form>
        </div>
        <br>
        <form class="inline" method="POST" action="{{ route('admin.product-colors.update', $item) }}">
            @csrf @method('PUT')
            @foreach ($sizes as $size)
                <label>{{ $size }} <input type="number" min="0" name="sizes[{{ $size }}]" value="{{ $item->variants->firstWhere('size', $size)?->stock_qty ?? 0 }}"></label>
            @endforeach
            <button class="btn sm">حفظ المخزون</button>
        </form>
    </div>
@endforeach

<form class="panel" method="POST" action="{{ route('admin.products.colors.store', $product) }}" enctype="multipart/form-data">
    @csrf
    <h2>إضافة لون</h2>
    <div class="two">
        <label class="field"><span>اللون</span>
            <select name="color_id" required>
                @foreach ($colors as $color)
                    <option value="{{ $color->id }}">{{ $color->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="field"><span>صورة المنتج باللون ده</span><input type="file" name="image" accept="image/*" required></label>
    </div>
    <div class="inline">
        @foreach ($sizes as $size)
            <label>{{ $size }} <input type="number" min="0" name="sizes[{{ $size }}]" value="0" required></label>
        @endforeach
        <button class="btn">إضافة اللون</button>
    </div>
</form>
@endsection
