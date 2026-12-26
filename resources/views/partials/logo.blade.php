@php
    // $variant: black للخلفية الفاتحة، white للخلفية الغامقة
    $path = \App\Models\SiteContent::where('content_key', 'logo_' . $variant)->value('content_value');
@endphp
<img class="logo" src="{{ $path ? asset('storage/' . $path) : asset('store/img/logo-' . $variant . '.png') }}" alt="2two">
