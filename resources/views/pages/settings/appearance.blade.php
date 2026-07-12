<?php

use Livewire\Component;
use Livewire\Attributes\Title;

new #[Title('Appearance settings')] class extends Component {
    //
}; ?>

<section class="w-full">
    @include('partials.settings-heading')

    <h2 class="sr-only">{{ __('Appearance settings') }}</h2>

    <x-pages::settings.layout :heading="__('Appearance')" :subheading="__('Update the appearance settings for your account')">
        <div x-data="{ appearance: localStorage.getItem('appearance') || 'system' }"
             x-init="appearance === 'dark' ? document.documentElement.classList.add('dark') : (appearance === 'light' ? document.documentElement.classList.remove('dark') : null); $watch('appearance', val => { localStorage.setItem('appearance', val); if (val === 'dark') document.documentElement.classList.add('dark'); else if (val === 'light') document.documentElement.classList.remove('dark'); else { document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches); } })"
             class="flex gap-1 p-1 bg-zinc-100 dark:bg-zinc-800 rounded-xl w-fit">
            
            <button type="button" 
                    @click="appearance = 'light'"
                    :class="appearance === 'light' ? 'bg-white shadow text-emerald-700 dark:bg-zinc-700 dark:text-white' : 'text-zinc-600 dark:text-zinc-400 hover:bg-white/60 dark:hover:bg-zinc-700/60'"
                    class="px-4 py-1.5 text-sm font-medium rounded-lg flex items-center gap-2 transition-all">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                Light
            </button>

            <button type="button" 
                    @click="appearance = 'dark'"
                    :class="appearance === 'dark' ? 'bg-white shadow text-emerald-700 dark:bg-zinc-700 dark:text-white' : 'text-zinc-600 dark:text-zinc-400 hover:bg-white/60 dark:hover:bg-zinc-700/60'"
                    class="px-4 py-1.5 text-sm font-medium rounded-lg flex items-center gap-2 transition-all">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                Dark
            </button>

            <button type="button" 
                    @click="appearance = 'system'"
                    :class="appearance === 'system' ? 'bg-white shadow text-emerald-700 dark:bg-zinc-700 dark:text-white' : 'text-zinc-600 dark:text-zinc-400 hover:bg-white/60 dark:hover:bg-zinc-700/60'"
                    class="px-4 py-1.5 text-sm font-medium rounded-lg flex items-center gap-2 transition-all">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                System
            </button>
        </div>
    </x-pages::settings.layout>
</section>
