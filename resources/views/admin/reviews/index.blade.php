@extends('layouts.admin')
@section('title', 'التقييمات')

@section('content')
<div class="panel scroll">
    <table>
        <tr><th>الاسم</th><th>التقييم</th><th>التعليق</th><th>الحالة</th><th></th></tr>
        @forelse ($reviews as $review)
            <tr>
<td>{{ $review->reviewer_name }}</td>
<td>{{ str_repeat('★', $review->rating) }}</td>
<td class="wrap-text">{{ $review->comment }}</td>
<td><span class="badge {{ $review->is_approved ? 'delivered' : 'new' }}">{{ $review->is_approved ? 'ظاهر' : 'مستني' }}</span></td>
<td>
    <div class="actions">
        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
            @csrf @method('PATCH')
            <button class="btn sm {{ $review->is_approved ? 'ghost' : 'ok' }}">{{ $review->is_approved ? 'إخفاء' : 'قبول' }}</button>
        </form>
        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="متأكد من الحذف؟">
    @csrf @method('DELETE')
    <button class="btn danger sm">حذف</button>
</form>
    </div>
</td>
            </tr>
        @empty
            <tr><td colspan="5" class="muted">لسه مفيش بيانات.</td></tr>
        @endforelse
    </table>
</div>
{{ $reviews->links('partials.pagination') }}
@endsection
