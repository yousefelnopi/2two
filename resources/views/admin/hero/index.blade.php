@extends('layouts.admin')
@section('title', 'فيديو الرئيسية')

@section('content')
<form class="panel inline" method="POST" action="{{ route('admin.hero.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="video" accept="video/mp4,video/webm" required>
    <button class="btn">رفع الفيديو</button>
    <span class="muted">MP4 أو WebM حتى 20 ميجا</span>
</form>
@foreach ($videos->where('is_active', true) as $video)
    <div class="panel"><video controls style="width:100%" src="{{ asset('storage/' . $video->video_path) }}"></video></div>
@endforeach
@endsection
