@extends('layouts.app')
@section('title', 'التقييمات')

@section('content')
<div class="wrap section">
    <h1>رأي عملائنا</h1>
    <div class="reviews">
        @foreach ($reviews as $review)
            <article class="review">
                <div class="stars" aria-label="{{ $review->rating }} من 5">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                <p>{{ $review->comment }}</p>
                <strong>{{ $review->reviewer_name }}</strong>
            </article>
        @endforeach
    </div>
    @if ($reviews->isEmpty())
        <div class="empty"><p>كن أول واحد يقيمنا.</p></div>
    @endif
    {{ $reviews->links('partials.pagination') }}

    <div class="narrow">
        <h2>اكتب تقييمك</h2>
        <form method="POST" action="{{ route('reviews.store') }}">
            @csrf
            <div class="two">
                <label class="field"><span>اسمك</span><input name="reviewer_name" value="{{ old('reviewer_name') }}" required></label>
                <label class="field"><span>التقييم</span>
                    <select name="rating" required>
                        @foreach ([5, 4, 3, 2, 1] as $i)
                            <option value="{{ $i }}" @selected(old('rating') == $i)>{{ str_repeat('★', $i) }}</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <label class="field"><span>رأيك</span><textarea name="comment" rows="4" required>{{ old('comment') }}</textarea></label>
            <button class="btn">إرسال التقييم</button>
        </form>
    </div>
</div>
@endsection
