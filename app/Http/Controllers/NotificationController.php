<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AppNotification::where('user_id', Auth::id())
                                        ->latest()
                                        ->paginate(20);
        return view('notifications.index', compact('notifications'));
    }

    public function markRead(AppNotification $notification)
    {
        abort_if($notification->user_id !== Auth::id(), 403);
        $notification->markAsRead();
        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        AppNotification::where('user_id', Auth::id())
                        ->whereNull('read_at')
                        ->update(['read_at' => now()]);
        return back()->with('success', 'All notifications marked as read.');
    }

    public function getUnreadCount()
    {
        $count = AppNotification::where('user_id', Auth::id())
                                 ->whereNull('read_at')
                                 ->count();
        return response()->json(['count' => $count]);
    }
    public function destroy(AppNotification $notification)
    {
        abort_if($notification->user_id !== Auth::id(), 403);
        $notification->delete();
        return back()->with('success', 'Notification deleted.');
    }
}
