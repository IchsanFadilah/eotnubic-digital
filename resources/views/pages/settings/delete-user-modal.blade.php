<?php

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component {
    use PasswordValidationRules;

    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<x-admin.modal id="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
    <form method="POST" wire:submit="deleteUser" class="space-y-6">
        <div>
            <h3 class="text-lg font-semibold">{{ __('Are you sure you want to delete your account?') }}</h3>

            <p class="text-sm text-zinc-600 dark:text-zinc-400 mt-1">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>
        </div>

        <x-admin.input wire:model="password" label="{{ __('Password') }}" type="password" />

        <div class="flex justify-end space-x-2 rtl:space-x-reverse">
            
                <button type="button" class="preline-btn preline-btn-ghost" data-hs-overlay-close>{{ __('Cancel') }}</button>
            

            <button type="submit" data-test="confirm-delete-user-button" class="preline-btn preline-btn-danger">
                {{ __('Delete account') }}
            </button>
        </div>
    </form>
</x-admin.modal>
