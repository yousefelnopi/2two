<header class="header">
    <div class="wrap">
        <button class="burger" type="button" aria-label="القائمة" aria-expanded="false">☰</button>
        <a class="brand" href="{{ route('home') }}" aria-label="2two">@include('partials.logo', ['variant' => 'white'])</a>
        <nav class="nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Home</a>
            <a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'on' : '' }}">Shop</a>
            <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'on' : '' }}">Contact</a>
            <a href="{{ route('reviews') }}" class="{{ request()->routeIs('reviews') ? 'on' : '' }}">Reviews</a>
        </nav>
        <div class="tools">
            <span class="visits">{{ number_format($visitsCount ?? 0) }} زيارة</span>
            <a class="bag" href="{{ route('cart.index') }}">السلة <b>{{ array_sum(session('cart', [])) }}</b></a>
        </div>
    </div>
</header>
