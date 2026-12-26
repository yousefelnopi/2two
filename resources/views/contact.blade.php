@extends('layouts.app')
@section('title', 'تواصل معنا')

@section('content')
<div class="wrap narrow section">
    <h1>تواصل معنا</h1>
    <p class="desc">{{ \App\Models\SiteContent::where('content_key', 'contact_text')->value('content_value') }}</p>
    <form method="POST" action="{{ route('contact.store') }}">
        @csrf
        <div class="two">
            <label class="field"><span>الاسم</span><input name="name" value="{{ old('name') }}" required></label>
            <label class="field"><span>الإيميل</span><input type="email" name="email" value="{{ old('email', $email) }}" required></label>
        </div>
        <label class="field"><span>رسالتك</span><textarea name="message" rows="6" required>{{ old('message') }}</textarea></label>
        <button class="btn">إرسال الرسالة</button>
    </form>
</div>
@endsection
