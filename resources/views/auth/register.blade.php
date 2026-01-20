<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-1">Create Account</h2>
        <p class="text-gray-400 text-[13px] font-medium">
            Join the NanoGen AI revolution
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="name" 
                       type="text" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       autofocus 
                       autocomplete="name"
                       class="auth-input"
                       placeholder="Full name" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="text-xs font-semibold text-rose-500" />
        </div>

        <!-- Email Address -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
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
                       autocomplete="new-password"
                       class="auth-input"
                       placeholder="Password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-xs font-semibold text-rose-500" />
        </div>

        <!-- Confirm Password -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="password_confirmation" 
                       type="password" 
                       name="password_confirmation" 
                       required 
                       autocomplete="new-password"
                       class="auth-input"
                       placeholder="Confirm password" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="text-xs font-semibold text-rose-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="auth-button">
                Sign Up
            </button>
        </div>

        <div class="text-center pt-8">
            <a href="{{ route('login') }}" class="text-[13px] font-medium text-gray-400 hover:text-blue-400 transition-colors">
                Already have an account? <span class="font-bold text-blue-400">Sign in &rarr;</span>
            </a>
        </div>
    </form>
</x-guest-layout>
