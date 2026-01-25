<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule; 
use App\Models\Notification;
use Illuminate\Http\Request;



class NotificationController extends Controller
{
    public function store(Request $request)
    {
        // Validate request
        $data = $request->validate([
            'type' => ['required', Rule::in(['email','sms','push'])],
            'content' => ['required', 'string'],
            'reciever_id' => ['required', 'string'],
        ]);

        // Create notification
        $notification = Notification::create($data);

        return response()->json([
            'success' => true,
            'notification' => $notification
        ], 201);
    }
    
}
