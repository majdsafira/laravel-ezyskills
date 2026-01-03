<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($courses as $course)
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 flex flex-col h-full hover:shadow-md transition">
            <div class="h-32 bg-brand-blue flex items-center justify-center relative">
                 @if($course->image)
                    <img src="{{ asset($course->image) }}" alt="{{ $course->title }}" class="h-16 w-16 object-contain bg-white rounded-lg p-2 shadow-sm">
                 @else
                    <div class="h-16 w-16 bg-white rounded-lg flex items-center justify-center text-brand-blue text-2xl shadow-sm">
                        <i class="fa-solid fa-code"></i>
                    </div>
                 @endif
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
            <p>No courses available yet.</p>
        </div>
    @endforelse
</div>

<div class="mt-8 flex justify-center">
    {{ $courses->links() }}
</div>
