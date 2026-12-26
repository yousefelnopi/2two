@extends('layouts.admin')
@section('title', 'منتج جديد')

@section('content')
<form class="panel" method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="two">
        <label class="field"><span>الاسم</span><input name="name" value="{{ old('name') }}" required></label>
        <label class="field"><span>القسم</span>
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="field"><span>السعر بالجنيه</span><input type="number" step="0.01" min="0" name="price" value="{{ old('price') }}" required></label>
        <label class="field"><span>نسبة الخصم %</span><input type="number" min="0" max="100" name="discount_percent" value="{{ old('discount_percent', 0) }}" required></label>
    </div>
    <label class="field"><span>الوصف</span><textarea name="description" rows="4" required>{{ old('description') }}</textarea></label>
    
    <label class="field"><span>الصورة الأساسية</span><input type="file" name="main_image" accept="image/*" required></label>
    <p class="inline">
        <label><input type="checkbox" name="is_featured" value="1" > يظهر في العروض</label>
        <label><input type="checkbox" name="is_active" value="1" checked> ظاهر في المتجر</label>
    </p>
    <button class="btn">حفظ المنتج</button>
    <p class="muted">بعد الحفظ هتضيف الألوان والمقاسات.</p>
</form>
@endsection
