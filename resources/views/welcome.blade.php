<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @auth
        <meta name="user-id" content="{{ Auth::id() }}">
        <meta name="user-role" content="{{ Auth::user()->role }}">
    @endauth
    <title>{{ config('app.name', 'EasySkills') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>
    <script>
        window.Pusher = Pusher;
        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ config('broadcasting.connections.pusher.key') }}',
            cluster: '{{ config('broadcasting.connections.pusher.options.cluster') }}',
            forceTLS: true
        });
    </script>
    @include('partials.notification-scripts')
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#0F2C59',
                            orange: '#F97316',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .blob {
            position: absolute;
            filter: blur(40px);
            z-index: -1;
            opacity: 0.5;
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased overflow-x-hidden">
    
    <header class="bg-white py-4 shadow-sm relative z-50">
        <div class="container mx-auto px-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="text-brand-blue font-bold text-2xl flex items-center gap-1">
                    <i class="fa-solid fa-graduation-cap text-3xl"></i>
                    <div class="flex flex-col leading-none">
                        <span>EZY</span>
                        <span class="text-xs tracking-widest">SKILLS</span>
                    </div>
                </div>
            </div>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                <a href="/" class="hover:text-brand-blue">Home</a>
                <a href="#" class="hover:text-brand-blue">Course Selector</a>
                <a href="{{ route('dashboard') }}" class="hover:text-brand-blue">Courses</a>
                <a href="#" class="hover:text-brand-blue">FAQ</a>
                <a href="#" class="hover:text-brand-blue">Contact</a>
                <a href="#" class="hover:text-brand-blue">About Us</a>
            </nav>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2 border border-brand-orange text-brand-orange rounded hover:bg-orange-50 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-2 border border-brand-orange text-brand-orange rounded hover:bg-orange-50 transition">Log In</a>
                        @if (Route::has('signup'))
                            <a href="{{ route('signup') }}" class="px-6 py-2 bg-brand-orange text-white rounded hover:bg-orange-600 transition">Create Account</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>

    <header class="relative pt-4 pb-20 lg:pt-12 lg:pb-32 overflow-hidden bg-white">
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20">
                
                <div class="max-w-2xl pt-0">
                    <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight text-brand-blue mb-6 relative inline-block">
                        Skill Your Way <br>
                        Up To Success <br>
                        With Us
                    </h1>
                    
                    <p class="text-lg text-gray-400 mb-8 leading-relaxed max-w-lg">
                        Get the skills you need for the <br> future of work.
                    </p>
                    
                    <div class="flex items-center gap-4 mb-8 max-w-lg">
                        <input type="text" placeholder="Search the course you want" class="flex-1 bg-gray-100 border-none focus:ring-0 text-gray-600 px-6 py-4 rounded-lg placeholder-gray-400 outline-none text-base">
                        <button class="bg-brand-blue text-white w-14 h-14 rounded-lg flex items-center justify-center font-medium hover:bg-blue-900 transition shrink-0">
                             <span class="text-[10px] font-bold">Search</span>
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="#" class="px-4 py-2 bg-brand-orange text-white text-sm font-semibold rounded-md shadow-md">Cloud Computing</a>
                        <a href="#" class="px-4 py-2 bg-gray-100 text-gray-400 text-sm font-medium rounded-md hover:bg-gray-200 transition">Cyber Security</a>
                        <a href="#" class="px-4 py-2 bg-gray-100 text-gray-400 text-sm font-medium rounded-md hover:bg-gray-200 transition">DevOps</a>
                        <a href="#" class="px-4 py-2 bg-gray-100 text-gray-400 text-sm font-medium rounded-md hover:bg-gray-200 transition">Data Science</a>
                        <a href="#" class="px-4 py-2 bg-gray-100 text-gray-400 text-sm font-medium rounded-md hover:bg-gray-200 transition">Software Testing</a>
                    </div>
                </div>

                <div class="relative lg:h-[700px] flex items-center justify-center">
                    <div class="relative w-full max-w-3xl aspect-square scale-100">
                        
                        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[550px] h-[550px] bg-brand-blue rounded-full -z-20"></div>
                        
                        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[350px] h-[350px] border-[40px] border-brand-orange rounded-full -z-10"></div>

                        <div class="relative z-10 h-full flex items-center justify-center">
                            <img src="{{ asset('images/6bce8b72f099d22fd1709735c8662d9db2d0f9f5.png') }}" alt="Student with Laptop" class="w-auto h-full scale-125 object-contain mix-blend-normal">
                        </div>

                        <div class="absolute bottom-60 -left-4 lg:-left-12 bg-white p-5 rounded-2xl shadow-xl z-20 w-64">
                            
                            <div class="absolute -top-4 left-6 bg-brand-orange text-white text-xs font-bold px-4 py-2 rounded-lg shadow-md">
                                Best seller
                            </div>

                            <div class="flex flex-col gap-4 mt-2">
                                
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-brand-blue rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm">
                                        <i class="fa-solid fa-chart-simple text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-base font-bold text-gray-900">Data Analyst</p>
                                        <div class="flex items-center text-xs text-gray-500 mt-1">
                                            <div class="w-4 h-4 bg-brand-orange rounded-full flex items-center justify-center text-white text-[8px] mr-1.5">
                                                 <i class="fa-solid fa-star"></i>
                                            </div>
                                            <span class="font-medium">2145 Reviews</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-brand-orange rounded-xl flex items-center justify-center text-white shrink-0 shadow-sm">
                                        <i class="fa-solid fa-paintbrush text-lg"></i>
                                    </div>
                                    <div>
                                        <p class="text-base font-bold text-gray-900">Website Design</p>
                                        <div class="flex items-center text-xs text-gray-500 mt-1">
                                            <div class="w-4 h-4 bg-brand-orange rounded-full flex items-center justify-center text-white text-[8px] mr-1.5">
                                                 <i class="fa-solid fa-star"></i>
                                            </div>
                                            <span class="font-medium">2145 Reviews</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                
                <div>
                    <div class="mb-12">
                        <p class="text-brand-orange text-sm font-bold uppercase tracking-widest mb-2">WHO CAN JOIN</p>
                        <h2 class="text-4xl lg:text-5xl font-bold text-brand-blue leading-tight">Skill Development <br> Schemes For All</h2>
                    </div>

                    <div class="grid grid-cols-2 gap-y-12 gap-x-8">
                        <div class="flex items-start gap-4">
                            <span class="text-brand-blue font-bold text-xl pt-2">01</span>
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/secondhomepageSection/01.png') }}" alt="Colleges" class="h-16 w-auto mb-3 object-contain">
                                <p class="font-bold text-brand-blue text-sm leading-tight">Colleges/Universities</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="text-brand-blue font-bold text-xl pt-2">02</span>
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/secondhomepageSection/02.png') }}" alt="Individuals" class="h-16 w-auto mb-3 object-contain">
                                <p class="font-bold text-brand-blue text-sm leading-tight">Individuals/Working<br> Professionals</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="text-brand-blue font-bold text-xl pt-2">03</span>
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/secondhomepageSection/03.png') }}" alt="Startups" class="h-16 w-auto mb-3 object-contain">
                                <p class="font-bold text-brand-blue text-sm leading-tight">Startups</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="text-brand-blue font-bold text-xl pt-2">04</span>
                            <div class="flex flex-col items-center text-center">
                                <img src="{{ asset('images/secondhomepageSection/04.png') }}" alt="Corporates" class="h-16 w-auto mb-3 object-contain">
                                <p class="font-bold text-brand-blue text-sm leading-tight">Corporates</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative flex justify-center">
                    <img src="{{ asset('images/secondhomepageSection/BigPic.png') }}" alt="Skill Development Illustration" class="w-full max-w-lg h-auto object-contain">
                </div>

            </div>
        </div>
    </section>

    <section class="py-24 bg-white overflow-hidden">
        <div class="container mx-auto px-4 relative">
            
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full border-[30px] border-brand-orange z-0 hidden lg:block"></div>

            <div class="bg-brand-blue rounded-[3rem] p-8 lg:p-12 relative z-10 mx-auto max-w-[1400px] shadow-xl min-h-[500px] flex flex-col justify-center">
                
                <div class="absolute -top-7 left-1/2 transform -translate-x-1/2">
                    <span class="bg-brand-orange text-white px-10 py-3 rounded-full font-bold text-xl shadow-lg whitespace-nowrap">How It Works</span>
                </div>

                <div class="mt-8 flex flex-col lg:flex-row items-center justify-between gap-6 relative">
                    
                    <div class="bg-white p-6 rounded-3xl w-48 h-48 flex flex-col items-center justify-between shrink-0 z-20 relative shadow-md">
                        <p class="text-brand-orange font-bold text-lg">Job Seeker</p>
                        <div class="flex-1 flex items-center justify-center">
                            <i class="fa-solid fa-user-clock text-6xl text-gray-700"></i>
                        </div>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="flex flex-col items-center text-center max-w-[120px]">
                        <span class="text-white font-bold mb-3 text-lg">01</span>
                        <div class="w-20 h-20 border-2 border-brand-orange rounded-2xl flex items-center justify-center mb-3 transition hover:bg-brand-orange/10">
                            <i class="fa-solid fa-comments text-white text-3xl"></i>
                        </div>
                        <p class="text-white text-[11px] font-medium leading-tight">Assessment<br>Aptitude Test<br>Interview</p>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="flex flex-col items-center text-center max-w-[120px]">
                        <span class="text-white font-bold mb-3 text-lg">02</span>
                        <div class="w-20 h-20 border-2 border-brand-orange rounded-2xl flex items-center justify-center mb-3 transition hover:bg-brand-orange/10">
                            <i class="fa-solid fa-tablet-screen-button text-white text-3xl"></i>
                        </div>
                        <p class="text-white text-[11px] font-medium leading-tight">Hands on Practice<br>Scenarios, Test<br>Cases</p>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="flex flex-col items-center text-center max-w-[120px]">
                        <span class="text-white font-bold mb-3 text-lg">03</span>
                        <div class="w-20 h-20 border-2 border-brand-orange rounded-2xl flex items-center justify-center mb-3 transition hover:bg-brand-orange/10">
                            <i class="fa-solid fa-chalkboard-user text-white text-3xl"></i>
                        </div>
                        <p class="text-white text-[11px] font-medium leading-tight">Soft Skills &<br>Business Training</p>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="flex flex-col items-center text-center max-w-[120px]">
                        <span class="text-white font-bold mb-3 text-lg">04</span>
                        <div class="w-20 h-20 border-2 border-brand-orange rounded-2xl flex items-center justify-center mb-3 transition hover:bg-brand-orange/10">
                            <i class="fa-solid fa-clipboard-check text-white text-3xl"></i>
                        </div>
                        <p class="text-white text-[11px] font-medium leading-tight">Daily, Weekly,<br>Monthly<br>Assessments</p>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="flex flex-col items-center text-center max-w-[120px]">
                        <span class="text-white font-bold mb-3 text-lg">05</span>
                        <div class="w-20 h-20 border-2 border-brand-orange rounded-2xl flex items-center justify-center mb-3 transition hover:bg-brand-orange/10">
                            <i class="fa-solid fa-laptop-code text-white text-3xl"></i>
                        </div>
                        <p class="text-white text-[11px] font-medium leading-tight">Real Time Project<br>Hackathons</p>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="flex flex-col items-center text-center max-w-[120px]">
                        <span class="text-white font-bold mb-3 text-lg">06</span>
                        <div class="w-20 h-20 border-2 border-brand-orange rounded-2xl flex items-center justify-center mb-3 transition hover:bg-brand-orange/10">
                            <i class="fa-solid fa-list-check text-white text-3xl"></i>
                        </div>
                        <p class="text-white text-[11px] font-medium leading-tight">Assessment<br>Guidance &<br>Monitoring</p>
                    </div>

                    <i class="fa-solid fa-chevron-right text-brand-orange text-2xl hidden lg:block"></i>

                    <div class="bg-white p-6 rounded-3xl w-48 h-48 flex flex-col items-center justify-between shrink-0 z-20 relative shadow-md">
                        <p class="text-brand-orange font-bold text-lg">Employed</p>
                        <div class="flex-1 flex items-center justify-center">
                            <i class="fa-solid fa-user-check text-6xl text-brand-blue"></i>
                        </div>
                    </div>

                </div>

                <div class="absolute bottom-8 left-8 grid grid-cols-4 gap-3 opacity-80">
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>

                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                    <div class="w-2 h-2 bg-brand-orange rounded-full"></div>
                </div>
            </div>
        </div>
    </section>



    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-brand-blue">
                    @auth
                        @if(Auth::user()->role === 'teacher')
                            My <span class="text-brand-orange">Courses</span>
                        @else
                            Available <span class="text-brand-orange">Courses</span>
                        @endif
                    @else
                        Popular <span class="text-brand-orange">Courses</span>
                    @endauth
                </h2>
                <div class="w-24 h-1 bg-brand-orange mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($courses as $course)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 flex flex-col h-full hover:shadow-md transition group">
                        <div class="h-40 bg-brand-blue flex items-center justify-center relative overflow-hidden">
                            @if($course->image)
                                <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" class="h-20 w-20 object-contain bg-white rounded-lg p-2 shadow-sm z-10">
                            @else
                                <div class="h-20 w-20 bg-white rounded-lg flex items-center justify-center text-brand-blue text-3xl shadow-sm z-10">
                                    <i class="fa-solid fa-code"></i>
                                </div>
                            @endif
                            <div class="absolute -bottom-10 -right-10 w-32 h-32 bg-white/10 rounded-full group-hover:scale-150 transition duration-500"></div>
                        </div>

                        <div class="p-6 flex flex-col flex-grow text-center">
                            <h3 class="font-bold text-lg text-brand-blue mb-2">{{ $course->title }}</h3>
                            <p class="text-gray-500 text-xs mb-6 line-clamp-3">{{ $course->description }}</p>
                            
                            <div class="mt-auto flex flex-col gap-3">
                                <div class="w-full">
                                    @if(auth()->check() && auth()->user()->role === 'student')
                                        @php
                                            $isEnrolled = auth()->user()->courses->contains($course->id);
                                            $enrollmentStatus = $isEnrolled ? auth()->user()->courses->find($course->id)->pivot->status : null;
                                        @endphp
                                        
                                        @if($isEnrolled)
                                            @if($enrollmentStatus === 'approved')
                                                <a href="{{ route('courses.show', $course) }}" class="w-full px-4 py-2 border border-brand-orange text-brand-orange text-sm rounded-lg hover:bg-orange-50 transition flex items-center justify-center gap-2 font-semibold">
                                                    <i class="fa-solid fa-eye"></i> View Details
                                                </a>
                                            @else
                                                <div class="w-full px-4 py-2 border {{ $enrollmentStatus === 'rejected' ? 'border-red-500 text-red-500' : 'border-brand-orange text-brand-orange' }} text-sm rounded-lg cursor-not-allowed flex flex-col items-center justify-center gap-1 font-semibold opacity-80">
                                                    <i class="fa-solid {{ $enrollmentStatus === 'rejected' ? 'fa-circle-xmark' : 'fa-check-circle' }}"></i>
                                                    <span>{{ ucfirst($enrollmentStatus) }}</span>
                                                </div>
                                            @endif
                                        @else
                                            <form action="{{ route('courses.enroll', $course) }}" method="POST" class="w-full">
                                                @csrf
                                                <button type="submit" class="w-full px-4 py-2 border border-brand-orange text-brand-orange text-sm rounded-lg hover:bg-orange-50 transition flex items-center justify-center gap-2 font-semibold">
                                                    <i class="fa-solid fa-right-to-bracket"></i> Enroll Now
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('courses.show', $course) }}" class="w-full px-4 py-2 border border-brand-orange text-brand-orange text-sm rounded-lg hover:bg-orange-50 transition flex items-center justify-center gap-2 font-semibold">
                                            <i class="fa-solid fa-eye"></i> View Details
                                        </a>
                                    @endif
                                </div>
                                
                                <button class="w-full px-4 py-2 bg-brand-orange text-white text-sm rounded-full hover:bg-orange-600 transition flex items-center justify-center gap-2 font-bold shadow-lg shadow-orange-500/30">
                                    <i class="fa-solid fa-cloud-arrow-down"></i> Download Curriculum
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 text-gray-500">
                        <i class="fa-solid fa-box-open text-4xl mb-4 text-gray-300"></i>
                        <p>No courses available at the moment.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="text-center mt-12">
                <a href="{{ route('dashboard') }}" class="inline-block px-8 py-3 bg-brand-blue text-white rounded-full font-semibold hover:bg-blue-800 transition shadow-lg shadow-blue-900/20">
                    View All Courses
                </a>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-6 lg:px-20">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-brand-blue">Our <span class="text-brand-orange">Achievements</span></h2>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="flex justify-center">
                    <img src="{{ asset('images/Screenshot 2026-01-03 185159.png') }}" alt="Achievements Illustration" class="max-w-full h-auto object-contain">
                </div>

                <div class="flex flex-col gap-6 max-w-lg mx-auto lg:mx-0">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                            <span class="text-6xl font-bold text-brand-orange mb-3">100</span>
                            <div class="flex items-center gap-3 text-gray-800 font-bold">
                                <i class="fa-solid fa-user-graduate text-2xl"></i>
                                <span class="text-sm text-left leading-tight">Students<br>Trained</span>
                            </div>
                        </div>

                        <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex flex-col items-center text-center">
                            <span class="text-6xl font-bold text-brand-orange mb-3">50</span>
                            <div class="flex items-center gap-3 text-gray-800 font-bold">
                                <i class="fa-solid fa-book-open text-2xl"></i>
                                <span class="text-sm text-left leading-tight">Courses<br>Available</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 flex items-center justify-center gap-8 relative overflow-hidden">
                        <div class="absolute right-0 bottom-0 opacity-10">
                            <i class="fa-solid fa-braille text-9xl text-brand-blue transform rotate-45 translate-x-8 translate-y-8"></i>
                        </div>

                        <span class="text-7xl font-bold text-brand-blue z-10">70%</span>
                        <p class="text-gray-800 font-bold text-sm leading-tight z-10">Students Secured<br>Jobs in Level 1<br>Companies</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="container mx-auto px-6 lg:px-20">
            
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-brand-blue mb-12">Our <span class="text-brand-orange">Certifications</span></h2>
                <div class="flex flex-wrap justify-center gap-8 lg:gap-16">
                    <img src="{{ asset('images/New folder (3)/1.png') }}" alt="ISO 27001" class="h-32 w-auto object-contain hover:scale-110 transition duration-300">
                    <img src="{{ asset('images/New folder (3)/2.png') }}" alt="ISO 9001" class="h-32 w-auto object-contain hover:scale-110 transition duration-300">
                    <img src="{{ asset('images/New folder (3)/3.png') }}" alt="ISO 20000-1" class="h-32 w-auto object-contain hover:scale-110 transition duration-300">
                    <img src="{{ asset('images/New folder (3)/4.png') }}" alt="ISO 29993" class="h-32 w-auto object-contain hover:scale-110 transition duration-300">
                </div>
            </div>

            <div class="flex justify-start mb-16 opacity-50 pl-4 lg:pl-0">
                <div class="grid grid-cols-6 gap-2">
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>

                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                    <div class="w-1.5 h-1.5 bg-brand-orange rounded-full"></div>
                </div>
            </div>

            <div class="text-center">
                <h2 class="text-3xl font-bold text-brand-blue mb-12">Our <span class="text-brand-orange">Collaborations</span></h2>
                <div class="flex flex-wrap justify-center items-center gap-12 lg:gap-20">
                    <img src="{{ asset('images/New folder (3)/50dd891ca0f40345fd24f9c660c5bc9e8e290885.png') }}" alt="NASSCOM" class="h-16 w-auto object-contain hover:scale-105 transition duration-300">
                    <img src="{{ asset('images/New folder (3)/7ce9cd56a50c1e8d4002341072e7f5c05de888e0.png') }}" alt="Skill India" class="h-16 w-auto object-contain hover:scale-105 transition duration-300">
                    <img src="{{ asset('images/New folder (3)/c2130dd3b3dd1abd15664bc978975566b2d5d8c6.png') }}" alt="Startup India" class="h-20 w-auto object-contain hover:scale-105 transition duration-300">
                    <img src="{{ asset('images/New folder (3)/f9a7a09cd3109c9942680eda73ba10166e986658.png') }}" alt="TiE Hyderabad" class="h-16 w-auto object-contain hover:scale-105 transition duration-300">
                </div>
            </div>

        </div>
    </section>

    <footer class="bg-brand-blue text-white pt-16 pb-8">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="text-white font-bold text-2xl flex items-center gap-1">
                            <i class="fa-solid fa-graduation-cap text-3xl"></i>
                            <div class="flex flex-col leading-none">
                                <span>EZY</span>
                                <span class="text-xs tracking-widest">SKILLS</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed mb-6">
                        EzySkills is a leading online learning platform that helps anyone learn business, software, technology and creative skills to achieve personal and professional goals.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand-orange transition">
                            <i class="fa-brands fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand-orange transition">
                            <i class="fa-brands fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand-orange transition">
                            <i class="fa-brands fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-brand-orange transition">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-6">Quick Links</h3>
                    <ul class="space-y-4 text-sm text-gray-300">
                        <li><a href="/" class="hover:text-brand-orange transition">Home</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">About Us</a></li>
                        <li><a href="{{ route('dashboard') }}" class="hover:text-brand-orange transition">All Courses</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">Contact Us</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">FAQ</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-6">Top Categories</h3>
                    <ul class="space-y-4 text-sm text-gray-300">
                        <li><a href="#" class="hover:text-brand-orange transition">Design</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">Development</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">Marketing</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">Business</a></li>
                        <li><a href="#" class="hover:text-brand-orange transition">Photography</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-6">Contact Us</h3>
                    <ul class="space-y-4 text-sm text-gray-300">
                        <li class="flex gap-3">
                            <i class="fa-solid fa-location-dot mt-1 text-brand-orange"></i>
                            <span>123 Learning Street, Education City, New York, NY 10001</span>
                        </li>
                        <li class="flex gap-3">
                            <i class="fa-solid fa-phone mt-1 text-brand-orange"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="flex gap-3">
                            <i class="fa-solid fa-envelope mt-1 text-brand-orange"></i>
                            <span>support@ezyskills.com</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-400">
                <p>&copy; {{ date('Y') }} EzySkills. All rights reserved.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-white transition">Privacy Policy</a>
                    <a href="#" class="hover:text-white transition">Terms of Service</a>
                    <a href="#" class="hover:text-white transition">Cookie Policy</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>