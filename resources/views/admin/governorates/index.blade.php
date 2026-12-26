@extends('layouts.admin')
@section('title', 'المحافظات وسعر الشحن')

@section('content')
<form class="panel inline" method="POST" action="{{ route('admin.governorates.store') }}">
    @csrf
    <input name="name" placeholder="محافظة جديدة" required>
    <input type="number" step="0.01" min="0" name="shipping_fee" placeholder="الشحن" required>
    <button class="btn">إضافة</button>
</form>
<div class="panel">
    @foreach ($governorates as $governorate)
        <form class="inline" method="POST" action="{{ route('admin.governorates.update', $governorate) }}" style="margin-bottom:10px">
            @csrf @method('PUT')
            <input name="name" value="{{ $governorate->name }}" required>
            <input type="number" step="0.01" min="0" name="shipping_fee" value="{{ $governorate->shipping_fee }}" aria-label="سعر الشحن" required>
            <span class="muted">جنيه</span>
            <label><input type="checkbox" name="is_active" value="1" @checked($governorate->is_active)> بنشحن لها</label>
            <button class="btn ghost sm">حفظ</button>
        </form>
    @endforeach
</div>
@endsection
