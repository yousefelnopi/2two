@extends('layouts.admin')
@section('title', 'باسورد جديد')

@section('content')
<form method="POST" action="{{ route('admin.password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <label class="field"><span>الإيميل</span><input type="email" name="email" value="{{ old('email', $email) }}" required></label>
    <label class="field"><span>الباسورد الجديد</span><input type="password" name="password" required></label>
    <label class="field"><span>اكتبه تاني</span><input type="password" name="password_confirmation" required></label>
    <button class="btn">حفظ الباسورد</button>
</form>
@endsection
