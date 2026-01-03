@extends('layouts.auth')

@section('title', $course->title)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="h-48 bg-brand-blue flex items-center justify-center">
            @if($course->image)
                <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" class="h-24 w-24 object-contain bg-white rounded-xl p-4 shadow-lg">
            @else
                <div class="h-24 w-24 bg-white rounded-xl flex items-center justify-center text-brand-blue text-4xl shadow-lg">
                    <i class="fa-solid fa-code"></i>
                </div>
            @endif
        </div>
        
        <div class="p-8">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-brand-blue mb-2">{{ $course->title }}</h1>
                    <p class="text-gray-500">Instructor: <span class="font-medium text-brand-orange">{{ $course->teacher->name }}</span></p>
                </div>
                <span class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-bold">
                    {{ ucfirst($course->status) }}
                </span>
            </div>

            @php
                $isEnrolled = $course->students->contains(function ($student) {
                    return $student->id === Auth::id() && $student->pivot->status === 'approved';
                });
                $isTeacher = Auth::user()->role === 'teacher' && $course->teacher_id === Auth::id();
            @endphp

            @if($isEnrolled || $isTeacher)
            <div class="mb-6">
                <a href="{{ route('courses.chat', $course) }}" class="inline-flex items-center px-6 py-3 bg-brand-orange text-white font-bold rounded-xl shadow-lg hover:bg-orange-600 transition">
                    <i class="fa-solid fa-comments mr-2"></i>
                    Join Class Chat
                </a>
            </div>
            @endif

            <div class="prose max-w-none text-gray-600 mb-8">
                <h3 class="text-xl font-bold text-brand-blue mb-4">About this Course</h3>
                <p>{{ $course->description }}</p>
            </div>

            <div class="border-t border-gray-100 pt-8">
                <h3 class="text-xl font-bold text-brand-blue mb-6">Course Content</h3>
                
                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <div class="h-10 w-10 bg-white rounded-full flex items-center justify-center text-brand-orange shadow-sm mr-4">
                            <i class="fa-solid fa-play"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Introduction to {{ $course->title }}</h4>
                            <p class="text-xs text-gray-500">Video • 10:00 mins</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <div class="h-10 w-10 bg-white rounded-full flex items-center justify-center text-brand-orange shadow-sm mr-4">
                            <i class="fa-solid fa-file-lines"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Course Materials & Setup</h4>
                            <p class="text-xs text-gray-500">Reading • 15 mins</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(Auth::user()->role === 'teacher' && $course->teacher_id === Auth::id())
                <div class="mt-8 border-t border-gray-100 pt-8">
                    <h3 class="text-xl font-bold text-brand-blue mb-6">Enrolled Students ({{ $course->students->count() }})</h3>
                    
                    @if($course->students->count() > 0)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($course->students as $student)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="h-8 w-8 rounded-full bg-brand-orange text-white flex items-center justify-center font-bold text-sm">
                                                        {{ substr($student->name, 0, 1) }}
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500">{{ $student->email }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $student->pivot->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                                    {{ ucfirst($student->pivot->status ?: 'pending') }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                @if($student->pivot->status === 'pending' || empty($student->pivot->status))
                                                    <div class="flex gap-2">
                                                        <form action="{{ route('courses.approve', [$course, $student]) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="px-3 py-1 bg-green-100 text-green-700 hover:bg-green-200 rounded-md text-xs font-bold transition">
                                                                Approve
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('courses.reject', [$course, $student]) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 hover:bg-red-200 rounded-md text-xs font-bold transition">
                                                                Reject
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <span class="text-gray-400 text-xs">{{ $student->pivot->created_at ? $student->pivot->created_at->format('M d, Y') : 'N/A' }}</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8 bg-gray-50 rounded-xl border border-dashed border-gray-300">
                            <p class="text-gray-500">No students enrolled yet.</p>
                        </div>
                    @endif
                </div>
            @endif
            
            <div class="mt-8">
                 <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-brand-blue flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection