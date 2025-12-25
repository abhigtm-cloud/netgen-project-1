<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class NotificationController extends Controller
{
    /**
     * Show admin notifications list.
     */
    public function index()
    {
        
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $notifications = $user->notifications()->latest()->get();
        return view('admin.notifications', compact('notifications'));
    }

    /**
     * Mark a single notification as read for the authenticated user.
     */
    public function markAsRead($id)
    {
        /** @var User|null $user */
        $user = Auth::user();
        if (! $user instanceof User) {
            abort(403);
        }

        $n = $user->notifications()->where('id', $id)->first();
        if ($n) {
            $n->markAsRead();
        }

        return back();
    }
}
