@extends('layouts.admin')
@section('title', 'اللوجو')

@section('content')
<form class="panel" method="POST" action="{{ route('admin.logo.update') }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="two">
        @foreach (['black' => 'اللوجو الأسود (للخلفية الفاتحة)', 'white' => 'اللوجو الأبيض (للداشبورد والإيميل)'] as $variant => $label)
            <label class="field"><span>{{ $label }}</span>
                <span class="logo-box {{ $variant }}">@include('partials.logo', ['variant' => $variant])</span>
                <input type="file" name="logo_{{ $variant }}" accept="image/png,image/webp">
            </label>
        @endforeach
    </div>
    <p class="muted">PNG أو WebP بخلفية شفافة، حتى 2 ميجا.</p>
    <button class="btn">حفظ اللوجو</button>
</form>
@endsection
