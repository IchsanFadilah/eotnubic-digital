<div class="hs-dropdown relative inline-flex" data-test="sidebar-menu-button">
    <button type="button" class="hs-dropdown-toggle inline-flex items-center gap-x-2 text-sm font-medium text-emerald-700 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300" aria-expanded="false">
        <div class="size-8 rounded-full bg-emerald-600 flex items-center justify-center text-white text-xs font-bold">
            {{ auth()->user()->initials() }}
        </div>
        <span class="hidden xl:inline text-emerald-800 dark:text-emerald-200 font-medium truncate max-w-[120px]">{{ auth()->user()->name }}</span>
        <svg class="size-3.5 text-emerald-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" /></svg>
    </button>

    <div class="hs-dropdown-menu transition-[opacity,margin] duration hs-dropdown-open:opacity-100 opacity-0 hidden min-w-56 bg-white shadow-lg rounded-xl p-1 mt-2 border border-emerald-100 dark:bg-zinc-900 dark:border-emerald-800 z-50" role="menu">
        <div class="px-3 py-2 border-b border-emerald-100 dark:border-emerald-900/30">
            <div class="font-medium text-sm truncate text-emerald-900 dark:text-white">{{ auth()->user()->name }}</div>
            <div class="text-xs text-emerald-600/80 dark:text-emerald-400 truncate">{{ auth()->user()->email }}</div>
        </div>

        <div class="py-1">
            <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center gap-x-2 px-3 py-1.5 text-sm rounded-lg text-emerald-700 hover:bg-emerald-50 dark:text-emerald-300 dark:hover:bg-emerald-950/40">
                Pengaturan
            </a>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full text-left flex items-center gap-x-2 px-3 py-1.5 text-sm rounded-lg text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30" data-test="logout-button">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>
