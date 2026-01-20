<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-1">Confirm Access</h2>
        <p class="text-gray-400 text-[13px] font-medium leading-relaxed">
            Please confirm your password
        </p>
    </div>

    <div class="mb-8 text-xs font-medium text-gray-500 bg-gray-900/50 p-5 rounded-2xl border border-gray-800 leading-relaxed text-center">
        {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <!-- Password -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       class="auth-input"
                       placeholder="Enter password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="text-xs font-semibold text-rose-500" />
        </div>

        <div class="pt-1">
            <button type="submit" class="auth-button">
                Confirm
            </button>
        </div>
    </form>
</x-guest-layout>
