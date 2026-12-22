<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// PBI-37: Halaman notifikasi mahasiswa
class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $notifications = $request->user()->notifications()->paginate(15);

        return view('notifications.index', compact('notifications'));
    }

    public function read(Request $request, string $id)
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        $appId = $notification->data['application_id'] ?? null;

        return $appId
            ? redirect()->route('student.applications.show', $appId)
            : redirect()->route('notifications.index');
    }

    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back();
    }
}
