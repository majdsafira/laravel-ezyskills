@extends('layouts.auth')

@section('title', 'Course Chat - ' . $course->title)

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto bg-brand-blue rounded-3xl overflow-hidden shadow-2xl flex flex-col h-[800px]">
        
        <div class="bg-white p-6 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ route('courses.show', $course) }}" class="text-gray-500 hover:text-brand-blue transition">
                    <i class="fa-solid fa-arrow-left text-xl"></i>
                </a>
                <div>
                    <h2 class="text-2xl font-bold text-brand-blue">{{ $course->title }}</h2>
                    <p class="text-sm text-gray-500">Course Chat Room</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-brand-blue font-bold">
                <i class="fa-solid fa-graduation-cap text-2xl"></i>
                <div class="flex flex-col leading-none">
                    <span>EZY</span>
                    <span class="text-[10px] tracking-widest">SKILLS</span>
                </div>
            </div>
        </div>

        <div id="chat-messages" class="flex-grow p-6 overflow-y-auto space-y-6 bg-brand-blue">
            
            <div class="flex flex-col space-y-2">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center flex-shrink-0 text-brand-blue font-bold text-xs shadow-md">
                        EZY
                    </div>
                    <div class="bg-white text-brand-blue p-4 rounded-r-2xl rounded-bl-2xl shadow-lg max-w-[80%]">
                        <p class="font-bold mb-1">Welcome, {{ Auth::user()->name }}.</p>
                        <p class="text-sm">This is the discussion room for {{ $course->title }}. Feel free to ask questions or discuss with your peers and teacher.</p>
                    </div>
                </div>
            </div>

            @foreach($messages as $message)
                @if($message->user_id === Auth::id())
                    <div class="flex flex-col items-end space-y-2">
                        <div class="bg-brand-orange text-white p-4 rounded-l-2xl rounded-br-2xl shadow-lg max-w-[80%]">
                            <p class="text-sm">{{ $message->content }}</p>
                        </div>
                        <span class="text-xs text-blue-200 mr-2">{{ $message->created_at->format('H:i') }}</span>
                    </div>
                @else
                    <div class="flex flex-col space-y-2">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center flex-shrink-0 text-brand-blue font-bold text-xs shadow-md uppercase">
                                {{ substr($message->user->name, 0, 2) }}
                            </div>
                            <div>
                                <div class="bg-white text-brand-blue p-4 rounded-r-2xl rounded-bl-2xl shadow-lg max-w-[80%]">
                                    <p class="text-xs font-bold text-gray-400 mb-1">{{ $message->user->name }}</p>
                                    <p class="text-sm">{{ $message->content }}</p>
                                </div>
                                <span class="text-xs text-blue-200 ml-2">{{ $message->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        <div class="bg-white p-4 border-t border-gray-100">
            <form id="chat-form" class="flex gap-4">
                <input type="text" id="message-input" class="flex-grow px-4 py-3 bg-gray-100 rounded-full border-none focus:ring-2 focus:ring-brand-orange transition" placeholder="Type your message..." required autocomplete="off">
                <button type="submit" class="w-12 h-12 bg-brand-orange text-white rounded-full flex items-center justify-center hover:bg-orange-600 transition shadow-md flex-shrink-0">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const chatMessages = document.getElementById('chat-messages');
    const chatForm = document.getElementById('chat-form');
    const messageInput = document.getElementById('message-input');
    const currentUserId = {{ Auth::id() }};
    const courseId = {{ $course->id }};

    chatMessages.scrollTop = chatMessages.scrollHeight;

    if (typeof Pusher !== 'undefined') {
        Pusher.logToConsole = true;
    }

    console.log(`Attempting to subscribe to chat.course.${courseId}`);
    
    if (window.Echo) {
        window.Echo.private(`chat.course.${courseId}`)
            .subscribed(() => {
                console.log('✅ Successfully subscribed to private channel!');
            })
            .listen('.MessageSent', (e) => {
                console.log('📩 New message received (.MessageSent):', e);
                if (e.user_id !== currentUserId) {
                    appendMessage(e, false);
                }
            })
            .listen('MessageSent', (e) => {
                console.log('📩 New message received (MessageSent):', e);
                if (e.user_id !== currentUserId) {
                    appendMessage(e, false);
                }
            })
            .listen('.App\\Events\\MessageSent', (e) => {
                console.log('📩 New message received (App\\Events\\MessageSent):', e);
                if (e.user_id !== currentUserId) {
                    appendMessage(e, false);
                }
            })
            .error((error) => {
                console.error('❌ Echo subscription error:', error);
                console.log('👉 Please check your browser console for 403 or 500 errors on /broadcasting/auth');
            });
    } else {
        console.error('❌ Laravel Echo is not initialized. Check your layout file.');
    }

    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const content = messageInput.value.trim();
        if (!content) return;

        const tempMessage = {
            content: content,
            created_at: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
        };
        appendMessage(tempMessage, true);
        
        const originalValue = messageInput.value;
        messageInput.value = '';

        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`{{ route('courses.chat.store', $course) }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ content: content })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
                messageInput.value = originalValue; 
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });

    function appendMessage(message, isMe) {
        const html = isMe ? `
            <div class="flex flex-col items-end space-y-2">
                <div class="bg-brand-orange text-white p-4 rounded-l-2xl rounded-br-2xl shadow-lg max-w-[80%]">
                    <p class="text-sm">${message.content}</p>
                </div>
                <span class="text-xs text-blue-200 mr-2">${message.created_at}</span>
            </div>
        ` : `
            <div class="flex flex-col space-y-2">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center flex-shrink-0 text-brand-blue font-bold text-xs shadow-md uppercase">
                        ${message.user_name ? message.user_name.substring(0, 2) : 'UK'}
                    </div>
                    <div>
                        <div class="bg-white text-brand-blue p-4 rounded-r-2xl rounded-bl-2xl shadow-lg max-w-[80%]">
                            ${message.user_name ? `<p class="text-xs font-bold text-gray-400 mb-1">${message.user_name}</p>` : ''}
                            <p class="text-sm">${message.content}</p>
                        </div>
                        <span class="text-xs text-blue-200 ml-2">${message.created_at}</span>
                    </div>
                </div>
            </div>
        `;

        const div = document.createElement('div');
        div.innerHTML = html; 
        
        chatMessages.appendChild(div); 
        while (div.firstChild) {
            chatMessages.appendChild(div.firstChild);
        }
        div.remove();
        
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
</script>
@endpush
@endsection
