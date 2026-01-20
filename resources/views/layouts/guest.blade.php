<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'NanoGen') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Inter', sans-serif !important;
                background-color: #030712;
                background-image: 
                    radial-gradient(circle at 0% 0%, rgba(59, 130, 246, 0.05) 0%, transparent 40%),
                    radial-gradient(circle at 100% 100%, rgba(139, 92, 246, 0.05) 0%, transparent 40%);
                color: #f8fafc;
                margin: 0;
                overflow-x: hidden;
            }
            .glass-card {
                background: rgba(17, 24, 39, 0.75) !important;
                backdrop-filter: blur(24px) !important;
                border: 1px solid rgba(255, 255, 255, 0.08) !important;
                box-shadow: 0 40px 120px -20px rgba(0, 0, 0, 0.7) !important;
                border-radius: 2rem !important;
            }
            
            /* Match Search Bar Style exactly */
            .auth-input {
                width: 100% !important;
                background-color: rgba(31, 41, 55, 0.8) !important; /* bg-gray-800/80 */
                border: 1px solid rgba(55, 65, 81, 0.5) !important; /* border-gray-700/50 */
                color: #ffffff !important;
                padding: 0.875rem 0.875rem 0.875rem 1.25rem !important;
                border-radius: 1rem !important;
                transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
                outline: none !important;
                font-family: 'Inter', sans-serif !important;
                font-weight: 500 !important;
                font-size: 0.95rem !important;
                box-shadow: none !important;
            }
            .auth-input:focus {
                border-color: rgba(107, 114, 128, 0.5) !important; /* Slightly brighter border like search bar */
                background-color: rgba(31, 41, 55, 1) !important;
                box-shadow: none !important;
                outline: none !important;
            }
            
            /* Autofill fix - prevent turning white */
            input:-webkit-autofill,
            input:-webkit-autofill:hover, 
            input:-webkit-autofill:focus, 
            input:-webkit-autofill:active {
                -webkit-box-shadow: 0 0 0 40px #1f2937 inset !important;
                -webkit-text-fill-color: white !important;
                transition: background-color 5000s ease-in-out 0s;
            }

            .auth-button {
                width: 100% !important;
                background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%) !important;
                color: #ffffff !important;
                font-weight: 700 !important;
                font-size: 1rem !important;
                padding: 1rem !important;
                border-radius: 1rem !important;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
                border: none !important;
                box-shadow: 0 4px 15px -2px rgba(37, 99, 235, 0.3) !important;
                cursor: pointer;
            }
            .auth-button:hover {
                transform: translateY(-1px);
                box-shadow: 0 12px 20px -5px rgba(37, 99, 235, 0.4);
                filter: brightness(1.1);
            }
            .nanogen-text {
                font-weight: 700;
                letter-spacing: -0.04em;
                background: linear-gradient(to right, #60a5fa, #a855f7);
                -webkit-background-clip: text;
                background-clip: text;
                color: transparent;
            }
            .animate-fade-in {
                animation: fadeIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            }
            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(15px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="antialiased selection:bg-blue-500/30">
        <x-dynamic-background />
        <div class="min-h-screen flex items-center justify-center p-4">
            <!-- Increased width to 400px to allow for field padding/gap -->
            <div class="w-[400px] max-w-[calc(100%-1.5rem)] glass-card px-10 py-12 animate-fade-in relative overflow-hidden">
                <!-- Branding Header -->
                <div class="text-center mb-8">
                    <a href="/" class="inline-block group">
                        <span class="text-4xl nanogen-text transform group-hover:scale-105 transition-transform duration-500 block">
                            NanoGen
                        </span>
                    </a>
                </div>

                <!-- Form Content -->
                <div class="space-y-1">
                    {{ $slot }}
                </div>

                <!-- Footer -->
                <div class="mt-10 text-center border-t border-gray-800/50 pt-8">
                    <p class="text-[10px] font-bold text-gray-800 uppercase tracking-[0.2em]">
                        &copy; {{ date('Y') }} NanoGen AI Labs
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>
