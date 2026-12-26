<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Order::created(fn (Order $order) => AdminNotification::add(
            'order',
            "أوردر جديد {$order->order_number} من {$order->customer_name}",
            route('admin.orders.show', $order, false)
        ));

        Review::created(fn (Review $review) => AdminNotification::add(
            'review',
            "تقييم جديد من {$review->reviewer_name} مستني موافقتك",
            route('admin.reviews.index', [], false)
        ));

        ContactMessage::created(fn (ContactMessage $message) => AdminNotification::add(
            'message',
            "رسالة جديدة من {$message->name}",
            route('admin.messages.show', $message, false)
        ));
    }
}
