<?php

namespace App\Http\Middleware;

use App\Models\AdminNotification;
use Closure;
use Illuminate\Http\Request;

class AdminNotifications
{
    // فتح التاب بيصفّر العدّاد بتاعه
    private const READ_ON = [
        'admin.orders.index' => 'order',
        'admin.orders.show' => 'order',
        'admin.reviews.index' => 'review',
        'admin.messages.index' => 'message',
        'admin.messages.show' => 'message',
    ];

    // العمليات اللي بتتسجل لما الأدمن يخلصها
    private const ACTIONS = [
        'admin.orders.confirm' => 'تأكيد أوردر وإرسال الفاتورة',
        'admin.orders.status' => 'تغيير حالة أوردر',
        'admin.products.store' => 'إضافة منتج',
        'admin.products.update' => 'تعديل منتج',
        'admin.products.destroy' => 'حذف منتج',
        'admin.products.colors.store' => 'إضافة لون لمنتج',
        'admin.product-colors.update' => 'تحديث المخزون',
        'admin.product-colors.destroy' => 'حذف لون من منتج',
        'admin.categories.store' => 'إضافة قسم',
        'admin.categories.update' => 'تعديل قسم',
        'admin.colors.store' => 'إضافة لون',
        'admin.colors.update' => 'تعديل لون',
        'admin.colors.destroy' => 'حذف لون',
        'admin.governorates.store' => 'إضافة محافظة',
        'admin.governorates.update' => 'تعديل شحن محافظة',
        'admin.reviews.toggle' => 'قبول أو إخفاء تقييم',
        'admin.reviews.destroy' => 'حذف تقييم',
        'admin.messages.destroy' => 'حذف رسالة',
        'admin.hero.store' => 'رفع فيديو الرئيسية',
        'admin.content.update' => 'تعديل النصوص',
        'admin.logo.update' => 'تغيير اللوجو',
    ];

    public function handle(Request $request, Closure $next)
    {
        $route = $request->route()->getName();

        if ($request->isMethod('get') && isset(self::READ_ON[$route])) {
            AdminNotification::markRead(self::READ_ON[$route]);
        }

        $response = $next($request);

        if (! $request->isMethod('get') && isset(self::ACTIONS[$route])
            && $response->getStatusCode() < 400 && ! $request->session()->has('errors')) {
            AdminNotification::add('activity', 'تم: ' . self::ACTIONS[$route]);
        }

        return $response;
    }
}
