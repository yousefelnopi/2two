@extends('layouts.admin')
@section('title', 'الألوان')

@section('content')
<form class="panel inline" method="POST" action="{{ route('admin.colors.store') }}">
    @csrf
    <input name="name" placeholder="Color name (English)" dir="ltr" required>
    <input type="color" name="hex" value="#17233c" aria-label="درجة اللون">
    <button class="btn">إضافة لون</button>
</form>

<div class="panel">
    @forelse ($colors as $color)
        <div class="inline" style="margin-bottom:10px">
            <form class="inline" method="POST" action="{{ route('admin.colors.update', $color) }}">
                @csrf @method('PUT')
                <input name="name" value="{{ $color->name }}" dir="ltr" required>
                <input type="color" name="hex" value="{{ $color->hex }}" aria-label="درجة اللون">
                <button class="btn ghost sm">حفظ</button>
            </form>
            <form method="POST" action="{{ route('admin.colors.destroy', $color) }}" data-confirm="متأكد من الحذف؟">
    @csrf @method('DELETE')
    <button class="btn danger sm">حذف</button>
</form>
        </div>
    @empty
        <p class="muted">ضيف أول لون من فوق.</p>
    @endforelse
</div>
@endsection
