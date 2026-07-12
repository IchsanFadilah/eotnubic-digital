<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <nav class="flex flex-col gap-1 text-sm" aria-label="{{ __('Settings') }}">
            <a href="{{ route('profile.edit') }}" wire:navigate class="px-3 py-1.5 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-950/30 {{ request()->routeIs('profile.edit') ? 'bg-emerald-100 text-emerald-800 font-medium dark:bg-emerald-950/60' : 'text-emerald-700 dark:text-emerald-300' }}">Profile</a>
            <a href="{{ route('security.edit') }}" wire:navigate class="px-3 py-1.5 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-950/30 {{ request()->routeIs('security.edit') ? 'bg-emerald-100 text-emerald-800 font-medium dark:bg-emerald-950/60' : 'text-emerald-700 dark:text-emerald-300' }}">Security</a>
            <a href="{{ route('appearance.edit') }}" wire:navigate class="px-3 py-1.5 rounded-lg hover:bg-emerald-50 dark:hover:bg-emerald-950/30 {{ request()->routeIs('appearance.edit') ? 'bg-emerald-100 text-emerald-800 font-medium dark:bg-emerald-950/60' : 'text-emerald-700 dark:text-emerald-300' }}">Appearance</a>
        </nav>
    </div>

    <div class="md:hidden my-4 border-b border-emerald-100 dark:border-emerald-900/30"></div>

    <div class="flex-1 self-stretch max-md:pt-6">
        <h2 class="text-xl font-semibold text-emerald-900 dark:text-emerald-100">{{ $heading ?? '' }}</h2>
        <p class="text-sm text-emerald-700 dark:text-emerald-300 mt-0.5">{{ $subheading ?? '' }}</p>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
