<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;

class NotificationController extends Controller
{
    public function readAll(Request $request)
    {
        if ($request->user()->role === 'admin') {
            Notification::where('type', 'admin')->delete();
        } else {
            Notification::where('user_id', $request->user()->id)->delete();
        }
        return back();
    }

    public function markAsRead(string $id)
    {
        Notification::where('id', $id)->delete();
        return back();
    }
}
