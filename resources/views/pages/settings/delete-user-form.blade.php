<?php

use Livewire\Component;

new class extends Component {}; ?>

<section class="mt-10 space-y-6">
    <div class="relative mb-5">
        <h3 class="text-lg font-semibold">{{ __('Delete account') }}</h3>
        <p class="text-sm text-zinc-600">{{ __('Delete your account and all of its resources') }}</p>
    </div>

    
        <x-admin.button variant="danger" onclick="window.dispatchEvent(new CustomEvent('open-modal', {detail: 'confirm-user-deletion'}))" data-test="delete-user-button">
            {{ __('Delete account') }}
        </x-admin.button>
    

    <livewire:pages::settings.delete-user-modal />
</section>
