<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-2xl font-bold text-white mb-1">Verify Email</h2>
        <p class="text-gray-400 text-[13px] font-medium leading-relaxed">
            Check your inbox
        </p>
    </div>

    <div class="mb-8 text-xs font-medium text-gray-500 bg-gray-900/50 p-5 rounded-2xl border border-gray-800 leading-relaxed text-center">
        {{ __('Thanks for signing up! Please verify your email by clicking the link we just sent you.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-8 font-semibold text-xs text-green-400 bg-green-400/10 p-4 rounded-xl border border-green-400/20 text-center">
            {{ __('A new verification link has been sent.') }}
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div>
                <button type="submit" class="auth-button">
                    Resend Verification Email
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-4 text-[10px] font-bold text-gray-700 hover:text-gray-500 transition-colors uppercase tracking-[0.2em]">
                Log Out
            </button>
        </form>
    </div>
</x-guest-layout>
