<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | 2two</title>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@500;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('store/css/store.css') }}">
    <link rel="stylesheet" href="{{ asset('violet/css/font-awesome.min.css') }}">
</head>
<body>
    @include('partials.navbar')
    <main>
        <div class="wrap">@include('partials.flash')</div>
        @yield('content')
    </main>
    @include('partials.footer')
    <script src="{{ asset('store/js/store.js') }}"></script>
</body>
</html>
