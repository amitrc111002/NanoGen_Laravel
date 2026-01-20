<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-1">Recovery</h2>
        <p class="text-gray-400 text-[13px] font-medium leading-relaxed">
            Trouble signing in?
        </p>
    </div>

    <div class="mb-8 text-xs font-medium text-gray-500 bg-gray-900/50 p-5 rounded-2xl border border-gray-800 leading-relaxed text-center">
        {{ __('Enter your email and we\'ll send you a recovery link.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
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
                       class="auth-input"
                       placeholder="Email address" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="text-xs font-semibold text-rose-500" />
        </div>

        <div class="pt-1">
            <button type="submit" class="auth-button">
                Send Recovery Link
            </button>
        </div>

        <div class="text-center pt-8">
            <a href="{{ route('login') }}" class="inline-block text-[13px] font-semibold text-gray-600 hover:text-blue-400 transition-colors">
                &larr; Back to sign in
            </a>
        </div>
    </form>
</x-guest-layout>
