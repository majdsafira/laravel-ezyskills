<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'teacher') {
                $courses = Auth::user()->teachingCourses()->with('students')->limit(8)->get();
            } else {
                $courses = Course::with('teacher', 'students')->limit(8)->get();
            }
        } else {
            $courses = Course::with('teacher')->limit(8)->get();
        }

        return view('welcome', compact('courses'));
    }
}
