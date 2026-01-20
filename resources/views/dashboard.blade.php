<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Dashboard - NanoGen</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
    <style>
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active{
            -webkit-box-shadow: 0 0 0 30px #1f2937 inset !important;
            -webkit-text-fill-color: white !important;
        }
        *:focus {
            outline: none !important;
            box-shadow: none !important;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 10px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #4b5563;
        }
    </style>
    <body class="bg-transparent text-white min-h-screen flex flex-col font-['Inter']">
        <x-dynamic-background />
        
        <!-- Header -->
        <header class="flex justify-between items-center p-6 bg-gray-900/50 backdrop-blur-md sticky top-0 z-50 border-b border-gray-800">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 hover:bg-gray-800 rounded-lg md:hidden transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <a href="/" class="group">
                    <span class="text-2xl font-bold tracking-tight bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                        NanoGen
                    </span>
                </a>
            </div>
            <nav class="flex gap-6 items-center">
                <span class="text-gray-400 font-medium hidden sm:inline">Hi, {{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="font-semibold text-gray-400 hover:text-red-400 transition-colors uppercase tracking-wider text-xs">Log out</button>
                </form>
            </nav>
        </header>

        <div class="flex flex-1 overflow-hidden pointer-events-none">
            <!-- Sidebar -->
            <aside id="sidebar" class="w-72 bg-gray-900/40 backdrop-blur-xl border-r border-gray-800 flex flex-col fixed md:relative h-full transition-transform duration-300 -translate-x-full md:translate-x-0 z-40 pointer-events-auto">
                <div class="p-4 border-b border-gray-800">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 w-full p-3 bg-gray-800 hover:bg-gray-750 text-white rounded-xl border border-gray-700 transition shadow-lg group">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 text-blue-400 group-hover:scale-110 transition-transform">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="font-medium">New Post</span>
                    </a>
                </div>
                
                <div class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-4">
                    <div class="space-y-1">
                        <p class="px-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest mb-2">Past Activity</p>
                        @if(isset($pastPosts) && $pastPosts->count() > 0)
                            @foreach($pastPosts as $pastPost)
                                <div class="flex items-center group relative gap-1 px-1">
                                    <a href="{{ route('posts.show', $pastPost) }}" class="flex-1 flex flex-col gap-0.5 px-3 py-2.5 hover:bg-gray-800/80 rounded-xl transition-all border border-transparent hover:border-gray-700 min-w-0">
                                        <span class="text-sm font-medium text-gray-300 group-hover:text-white truncate">{{ $pastPost->topic }}</span>
                                        <span class="text-[10px] text-gray-500 truncate">{{ $pastPost->created_at->diffForHumans() }}</span>
                                    </a>
                                    <form action="{{ route('posts.destroy', $pastPost) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this activity?')" class="opacity-0 group-hover:opacity-100 transition-opacity">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-gray-500 hover:text-red-400 hover:bg-red-400/10 rounded-lg transition-colors" title="Delete activity">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        @else
                            <div class="px-3 py-4 text-center">
                                <p class="text-sm text-gray-500 italic">No posts yet.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-4 border-t border-gray-800 bg-gray-900">
                    <div class="flex items-center gap-3 px-3">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-xs font-bold shadow-lg">
                            {{ Auth::user()->initials() }}
                        </div>
                        <div class="flex flex-col truncate">
                            <span class="text-xs font-semibold truncate">{{ Auth::user()->name }}</span>
                            <span class="text-[10px] text-gray-500 truncate">Pro Account</span>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Main Content Container -->
            <main class="flex-1 overflow-y-auto bg-transparent pointer-events-auto">
                <div class="min-h-full flex flex-col items-center justify-center px-4 py-12 w-full max-w-4xl mx-auto text-center space-y-8">
                    
                    <div class="space-y-4 animate-fade-in-up">
                        <h1 class="text-5xl md:text-6xl font-semibold tracking-tight">
                            <span class="bg-clip-text text-transparent bg-gradient-to-r from-blue-400 via-purple-500 to-red-400">
                                Welcome back
                            </span>
                        </h1>
                        <p class="text-gray-400 text-xl md:text-2xl">{{ $randomMessage ?? 'What will you create today?' }}</p>
                    </div>

                    <!-- Suggestion Chips -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 w-full max-w-2xl text-left text-sm hidden md:grid opacity-80">
                        @if(!empty($randomSuggestions))
                            @foreach($randomSuggestions as $suggestion)
                                <button onclick="setTopic('{{ addslashes($suggestion) }}')" class="bg-gray-800/50 hover:bg-gray-800 p-4 rounded-xl border border-gray-700 hover:border-gray-600 transition truncate text-left" title="{{ $suggestion }}">
                                    {{ $suggestion }}
                                </button>
                            @endforeach
                        @else
                            <button onclick="setTopic('The Future of AI in Healthcare')" class="bg-gray-800/50 hover:bg-gray-800 p-4 rounded-xl border border-gray-700 hover:border-gray-600 transition truncate text-left">
                                The Future of AI in Healthcare
                            </button>
                            <button onclick="setTopic('Sustainable Living Tips')" class="bg-gray-800/50 hover:bg-gray-800 p-4 rounded-xl border border-gray-700 hover:border-gray-600 transition truncate text-left">
                                Sustainable Living Tips
                            </button>
                            <button onclick="setTopic('Top 10 Travel Destinations')" class="bg-gray-800/50 hover:bg-gray-800 p-4 rounded-xl border border-gray-700 hover:border-gray-600 transition truncate text-left">
                                Top 10 Travel Destinations
                            </button>
                        @endif
                    </div>

                    <!-- Input Form -->
                    <div class="w-full max-w-2xl relative group">
                        <form action="{{ route('generate') }}" method="POST" enctype="multipart/form-data" class="relative">
                            @csrf
                            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl blur opacity-25 group-hover:opacity-40 transition"></div>
                            <div class="relative bg-gray-800 rounded-2xl flex items-center p-2 shadow-2xl border border-gray-700 focus-within:border-gray-600">
                                <div class="flex items-center pl-3">
                                    <label for="file-upload" class="p-2.5 text-gray-400 hover:text-white cursor-pointer transition-colors" title="Upload file">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                        </svg>
                                        <input id="file-upload" name="uploaded_file" type="file" class="hidden" onchange="handleFileSelect(this)">
                                    </label>
                                </div>
                                <input 
                                    type="text" 
                                    name="topic" 
                                    id="topic-input"
                                    autocomplete="off"
                                    placeholder="Message NanoGen..." 
                                    class="w-full bg-transparent text-white placeholder-gray-500 px-4 py-3 outline-none border-none ring-0 focus:outline-none focus:ring-0 focus:ring-offset-0 text-lg"
                                    required
                                >
                                <div class="flex items-center gap-2 pr-1">
                                    <button type="button" onclick="toggleChat()" class="p-2.5 bg-gray-700 text-gray-300 rounded-xl hover:bg-gray-600 hover:text-white transition-all duration-300 group/chat" title="Chat with NanoGen">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                        </svg>
                                    </button>
                                    <button type="submit" class="p-2.5 bg-gradient-to-br from-blue-500 to-purple-600 text-white rounded-xl hover:scale-105 hover:shadow-[0_0_15px_rgba(59,130,246,0.4)] transition-all duration-300 group/btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 group-hover/btn:translate-x-0.5 group-hover/btn:-translate-y-0.5 transition-transform">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </form>
                        <div id="file-preview" class="hidden mt-2 flex items-center gap-2 px-4 py-2 bg-gray-800/50 border border-gray-700 rounded-xl text-xs text-gray-400 w-max mx-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                            <span id="file-name"></span>
                            <button type="button" onclick="clearFile()" class="hover:text-red-400 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="text-xs text-center text-gray-500 mt-4">
                            NanoGen can make mistakes. Consider checking important information.
                        </div>
                    </div>

                    <footer class="p-6 text-center text-gray-600 text-sm mt-auto">
                        &copy; {{ date('Y') }} NanoGen AI. All rights reserved.
                    </footer>
                </div>
            </main>
        </div>

        <!-- Side Chat Panel -->
        <div id="chat-panel" class="fixed inset-y-0 right-0 w-full md:w-96 bg-gray-900 border-l border-gray-800 shadow-2xl transform translate-x-full transition-transform duration-300 z-50 flex flex-col">
            <div class="p-4 border-b border-gray-800 flex justify-between items-center bg-gray-800/50">
                <div class="flex items-center gap-3">
                    <span class="text-lg font-bold tracking-tight bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">NanoGen AI</span>
                </div>
                <button onclick="toggleChat()" class="text-gray-400 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4">
                <div class="bg-gray-800 rounded-2xl p-3 inline-block max-w-[85%] text-sm">
                    Hello! I'm NanoGen. Ask me anything about your writing or just chat!
                </div>
            </div>

            <div class="p-4 border-t border-gray-800 bg-gray-800/30">
                <form id="chat-form" class="flex gap-2">
                    @csrf
                    <input 
                        type="text" 
                        id="chat-input" 
                        placeholder="Say something..." 
                        class="flex-1 bg-gray-800 border-none rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none"
                        autocomplete="off"
                    >
                    <button type="submit" class="p-2 bg-blue-600 rounded-xl hover:bg-blue-500 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <footer class="p-6 text-center text-gray-600 text-sm">
            &copy; {{ date('Y') }} NanoGen AI. All rights reserved.
        </footer>

        <script>
            function setTopic(topic) {
                document.getElementById('topic-input').value = topic;
            }

            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                sidebar.classList.toggle('-translate-x-full');
            }

            function handleFileSelect(input) {
                const preview = document.getElementById('file-preview');
                const fileName = document.getElementById('file-name');
                if (input.files && input.files[0]) {
                    preview.classList.remove('hidden');
                    fileName.textContent = input.files[0].name;
                } else {
                    preview.classList.add('hidden');
                    fileName.textContent = '';
                }
            }

            function clearFile() {
                const input = document.getElementById('file-upload');
                input.value = '';
                handleFileSelect(input);
            }

            function toggleChat() {
                const panel = document.getElementById('chat-panel');
                panel.classList.toggle('translate-x-full');
            }

            const chatForm = document.getElementById('chat-form');
            const chatMessages = document.getElementById('chat-messages');
            const chatInput = document.getElementById('chat-input');

            chatForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const text = chatInput.value.trim();
                if (!text) return;

                // User message
                appendMessage(text, 'user');
                chatInput.value = '';

                // Bot loading
                const loadingId = 'loading-' + Date.now();
                appendMessage('...', 'bot', loadingId);

                try {
                    const response = await fetch('{{ route("chat") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: text })
                    });

                    const data = await response.json();
                    document.getElementById(loadingId).innerText = data.reply || data.error;
                } catch (err) {
                    document.getElementById(loadingId).innerText = 'Error: Could not connect to AI.';
                }
                
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });

            function appendMessage(text, side, id = null) {
                const div = document.createElement('div');
                div.className = side === 'user' 
                    ? 'bg-blue-600 rounded-2xl p-3 ml-auto max-w-[85%] text-sm' 
                    : 'bg-gray-800 rounded-2xl p-3 inline-block max-w-[85%] text-sm';
                if (id) div.id = id;
                div.innerText = text;
                chatMessages.appendChild(div);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        </script>
    </body>
</html>