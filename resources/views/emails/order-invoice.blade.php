<div dir="rtl" style="background:#f2f4f8;padding:24px;font-family:Tahoma,Arial,sans-serif;color:#17233c">
    <div style="max-width:600px;margin:auto;background:#ffffff">
        <div style="background:#17233c;color:#ffffff;padding:22px;text-align:center;font-size:22px;font-weight:bold">
            @php
                $custom = \App\Models\SiteContent::where('content_key', 'logo_white')->value('content_value');
                $file = $custom ? storage_path('app/public/' . $custom) : public_path('store/img/logo-white.png');
            @endphp
            <img src="{{ $message->embed($file) }}" alt="2two" width="120">
        </div>
        <div style="padding:24px">
            <h2>شكرًا يا {{ $order->customer_name }}</h2>
            <p>أوردرك رقم <strong dir="ltr">{{ $order->order_number }}</strong> اتأكد.</p>
            <table width="100%" cellpadding="8" cellspacing="0">
                @foreach ($order->items as $item)
                    <tr>
                        <td style="border-bottom:1px solid #dfe4ec">{{ $item->product_name }}<br><small>{{ $item->color_name }} / {{ $item->size }} × {{ $item->quantity }}</small></td>
                        <td align="left" style="border-bottom:1px solid #dfe4ec">{{ number_format($item->unit_price * $item->quantity, 2) }} جنيه</td>
                    </tr>
                @endforeach
                <tr><td>المنتجات</td><td align="left">{{ number_format($order->subtotal, 2) }} جنيه</td></tr>
                <tr><td>الشحن</td><td align="left">{{ number_format($order->shipping_fee, 2) }} جنيه</td></tr>
                <tr style="background:#f2b705;font-weight:bold"><td>المطلوب عند الاستلام</td><td align="left">{{ number_format($order->total, 2) }} جنيه</td></tr>
            </table>
            <p>التوصيل إلى: {{ $order->governorate->name }}، {{ $order->address }}<br>موبايل: <span dir="ltr">{{ $order->phone }}</span></p>
        </div>
    </div>
</div>
