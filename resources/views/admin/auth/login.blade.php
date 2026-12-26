@extends('layouts.admin')
@section('title', 'دخول الأدمن')

@section('content')
<form method="POST" action="{{ route('admin.login') }}">
    @csrf
    <label class="field"><span>الإيميل</span><input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
    <label class="field"><span>الباسورد</span><input type="password" name="password" required></label>
    <p><label><input type="checkbox" name="remember" value="1"> تذكرني</label></p>
    <p class="inline"><button class="btn">دخول</button><a href="{{ route('admin.password.request') }}">نسيت الباسورد؟</a></p>
</form>
@endsection
