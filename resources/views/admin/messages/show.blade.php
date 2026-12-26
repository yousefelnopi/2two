@extends('layouts.admin')
@section('title', 'رسالة')

@section('content')
<div class="panel">
    <h2>{{ $message->name }}</h2>
    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
    <p style="white-space: pre-line">{{ $message->message }}</p>
</div>
<form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="متأكد من الحذف؟">
    @csrf @method('DELETE')
    <button class="btn danger sm">حذف</button>
</form>
@endsection
