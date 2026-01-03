@extends('layouts.auth')

@section('title', 'Add New Course')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
    <h2 class="text-2xl font-bold text-brand-blue mb-6">Add New Course</h2>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        
        <div class="mb-4">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">Course Title</label>
            <input type="text" name="title" id="title" class="w-full px-4 py-2 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" required>
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" required></textarea>
        </div>

        <div class="mb-4">
            <label for="image" class="block text-gray-700 text-sm font-bold mb-2">Image URL (Icon)</label>
            <input type="url" name="image" id="image" class="w-full px-4 py-2 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" placeholder="https://example.com/icon.png">
        </div>

        <div class="mb-6">
            <label for="status" class="block text-gray-700 text-sm font-bold mb-2">Status</label>
            <select name="status" id="status" class="w-full px-4 py-2 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" required>
                <option value="opened">Opened</option>
                <option value="coming_soon">Coming Soon</option>
                <option value="archived">Archived</option>
            </select>
        </div>

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-gray-600 hover:text-gray-800">Cancel</a>
            <button type="submit" class="bg-brand-orange text-white font-bold py-2 px-6 rounded-lg hover:bg-orange-600 transition">
                Create Course
            </button>
        </div>
    </form>
</div>
@endsection