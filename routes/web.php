<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\CourseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/signup', [AuthController::class, 'showSignup'])->name('signup');
Route::post('/signup', [AuthController::class, 'signup'])->name('signup.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [CourseController::class, 'index'])->name('dashboard');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course}/students/{student}/approve', [CourseController::class, 'approve'])->name('courses.approve');
    Route::post('/courses/{course}/students/{student}/reject', [CourseController::class, 'reject'])->name('courses.reject');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    
    Route::get('/courses/{course}/chat', [ChatController::class, 'index'])->name('courses.chat');
    Route::post('/courses/{course}/chat', [ChatController::class, 'store'])->name('courses.chat.store');
});

Route::get('/test-broadcast/{courseId}', function ($courseId) {
    $course = \App\Models\Course::find($courseId);
    if (!$course) return 'Course not found';
    
    $message = new \App\Models\Message();
    $message->id = 999;
    $message->course_id = $course->id;
    $message->user_id = $course->teacher_id;
    $message->content = "Test message from server " . now();
    $message->created_at = now();
    $message->setRelation('user', \App\Models\User::find($course->teacher_id));

    broadcast(new \App\Events\MessageSent($message));
    
    return [
        'status' => 'Broadcast sent',
        'course_id' => $courseId,
        'channel' => 'chat.course.' . $courseId,
        'event' => 'App\\Events\\MessageSent',
        'pusher_config' => [
            'app_id' => config('broadcasting.connections.pusher.app_id'),
            'cluster' => config('broadcasting.connections.pusher.options.cluster'),
        ]
    ];
});
