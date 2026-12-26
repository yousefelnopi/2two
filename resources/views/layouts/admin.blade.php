<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | الداشبورد</title>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@500;700;800&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('store/css/admin.css') }}">
</head>
<body>
    @auth
        <div class="shell">
            <aside class="side">
                <div class="brand">@include('partials.logo', ['variant' => 'white'])</div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">الرئيسية</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'on' : '' }}">الأوردرات</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'on' : '' }}">المنتجات</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'on' : '' }}">الأقسام</a>
                <a href="{{ route('admin.colors.index') }}" class="{{ request()->routeIs('admin.colors.*') ? 'on' : '' }}">الألوان</a>
                <a href="{{ route('admin.governorates.index') }}" class="{{ request()->routeIs('admin.governorates.*') ? 'on' : '' }}">الشحن</a>
                <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'on' : '' }}">التقييمات</a>
                <a href="{{ route('admin.messages.index') }}" class="{{ request()->routeIs('admin.messages.*') ? 'on' : '' }}">الرسايل</a>
                <a href="{{ route('admin.hero.index') }}" class="{{ request()->routeIs('admin.hero.*') ? 'on' : '' }}">الفيديو</a>
                <a href="{{ route('admin.content.edit') }}" class="{{ request()->routeIs('admin.content.*') ? 'on' : '' }}">النصوص</a>
                <a href="{{ route('admin.logo.index') }}" class="{{ request()->routeIs('admin.logo.*') ? 'on' : '' }}">اللوجو</a>
                <a href="{{ route('home') }}" target="_blank">عرض المتجر</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="btn ghost sm">تسجيل خروج</button>
                </form>
            </aside>
            <main class="main">
                <div class="head"><h1>@yield('title')</h1></div>
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    @else
        <main class="auth">
            <p>@include('partials.logo', ['variant' => 'black'])</p>
            <h1>@yield('title')</h1>
            @include('partials.flash')
            <div class="panel">@yield('content')</div>
        </main>
    @endauth
    <script>
        document.querySelectorAll('form[data-confirm]').forEach(f =>
            f.addEventListener('submit', e => confirm(f.dataset.confirm) || e.preventDefault()));
    </script>
    @auth
        @include('admin.partials.notifications')
    @endauth
</body>
</html>
