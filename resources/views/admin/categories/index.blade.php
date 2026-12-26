@extends('layouts.admin')
@section('title', 'الأقسام')

@section('content')
<p><a class="btn" href="{{ route('admin.categories.create') }}">قسم جديد</a></p><br>
<div class="panel scroll">
    <table>
        <tr><th>الصورة</th><th>الاسم</th><th>الحالة</th><th></th></tr>
        @forelse ($categories as $category)
            <tr>
<td><img class="thumb" src="{{ asset('storage/' . $category->image) }}" alt=""></td>
<td>{{ $category->name }}</td>
<td><span class="badge {{ $category->is_active ? 'delivered' : 'cancelled' }}">{{ $category->is_active ? 'ظاهر' : 'مخفي' }}</span></td>
<td><a class="btn ghost sm" href="{{ route('admin.categories.edit', $category) }}">تعديل</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">لسه مفيش بيانات.</td></tr>
        @endforelse
    </table>
</div>
{{ $categories->links('partials.pagination') }}
@endsection
