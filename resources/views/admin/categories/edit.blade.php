@extends('layouts.admin')
@section('title', 'تعديل القسم')

@section('content')
<form class="panel" method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <label class="field"><span>اسم القسم</span><input name="name" value="{{ old('name', $category->name) }}" required></label>
    <img class="preview" src="{{ asset('storage/' . $category->image) }}" alt="">
    <label class="field"><span>الصورة (حتى 2 ميجا)</span><input type="file" name="image" accept="image/*" ></label>
    <p><label><input type="checkbox" name="is_active" value="1" @checked($category->is_active)> ظاهر في المتجر</label></p>
    <button class="btn">حفظ القسم</button>
</form>
@endsection
