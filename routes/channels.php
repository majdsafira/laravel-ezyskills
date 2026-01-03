<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('teacher.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id && $user->role === 'teacher';
});

Broadcast::channel('student.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id && $user->role === 'student';
});

Broadcast::channel('chat.course.{courseId}', function ($user, $courseId) {
    \Illuminate\Support\Facades\Log::info("Channel Auth Check: User {$user->id} for Course {$courseId}");
    
    $course = \App\Models\Course::find($courseId);
    
    if (!$course) {
        \Illuminate\Support\Facades\Log::warning("Channel Auth Failed: Course {$courseId} not found");
        return false;
    }
    
    if ($user->id === $course->teacher_id) {
        \Illuminate\Support\Facades\Log::info("Channel Auth Success: Teacher");
        return true;
    }
    
    $isStudent = $course->students()->where('user_id', $user->id)->wherePivot('status', 'approved')->exists();
    \Illuminate\Support\Facades\Log::info("Channel Auth Result for Student: " . ($isStudent ? 'Yes' : 'No'));
    
    return $isStudent;
});
