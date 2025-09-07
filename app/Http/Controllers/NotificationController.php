<?php

namespace App\Http\Controllers;

use App\Http\Controllers\MainApiController;
use App\Http\Resources\NotificationResource;
use Illuminate\Http\Request;

class NotificationController extends MainApiController
{
    public function index()
    {
        return NotificationResource::collection(
            auth()->user()->notifications()->paginate()
        );
    }

    public function mark(Request $request)
    {
        auth()->user()->unreadNotifications()->get()->map(function ($n) {
            $n->markAsRead();
        });

        return response()->json(["message" => "Marked read all notification"], 200);
    }

    public function unreadMark(Request $request)
    {
        // Get all unread notifications for the authenticated user
        $notifications = auth()->user()->readNotifications()->get();
        // Mark each notification as unread by setting the 'read_at' field to null
        $notifications->each(function ($notification) {
            $notification->update(['read_at' => null]);
        });

        return response()->json(["message" => "Marked all notifications as unread"], 200);
    }

    public function unread()
    {
        return NotificationResource::collection(
            auth()->user()->unreadNotifications()->paginate()
        );
    }
    public function read()
    {
        return NotificationResource::collection(
            auth()->user()->readNotifications()->paginate()
        );
    }

    public function markAsUnread(Request $request)
    {
        $notification = auth()->user()->notifications()->where('id', $request->uuid)->get();

        return $notification->markAsUnread();
    }

    public function individual(Request $request)
    {
        $notification = auth()->user()->notifications()->where('id', $request->uuid)->first();
        return $notification->markAsRead();
    }

    public function unreadNotificationCount()
    {

        return response()->json(["count" => auth()->user()->unreadNotifications()->count()], 200);
    }

    public function unreadMessageCount()
    {
        return response()->json(["count" => auth()->user()->unreadNotifications()->whereRaw('JSON_CONTAINS(`data`, \'{"data": {"type": "message"}}\')')->count()], 200);
    }
}
