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
    <title>{{ config('app.name', 'EzySkills') }} - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
</head>
<body class="bg-white font-sans text-gray-800 flex flex-col min-h-screen">
    @if(empty(env('PUSHER_APP_ID')) || empty(env('PUSHER_APP_KEY')) || empty(env('PUSHER_APP_SECRET')))
        <div class="bg-red-600 text-white text-center py-3 font-bold px-4">
            <i class="fa-solid fa-triangle-exclamation mr-2"></i>
            SETUP REQUIRED: Real-time notifications are disabled. Please add PUSHER_APP_ID, PUSHER_APP_KEY, and PUSHER_APP_SECRET to your .env file.
        </div>
    @endif

    <header class="bg-white py-4 shadow-sm">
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
                <a href="#" class="hover:text-brand-blue">Courses</a>
                <a href="#" class="hover:text-brand-blue">FAQ</a>
                <a href="#" class="hover:text-brand-blue">Contact</a>
                <a href="#" class="hover:text-brand-blue">About Us</a>
            </nav>

            <div class="flex items-center gap-4">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-6 py-2 border border-red-500 text-red-500 rounded hover:bg-red-50 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-6 py-2 border border-brand-orange text-brand-orange rounded hover:bg-orange-50 transition">Log In</a>
                    <a href="{{ route('signup') }}" class="px-6 py-2 bg-brand-orange text-white rounded hover:bg-orange-600 transition">Create Account</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-8">
        @if ($errors->any())
            <div class="max-w-4xl mx-auto mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('success'))
            <div class="max-w-4xl mx-auto mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-brand-blue text-white py-12">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <i class="fa-solid fa-graduation-cap text-2xl"></i>
                    <div class="flex flex-col leading-none font-bold">
                        <span>EZY</span>
                        <span class="text-[10px] tracking-widest">SKILLS</span>
                    </div>
                </div>
                <p class="text-gray-300 mb-6">
                    Let Us build your career together. Be the first person to transform yourself with our unique & world class corporate level trainings.
                </p>
                
                <div class="mb-2 font-semibold">Subscribe Our Newsletter</div>
                <div class="flex gap-2">
                    <input type="email" placeholder="Your Email Address" class="bg-blue-900 border-none text-white px-4 py-2 rounded w-full focus:outline-none focus:ring-1 focus:ring-brand-orange">
                    <button class="bg-brand-orange px-4 py-2 rounded text-white"><i class="fa-solid fa-chevron-right"></i></button>
                </div>
            </div>

            <div class="md:pl-12">
                <h4 class="text-brand-orange font-bold mb-4">Quick Links</h4>
                <ul class="space-y-2 text-gray-300">
                    <li><a href="#" class="hover:text-white">Home</a></li>
                    <li><a href="#" class="hover:text-white">Our Story</a></li>
                    <li><a href="#" class="hover:text-white">Best Courses</a></li>
                    <li><a href="#" class="hover:text-white">Your FAQ's</a></li>
                    <li><a href="#" class="hover:text-white">Cancellation & Refunds</a></li>
                    <li><a href="#" class="hover:text-white">Contact US</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-brand-orange font-bold mb-4">Contact Us</h4>
                <ul class="space-y-4 text-gray-300">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1"></i>
                        <span>Navakethan Complex, 6th Floor, Opp. Clock Tower, SD Road, Secunderabad, Telangana 500003</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope"></i>
                        <span>info@ezyskills.in</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone"></i>
                        <span>+91 9494449037<br>+91 9494449038</span>
                    </li>
                </ul>
                <div class="mt-6 flex gap-4 text-gray-400">
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" class="hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                </div>
            </div>
        </div>
        <div class="container mx-auto px-4 mt-8 pt-8 border-t border-blue-800 text-xs text-gray-400 flex justify-between">
             <div>Terms & Conditions</div>
             <div>Privacy Policy</div>
        </div>
    </footer>

    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/dist/echo.iife.js"></script>

    <script>
        @if (session('success'))
            const successMsg = "{{ session('success') }}";
            if (successMsg.includes('Enrollment requested')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Thanks for your interest',
                    text: 'We will get back to you soon',
                    confirmButtonColor: '#F97316',
                    confirmButtonText: 'Ok'
                });
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: successMsg,
                    confirmButtonColor: '#F97316'
                });
            }
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "{{ session('error') }}",
                confirmButtonColor: '#EF4444'
            });
        @endif

        window.Pusher = Pusher;

        window.Echo = new Echo({
            broadcaster: 'pusher',
            key: '{{ env("PUSHER_APP_KEY") }}',
            cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
            forceTLS: true
        });

        const userId = {{ Auth::id() ?? 'null' }};
        const userRole = '{{ Auth::user()->role ?? '' }}';

        if (userId) {
            if (userRole === 'teacher') {
                console.log(`Subscribing to teacher.${userId}`);
                window.Echo.private(`teacher.${userId}`)
                    .subscribed(() => {
                        console.log('✅ Successfully subscribed to teacher channel!');
                    })
                    .listen('.EnrollmentRequested', (e) => {
                        console.log('EnrollmentRequested received:', e);
                        handleEnrollmentRequest(e);
                    })
                    .listen('EnrollmentRequested', (e) => {
                        console.log('EnrollmentRequested received (no dot):', e);
                        handleEnrollmentRequest(e);
                    })
                    .error((error) => {
                        console.error('❌ Teacher subscription error:', error);
                    });
            } 
            else if (userRole === 'student') {
                console.log(`Subscribing to student.${userId}`);
                window.Echo.private(`student.${userId}`)
                    .subscribed(() => {
                        console.log('✅ Successfully subscribed to student channel!');
                    })
                    .listen('.EnrollmentApproved', (e) => {
                        console.log('EnrollmentApproved received:', e);
                        handleEnrollmentApproved(e);
                    })
                    .listen('EnrollmentApproved', (e) => {
                        console.log('EnrollmentApproved received (no dot):', e);
                        handleEnrollmentApproved(e);
                    })
                    .error((error) => {
                        console.error('❌ Student subscription error:', error);
                    });
            }
        }

        function handleEnrollmentRequest(e) {
            Swal.fire({
                title: 'Enrollment Request',
                html: `<strong>${e.student_name}</strong> requested to enroll in <br><strong>${e.course_title}</strong>`,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Approve',
                cancelButtonText: 'Reject',
                confirmButtonColor: '#10B981',
                cancelButtonColor: '#EF4444',
                showCloseButton: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    submitAction(`/courses/${e.course_id}/students/${e.student_id}/approve`);
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    submitAction(`/courses/${e.course_id}/students/${e.student_id}/reject`);
                }
            });
        }

        function handleEnrollmentApproved(e) {
            Swal.fire({
                title: 'Enrollment Approved!',
                text: e.message,
                icon: 'success',
                confirmButtonText: 'Go to Course',
                confirmButtonColor: '#3B82F6'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `/courses/${e.course_id}`;
                }
            });
        }

        function submitAction(url) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (response.ok) {
                    Swal.fire('Success', 'Action completed successfully', 'success')
                    .then(() => window.location.reload());
                } else {
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
