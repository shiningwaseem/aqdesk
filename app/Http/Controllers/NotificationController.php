<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request
            ->user()
            ->userNotifications()
            ->latest()
            ->paginate(15);

        $unreadCount = $request
            ->user()
            ->unreadNotifications()
            ->count();

        return view(
            'notifications.index',
            compact(
                'notifications',
                'unreadCount'
            )
        );
    }

    public function open(
        Request $request,
        UserNotification $notification
    ) {
        $this->authorizeOwner(
            $request,
            $notification
        );

        $notification->markAsRead();

        if (
            $notification->url
            &&
            Str::startsWith(
                $notification->url,
                '/'
            )
        ) {
            return redirect(
                $notification->url
            );
        }

        return redirect()
            ->route('notifications.index');
    }

    public function markRead(
        Request $request,
        UserNotification $notification
    ) {
        $this->authorizeOwner(
            $request,
            $notification
        );

        $notification->markAsRead();

        return back()->with(
            'success',
            'Notification marked as read.'
        );
    }

    public function markAllRead(
        Request $request
    ) {
        $request
            ->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'All notifications marked as read.'
        );
    }

    private function authorizeOwner(
        Request $request,
        UserNotification $notification
    ): void {
        abort_unless(
            $notification->user_id
                === $request->user()->id,
            403
        );
    }
}