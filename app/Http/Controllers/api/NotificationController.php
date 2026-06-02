<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        try{
            $notifications = Notification::where('user_id', auth()->id())
                ->orderBy('created_at', 'desc')
                ->get();
            
                return response()->json([
                    'message' => 'success',
                    'notifications' => $notifications
                ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'error',
                'errorMsg' => $e->getMessage()
            ], 500);
        }
    }

    public function markAsRead($id)
    {
        try{
            $notification = Notification::where('user_id', auth()->id())->find($id);

            if($notification){
                $notification->update(['is_read' => true]);
            }

            return response()->json([
                'message' => 'success',
            ], 200);
        } catch(\Exception $e) {
            return response()->json([
                'message' => 'error',
            ], 500);
        }
    }
}
