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

class EnrollmentRequested implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $course;
    public $student;
    public $teacherId;

    public function __construct(Course $course, User $student)
    {
        $this->course = $course;
        $this->student = $student;
        $this->teacherId = $course->teacher_id;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('teacher.' . $this->teacherId);
    }
    
    public function broadcastAs()
    {
        return 'EnrollmentRequested';
    }

    public function broadcastWith()
    {
        return [
            'student_name' => $this->student->name,
            'student_id' => $this->student->id,
            'course_title' => $this->course->title,
            'course_id' => $this->course->id,
            'course_slug' => $this->course->id, 
        ];
    }
}
