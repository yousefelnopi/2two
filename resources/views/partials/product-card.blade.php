<article class="card">
    <a href="{{ route('product', $product) }}">
        <div class="pic">
            <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" loading="lazy">
            @if ($product->discount_percent)
                <span class="tag">-{{ $product->discount_percent }}%</span>
            @endif
        </div>
        <h3>{{ $product->name }}</h3>
        <p class="price">
            {{ number_format($product->final_price, 2) }} جنيه
            @if ($product->discount_percent)
                <del>{{ number_format($product->price, 2) }}</del>
            @endif
        </p>
    </a>
</article>
