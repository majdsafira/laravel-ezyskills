@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
<div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center gap-12 min-h-[600px]">
    
    <div class="w-full md:w-5/12">
        <div class="bg-white p-8 rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100">
            <h2 class="text-3xl font-bold text-brand-blue mb-8 text-center">Create Account</h2>
            
            <form action="{{ route('signup.post') }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <input type="text" name="name" placeholder="Full Name" class="w-full px-4 py-3 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" required value="{{ old('name') }}">
                </div>

                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email Address" class="w-full px-4 py-3 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" required value="{{ old('email') }}">
                </div>
                
                <div class="mb-4">
                    <input type="password" name="password" placeholder="Password" class="w-full px-4 py-3 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition" required>
                </div>

                <div class="mb-6">
                    <div class="relative">
                        <select name="role" class="w-full px-4 py-3 rounded-lg bg-gray-50 border-gray-200 focus:bg-white focus:border-brand-orange focus:ring-0 transition appearance-none cursor-pointer text-gray-600" required>
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>I am a...</option>
                            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="flex items-center mb-6">
                     <label class="flex items-center text-sm text-gray-500 cursor-pointer">
                        <input type="checkbox" name="terms" class="mr-2 rounded text-brand-orange focus:ring-brand-orange" required>
                        I agree to the <a href="#" class="text-brand-orange hover:underline ml-1">Terms & Conditions</a>
                    </label>
                </div>

                <button type="submit" class="w-full bg-brand-blue text-white font-bold py-3 rounded-lg hover:bg-blue-900 transition mb-6">
                    Create Account
                </button>

                <div class="relative flex py-2 items-center mb-6">
                    <div class="flex-grow border-t border-gray-200"></div>
                    <span class="flex-shrink-0 mx-4 text-gray-400 text-sm">Or sign up with</span>
                    <div class="flex-grow border-t border-gray-200"></div>
                </div>

                <div class="flex gap-4 justify-center">
                    <button type="button" class="flex items-center justify-center w-full py-2 px-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 gap-2">
                        <i class="fa-brands fa-google text-red-500"></i> <span class="text-sm">Google</span>
                    </button>
                    <button type="button" class="flex items-center justify-center w-full py-2 px-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 gap-2">
                        <i class="fa-brands fa-facebook text-blue-600"></i> <span class="text-sm">Facebook</span>
                    </button>
                    <button type="button" class="flex items-center justify-center w-full py-2 px-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition text-gray-600 gap-2">
                        <i class="fa-brands fa-apple text-black"></i> <span class="text-sm">Apple</span>
                    </button>
                </div>
                
                <div class="mt-8 text-center text-sm text-gray-500">
                    Already have an account? <a href="{{ route('login') }}" class="text-brand-orange font-semibold hover:underline">Log in</a>
                </div>
            </form>
        </div>
    </div>

    <div class="w-full md:w-7/12 flex justify-center relative">
        <img src="https://img.freepik.com/free-vector/app-development-concept-illustration_114360-5164.jpg" alt="App Development Illustration" class="w-full max-w-lg object-contain">
        
        <div class="absolute top-10 right-10 text-brand-blue opacity-10">
            <i class="fa-regular fa-clock text-6xl"></i>
        </div>
    </div>

</div>
@endsection
