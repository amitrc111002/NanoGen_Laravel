<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $topic }} - NanoGen</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tailwindcss.com"></script>
        <style>
            .blog-content h1 { color: #ffffff; font-size: 2.5rem; font-weight: 800; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #374151; line-height: 1.2; }
            @media (min-width: 768px) { .blog-content h1 { font-size: 3.5rem; } }
            .blog-content h2 { color: #60a5fa; margin-top: 2.5rem; margin-bottom: 1rem; font-weight: 700; font-size: 2rem; border-bottom: 1px solid #374151; padding-bottom: 0.5rem; }
            .blog-content h3 { color: #93c5fd; margin-top: 2rem; margin-bottom: 0.75rem; font-weight: 600; font-size: 1.5rem; }
            .blog-content p { margin-bottom: 1.5rem; line-height: 1.8; color: #d1d5db; font-size: 1.125rem; }
            .blog-content ul { margin-bottom: 1.5rem; list-style-type: disc; padding-left: 1.5rem; color: #d1d5db; }
            .blog-content li { margin-bottom: 0.5rem; }
            .blog-content hr { border-color: #374151; margin: 3rem 0; }
            .clearfix::after { content: ""; clear: both; display: table; }
            .animate-fade-in { animation: fadeIn 0.8s ease-out forwards; }
            @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        </style>
    </head>
    <body class="bg-transparent text-white min-h-screen flex flex-col font-['Inter']">
        <x-dynamic-background />
        
        <!-- Header -->
        <header class="flex justify-between items-center p-6 border-b border-gray-800">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                NanoGen
            </a>
            <nav class="flex gap-4 text-sm font-medium items-center">
                <a href="{{ route('dashboard') }}" class="hover:text-blue-400 transition">New Post</a>
                <form action="{{ isset($post_id) ? route('posts.download', $post_id) : route('download.pdf') }}" method="POST" target="_blank" class="inline">
                    @csrf
                    @if(!isset($post_id))
                        <input type="hidden" name="topic" value="{{ $topic }}">
                        <input type="hidden" name="content" value="{{ $content }}">
                    @endif
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-full text-xs transition flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        Download PDF
                    </button>
                </form>
                @auth
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hover:text-red-400 transition">Log out</button>
                    </form>
                @endauth
            </nav>
        </header>

        <div class="py-12 bg-transparent min-h-screen">
            <div class="max-w-4xl mx-auto px-6 lg:px-8">
                <a href="{{ route('dashboard') }}" class="text-blue-400 hover:text-blue-300 font-semibold mb-8 inline-block transition">← Back to Dashboard</a>

                <div class="bg-gray-800/80 backdrop-blur-lg rounded-2xl shadow-2xl p-8 md:p-12 border border-gray-700">
                    <article class="blog-content max-w-none clearfix">
                        {!! $content !!}
                    </article>
                </div>
            </div>
        </div>

        <footer class="p-6 text-center text-gray-600 text-sm">
            &copy; {{ date('Y') }} NanoGen AI. All rights reserved.
        </footer>
    </body>
</html>