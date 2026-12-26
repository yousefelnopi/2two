@extends('layouts.admin')
@section('title', 'استعادة الباسورد')

@section('content')
<form method="POST" action="{{ route('admin.password.email') }}">
    @csrf
    <label class="field"><span>الإيميل</span><input type="email" name="email" required></label>
    <p class="inline"><button class="btn">ابعت اللينك</button><a href="{{ route('admin.login') }}">رجوع للدخول</a></p>
</form>
@endsection
