@extends('layouts.admin')
@section('title', 'النصوص')

@section('content')
<form class="panel" method="POST" action="{{ route('admin.content.update') }}">
    @csrf @method('PUT')
    <label class="field"><span>نص صفحة التواصل</span><textarea name="contact_text" rows="4" required>{{ old('contact_text', $content['contact_text'] ?? '') }}</textarea></label>
    <button class="btn">حفظ النصوص</button>
</form>
@endsection
