<x-layouts::auth :title="__('Email verification')">
    <div class="mt-4 flex flex-col gap-6">
        
            {{ __('Please verify your email address by clicking on the link we just emailed to you.') }}
        

        @if (session('status') == 'verification-link-sent')
            
                {{ __('A new verification link has been sent to the email address you provided during registration.') }}
            
        @endif

        <div class="flex flex-col items-center justify-between space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit" variant="primary" class="w-full" class="preline-btn preline-btn-primary">
                    {{ __('Resend verification email') }}
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button variant="ghost" type="submit" class="text-sm cursor-pointer" data-test="logout-button" class="preline-btn preline-btn-primary">
                    {{ __('Log out') }}
                </button>
            </form>
        </div>
    </div>
</x-layouts::auth>
