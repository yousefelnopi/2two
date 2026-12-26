@extends('layouts.admin')
@section('title', 'الرسايل')

@section('content')
<div class="panel scroll">
    <table>
        <tr><th>الاسم</th><th>الإيميل</th><th>التاريخ</th><th></th></tr>
        @forelse ($messages as $message)
            <tr>
<td>{{ $message->name }} @unless ($message->is_read) <span class="badge new">جديدة</span> @endunless</td>
<td>{{ $message->email }}</td>
<td>{{ $message->created_at->format('Y-m-d') }}</td>
<td><a class="btn ghost sm" href="{{ route('admin.messages.show', $message) }}">فتح</a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="muted">لسه مفيش بيانات.</td></tr>
        @endforelse
    </table>
</div>
{{ $messages->links('partials.pagination') }}
@endsection
