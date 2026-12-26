<footer class="footer">
    <div class="wrap">
        <div>
            <a class="brand" href="{{ route('home') }}" aria-label="2two">@include('partials.logo', ['variant' => 'black'])</a>
            <p>الدفع عند الاستلام لكل المحافظات المتاحة.</p>
        </div>
        <nav>
            <a href="{{ route('shop') }}">المتجر</a>
            <a href="{{ route('contact') }}">تواصل معنا</a>
        </nav>
<p dir="ltr">&copy; {{ date('Y') }} | Developed By <a href="https://www.linkedin.com/in/yousef-elnopi-backend/" target="_blank" rel="noopener">Y-Elnopi <i class="fa fa-linkedin-square" aria-hidden="true" style="font-size:1.3em;color:#0a66c2;vertical-align:middle"></i></a></p>    </div>
</footer>
