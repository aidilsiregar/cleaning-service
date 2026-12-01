<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view(
            'customer.notifications.index',
            compact('notifications')
        );
    }

    public function read(Notification $notification)
    {
        abort_if($notification->user_id != Auth::id(), 403);

        $notification->update([
            'is_read' => true
        ]);

        return back();
    }

    public function readAll()
    {
        Notification::where('user_id', Auth::id())
            ->update([
                'is_read' => true
            ]);

        return back()->with(
            'success',
            'Semua notifikasi telah dibaca.'
        );
    }

    public function destroy(Notification $notification)
    {
        abort_if($notification->user_id != Auth::id(), 403);

        $notification->delete();

        return back()->with(
            'success',
            'Notifikasi berhasil dihapus.'
        );
    }
}