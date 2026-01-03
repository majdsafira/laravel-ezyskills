<?php

namespace App\Events;

use App\Models\Course;
use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EnrollmentApproved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $course;
    public $studentId;

    public function __construct(Course $course, $studentId)
    {
        $this->course = $course;
        $this->studentId = $studentId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('student.' . $this->studentId);
    }

    public function broadcastAs()
    {
        return 'EnrollmentApproved';
    }

    public function broadcastWith()
    {
        return [
            'course_title' => $this->course->title,
            'course_id' => $this->course->id,
            'message' => "Your enrollment for {$this->course->title} has been approved!",
        ];
    }
}
