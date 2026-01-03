@extends('layouts.auth')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-4">
    
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-brand-blue">Courses <span class="text-brand-orange">List</span></h1>
            <p class="text-gray-500 mt-1">Welcome back, {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</p>
        </div>
        
        <div class="flex gap-4">
            @if(Auth::user()->role === 'teacher')
                <a href="{{ route('courses.create') }}" class="bg-brand-orange text-white px-6 py-2 rounded-md hover:bg-orange-600 transition font-medium">
                    <i class="fa-solid fa-plus mr-2"></i> Add New Course
                </a>
            @endif
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
        <form action="{{ route('dashboard') }}" method="GET" class="relative w-full md:w-64">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search This Course Here" class="w-full bg-gray-100 border-none rounded-md py-2 px-4 pl-10 text-sm focus:ring-1 focus:ring-brand-orange">
            <button type="submit" class="absolute left-3 top-2.5 text-gray-400 text-xs bg-transparent border-none p-0 cursor-pointer outline-none">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <div class="status-container flex gap-8 text-sm font-medium text-gray-500">
            <a href="{{ route('dashboard', ['search' => request('search')]) }}" class="{{ !request('status') ? 'text-brand-orange border-b-2 border-brand-orange pb-1' : 'hover:text-brand-blue' }}">All</a>
            <a href="{{ route('dashboard', ['status' => 'opened', 'search' => request('search')]) }}" class="{{ request('status') == 'opened' ? 'text-brand-orange border-b-2 border-brand-orange pb-1' : 'hover:text-brand-blue' }}">Opened</a>
            <a href="{{ route('dashboard', ['status' => 'coming_soon', 'search' => request('search')]) }}" class="{{ request('status') == 'coming_soon' ? 'text-brand-orange border-b-2 border-brand-orange pb-1' : 'hover:text-brand-blue' }}">Coming Soon</a>
            <a href="{{ route('dashboard', ['status' => 'archived', 'search' => request('search')]) }}" class="{{ request('status') == 'archived' ? 'text-brand-orange border-b-2 border-brand-orange pb-1' : 'hover:text-brand-blue' }}">Archived</a>
        </div>

        <div class="w-full md:w-48">
             <select class="w-full bg-transparent text-sm border-none text-gray-500 focus:ring-0 cursor-pointer text-right">
                <option>Sort by: Popular Class</option>
            </select>
        </div>
    </div>

    <div id="courses-container">
        @include('partials.course_list')
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        const statusLinks = document.querySelectorAll('.status-filter a');
        const coursesContainer = document.getElementById('courses-container');
        
        let timeout = null;

        function fetchCourses(url) {
            coursesContainer.style.opacity = '0.5';
            
            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                coursesContainer.innerHTML = html;
                coursesContainer.style.opacity = '1';
                
                window.history.pushState({}, '', url);
            })
            .catch(error => {
                console.error('Error:', error);
                coursesContainer.style.opacity = '1';
            });
        }

        searchInput.addEventListener('input', function(e) {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                const searchValue = e.target.value;
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('search', searchValue);
                currentUrl.searchParams.set('page', 1);
                
                fetchCourses(currentUrl.toString());
            }, 500);
        });


        // Handle Status Links
        // We need to delegate this because we want to intercept the clicks
        // But the links are static in the header, so direct listeners work.
        // However, we need to update the active state visually too.
        
        const statusContainer = document.querySelector('.status-container');
        if (statusContainer) {
            statusContainer.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (!link) return;
                
                e.preventDefault();
                
                // Update active visual state
                statusContainer.querySelectorAll('a').forEach(a => {
                    a.className = 'hover:text-brand-blue'; // Inactive style
                });
                link.className = 'text-brand-orange border-b-2 border-brand-orange pb-1'; // Active style
                
                fetchCourses(link.href);
            });
        }

        // Handle Pagination Links
        // Pagination links are dynamically replaced, so we need event delegation on the container
        coursesContainer.addEventListener('click', function(e) {
            const link = e.target.closest('.pagination a') || e.target.closest('a[rel="next"]') || e.target.closest('a[rel="prev"]') || e.target.closest('nav[role="navigation"] a');
            
            // Laravel Tailwind pagination uses specific structures. 
            // Let's target any link inside the pagination container which is usually in the bottom div
            // But simplified: check if it's a pagination link
            if (link && link.href) {
                e.preventDefault();
                fetchCourses(link.href);
            }
        });
    });
</script>
@endsection