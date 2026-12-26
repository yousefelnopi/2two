@extends('layouts.admin')
@section('title', 'قسم جديد')

@section('content')
<form class="panel" method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf 
    <label class="field"><span>اسم القسم</span><input name="name" value="{{ old('name') }}" required></label>
    
    <label class="field"><span>الصورة (حتى 2 ميجا)</span><input type="file" name="image" accept="image/*" required></label>
    <p><label><input type="checkbox" name="is_active" value="1" checked> ظاهر في المتجر</label></p>
    <button class="btn">حفظ القسم</button>
</form>
@endsection
