<?php

namespace App\Http\Controllers;

use App\Events\EnrollmentApproved;
use App\Events\EnrollmentRequested;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('teacher');

        if ($request->has('status') && in_array($request->status, ['opened', 'coming_soon', 'archived'])) {
            $query->where('status', $request->status);
        }

        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('title', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        $courses = $query->paginate(8)->withQueryString();

        if ($request->ajax()) {
            return view('partials.course_list', compact('courses'));
        }

        return view('dashboard', compact('courses'));
    }

    public function create()
    {
        if (Auth::user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Only teachers can create courses.');
        }
        return view('courses.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'teacher') {
            return redirect()->route('dashboard')->with('error', 'Only teachers can create courses.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|url',
            'status' => 'required|in:opened,coming_soon,archived',
        ]);

        Course::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $request->image,
            'status' => $request->status,
            'teacher_id' => Auth::id(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Course created successfully!');
    }

    public function enroll(Course $course)
    {
        if (Auth::user()->role !== 'student') {
             return redirect()->route('dashboard')->with('error', 'Only students can enroll in courses.');
        }

        if (!$course->students()->where('user_id', Auth::id())->exists()) {
            $course->students()->attach(Auth::id(), ['status' => 'pending']);
            
            try {
                event(new EnrollmentRequested($course, Auth::user()));
            } catch (\Exception $e) {
                Log::error('Pusher Error: ' . $e->getMessage());
            }
            
            return redirect()->route('dashboard')->with('success', 'Enrollment requested! Waiting for teacher approval.');
        }

        return redirect()->route('dashboard')->with('info', 'You have already requested enrollment.');
    }

    public function approve(Course $course, $student)
    {
        Log::info("Attempting to approve student {$student} for course {$course->id} by teacher " . Auth::id());

        if (Auth::user()->role !== 'teacher' || Auth::id() !== $course->teacher_id) {
            Log::warning("Unauthorized approval attempt by user " . Auth::id());
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            return back()->with('error', 'Unauthorized');
        }

        if (!$course->students()->where('user_id', $student)->exists()) {
            Log::error("Enrollment record not found for student {$student} in course {$course->id}");
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Enrollment request not found'], 404);
            }
            return back()->with('error', 'Enrollment request not found');
        }

        $course->students()->updateExistingPivot($student, ['status' => 'approved']);
        Log::info("Student {$student} approved for course {$course->id}");
        
        try {
            event(new EnrollmentApproved($course, $student));
            Log::info("EnrollmentApproved event dispatched for student {$student}");
        } catch (\Exception $e) {
            Log::error('Pusher Error: ' . $e->getMessage());
        }
        
        if (request()->wantsJson()) {
            return response()->json(['success' => 'Student approved successfully']);
        }
        return back()->with('success', 'Student approved successfully');
    }

    public function reject(Course $course, $student)
    {
        Log::info("Attempting to reject student {$student} for course {$course->id} by teacher " . Auth::id());

        if (Auth::user()->role !== 'teacher' || Auth::id() !== $course->teacher_id) {
            Log::warning("Unauthorized reject attempt by user " . Auth::id());
            if (request()->wantsJson()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
             return back()->with('error', 'Unauthorized');
        }

        $course->students()->detach($student);
        Log::info("Student {$student} rejected/detached from course {$course->id}");
        
        if (request()->wantsJson()) {
            return response()->json(['success' => 'Student request rejected']);
        }
        return back()->with('success', 'Student request rejected');
    }
    
    public function show(Course $course)
    {
        $user = Auth::user();

        if ($user->role === 'student') {
            $enrollment = $course->students()->where('user_id', $user->id)->first();
            
            if (!$enrollment) {
                 return redirect()->route('dashboard')->with('error', 'You must enroll first.');
            }
            
            if ($enrollment->pivot->status !== 'approved') {
                return redirect()->route('dashboard')->with('error', 'Your enrollment is pending approval.');
            }
        }
        
        if ($user->role === 'teacher' && $course->teacher_id === $user->id) {
            $course->load('students');
        }
        
        return view('courses.show', compact('course'));
    }
}
