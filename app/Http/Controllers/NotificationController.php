<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->appNotifications()->latest()->paginate(12);

        return view('notifications.index', compact('notifications'));
    }

    public function open(Request $request, int $notification)
    {
        $item = $request->user()->appNotifications()->findOrFail($notification);

        if (! $item->read_at) {
            $item->forceFill(['read_at' => now()])->save();
        }

        return $item->action_url ? redirect($item->action_url) : redirect()->route('notifications.index');
    }

    public function markAll(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }
}
