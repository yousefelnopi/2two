@extends('layouts.admin')
@section('title', 'الإشعارات')

@section('content')
<div class="panel">
    @forelse ($notifications as $notification)
        <div style="padding:10px 0;border-bottom:1px solid #dfe4ec;{{ $notification->read_at ? '' : 'font-weight:700' }}">
            @if ($notification->url)
                <a href="{{ $notification->url }}">{{ $notification->title }}</a>
            @else
                <span>{{ $notification->title }}</span>
            @endif
            <div class="muted">{{ $notification->created_at->diffForHumans() }}</div>
        </div>
    @empty
        <p class="muted">مفيش إشعارات لسه.</p>
    @endforelse
</div>
{{ $notifications->links('partials.pagination') }}
@endsection
