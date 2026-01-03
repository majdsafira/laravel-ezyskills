<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Course;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Course $course)
    {
        if (Auth::id() !== $course->teacher_id && !$course->students()->where('user_id', Auth::id())->wherePivot('status', 'approved')->exists()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized access to chat.');
        }

        $messages = Message::where('course_id', $course->id)->with('user')->orderBy('created_at', 'asc')->get();
        return view('courses.chat', compact('course', 'messages'));
    }

    public function store(Request $request, Course $course)
    {
        if (Auth::id() !== $course->teacher_id && !$course->students()->where('user_id', Auth::id())->wherePivot('status', 'approved')->exists()) {
             return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'content' => 'required|string',
        ]);

        $message = Message::create([
            'course_id' => $course->id,
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        broadcast(new MessageSent($message));

        return response()->json([
            'status' => 'Message Sent!',
            'message' => $message->load('user')
        ]);
    }
}
