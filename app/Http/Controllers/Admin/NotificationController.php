<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AdminNotification::latest('id')->paginate(30);

        AdminNotification::whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.notifications.index', compact('notifications'));
    }

    // الداشبورد بيسأل هنا كل شوية
    public function poll()
    {
        $counts = AdminNotification::whereNull('read_at')
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return response()->json([
            'orders' => (int) ($counts['order'] ?? 0),
            'reviews' => (int) ($counts['review'] ?? 0),
            'messages' => (int) ($counts['message'] ?? 0),
            'all' => (int) $counts->sum(),
            'latest' => (int) AdminNotification::max('id'),
        ]);
    }
}
