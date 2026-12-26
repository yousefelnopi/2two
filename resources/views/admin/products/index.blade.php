@extends('layouts.admin')
@section('title', 'المنتجات')

@section('content')
<p><a class="btn" href="{{ route('admin.products.create') }}">منتج جديد</a></p><br>
<div class="panel scroll">
    <table>
        <tr><th>الصورة</th><th>الاسم</th><th>القسم</th><th>السعر</th><th>الخصم</th><th>الحالة</th><th></th></tr>
        @forelse ($products as $product)
            <tr>
<td><img class="thumb" src="{{ asset('storage/' . $product->main_image) }}" alt=""></td>
<td>{{ $product->name }}</td>
<td>{{ $product->category->name }}</td>
<td>{{ number_format($product->price, 2) }}</td>
<td>{{ $product->discount_percent }}%</td>
<td><span class="badge {{ $product->is_active ? 'delivered' : 'cancelled' }}">{{ $product->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
<td>
    <div class="actions">
        <a class="btn ghost sm" href="{{ route('admin.products.edit', $product) }}">تعديل</a>
        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="متأكد من الحذف؟">
    @csrf @method('DELETE')
    <button class="btn danger sm">حذف</button>
</form>
    </div>
</td>
            </tr>
        @empty
            <tr><td colspan="7" class="muted">لسه مفيش بيانات.</td></tr>
        @endforelse
    </table>
</div>
{{ $products->links('partials.pagination') }}
@endsection
