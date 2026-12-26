@php
    $labels = ['new' => 'جديد', 'confirmed' => 'متأكد', 'shipped' => 'اتشحن', 'delivered' => 'اتسلم', 'cancelled' => 'ملغي'];
@endphp
<span class="badge {{ $status }}">{{ $labels[$status] ?? $status }}</span>
