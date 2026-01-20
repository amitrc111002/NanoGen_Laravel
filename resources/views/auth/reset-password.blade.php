<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-1">New Password</h2>
        <p class="text-gray-400 text-[13px] font-medium leading-relaxed">
            Create a secure password
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="space-y-1.5">
            <div class="relative group">
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}" 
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
                       autocomplete="new-password"
                       class="auth-input"
                       placeholder="New password" />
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
                Update Password
            </button>
        </div>
    </form>
</x-guest-layout>
