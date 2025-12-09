<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Message;

class MessageController extends Controller
{
    /**
     * Display the messages index page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $messages = Message::latest()->paginate(10);
        return view('admin.messages.index', compact('messages'));
    }
    
    /**
     * Display a specific message.
     *
     * @param  \App\Models\Message  $message
     * @return \Illuminate\View\View
     */
    public function show(Message $message)
    {
        // Mark message as read
        if (!$message->is_read) {
            $message->is_read = true;
            $message->save();
        }
        
        return view('admin.messages.show', compact('message'));
    }
}