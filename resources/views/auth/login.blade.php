<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-1">Sign In</h2>
        <p class="text-gray-400 text-[13px] font-medium">
            Welcome back to NanoGen
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus 
                       autocomplete="username"
                       class="auth-input"
                       placeholder="Email address" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="text-xs font-semibold text-rose-500" />
        </div>

        <!-- Password -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       class="auth-input"
                       placeholder="Password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-xs font-semibold text-rose-500" />
        </div>

        <div class="flex justify-end px-1">
            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-gray-500 hover:text-blue-400 transition-colors" href="{{ route('password.request') }}">
                    Forgot password?
                </a>
            @endif
        </div>

        <div class="pt-1">
            <button type="submit" class="auth-button">
                Sign In
            </button>
        </div>
        
        <div class="text-center pt-8">
            <a href="{{ route('register') }}" class="text-[13px] font-medium text-gray-400 hover:text-blue-400 transition-colors">
                New here? <span class="font-bold text-blue-400">Create account &rarr;</span>
            </a>
        </div>
    </form>
</x-guest-layout>
