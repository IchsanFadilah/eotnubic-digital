@props([
'title' => null,
])

@php
$pageTitle = filled($title) ? $title : 'Admin';
$villageName = $villageSettings->villageName() ?? 'Desa Cibuntu';
$logoPath = $villageSettings->logo();
$logoUrl = $logoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) : null;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - {{ $villageName }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles
</head>

<body class="min-h-screen bg-zinc-50 text-zinc-900 antialiased">
    <div class="lg:flex lg:h-screen">
        <!-- Flux Sidebar -->
        <flux:sidebar sticky collapsible="mobile" class="flex flex-col border-e border-emerald-700 bg-gradient-to-b from-emerald-800 to-emerald-950 text-white lg:w-64 lg:shrink-0">
            <flux:sidebar.header class="border-b border-white/10 pb-3">
                <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center ms-4 gap-3">
                    @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ $villageName }}" class="size-9 rounded-xl object-cover ring-1 ring-white/30">
                    @else
                    <div class="flex size-9 items-center justify-center rounded-2xl bg-white text-sm font-bold text-emerald-800 shadow-sm">
                        DC
                    </div>
                    @endif
                    <div class="min-w-0">
                        <div class="text-sm font-semibold tracking-tighter text-white">Admin Panel</div>
                        <div class="text-[10px] font-medium text-emerald-200 truncate">{{ $villageName }}</div>
                    </div>
                </a>
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav class="flex-1 overflow-y-auto space-y-0.5 px-2 pt-1 pb-3 text-white">
                <!-- Ringkasan -->
                <flux:sidebar.group :heading="__('Ringkasan')" class="grid" heading-class="text-emerald-200">
                    <flux:sidebar.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate class="text-white hover:text-white">
                        Dashboard
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings')" :current="request()->routeIs('admin.settings')" wire:navigate class="text-white hover:text-white">
                        Pengaturan
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <!-- Informasi Desa -->
                <flux:sidebar.group :heading="__('Informasi Desa')" heading-class="text-emerald-200">
                    <flux:sidebar.item icon="users" :href="route('admin.organization')" :current="request()->routeIs('admin.organization')" wire:navigate class="text-white hover:text-white">
                        Struktur Organisasi
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="clipboard-document-list" :href="route('admin.programs')" :current="request()->routeIs('admin.programs')" wire:navigate class="text-white hover:text-white">
                        Program Desa
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="flag" :href="route('admin.goals')" :current="request()->routeIs('admin.goals')" wire:navigate class="text-white hover:text-white">
                        Tujuan Kerja
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="sparkles" :href="route('admin.potensi')" :current="request()->routeIs('admin.potensi')" wire:navigate class="text-white hover:text-white">
                        Potensi Desa
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="megaphone" :href="route('admin.announcements')" :current="request()->routeIs('admin.announcements')" wire:navigate class="text-white hover:text-white">
                        Pengumuman
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="calendar" :href="route('admin.agenda')" :current="request()->routeIs('admin.agenda')" wire:navigate class="text-white hover:text-white">
                        Agenda & Kalender
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chart-bar" :href="route('admin.population')" :current="request()->routeIs('admin.population')" wire:navigate class="text-white hover:text-white">
                        Data Penduduk
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="newspaper" :href="route('admin.news')" :current="request()->routeIs('admin.news')" wire:navigate class="text-white hover:text-white">
                        Berita
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <!-- Layanan Publik -->
                <flux:sidebar.group :heading="__('Layanan Publik')" heading-class="text-emerald-200">
                    <flux:sidebar.item icon="document-text" :href="route('admin.letters')" :current="request()->routeIs('admin.letters')" wire:navigate class="text-white hover:text-white">
                        Permohonan Surat
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="document" :href="route('admin.ppid')" :current="request()->routeIs('admin.ppid')" wire:navigate class="text-white hover:text-white">
                        PPID
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="scale" :href="route('admin.jdih')" :current="request()->routeIs('admin.jdih')" wire:navigate class="text-white hover:text-white">
                        JDIH
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <!-- Lembaga & Wilayah -->
                <flux:sidebar.group :heading="__('Lembaga & Wilayah')" heading-class="text-emerald-200">
                    <flux:sidebar.item icon="user-group" :href="route('admin.lembaga.pkk')" :current="request()->routeIs('admin.lembaga.pkk')" wire:navigate class="text-white hover:text-white">
                        PKK
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="users" :href="route('admin.lembaga.karang-taruna')" :current="request()->routeIs('admin.lembaga.karang-taruna')" wire:navigate class="text-white hover:text-white">
                        Karang Taruna
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="heart" :href="route('admin.lembaga.posyandu')" :current="request()->routeIs('admin.lembaga.posyandu')" wire:navigate class="text-white hover:text-white">
                        Posyandu
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="building-office" :href="route('admin.lembaga.lpm')" :current="request()->routeIs('admin.lembaga.lpm')" wire:navigate class="text-white hover:text-white">
                        LPM
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="shield-check" :href="route('admin.lembaga.satlinmas')" :current="request()->routeIs('admin.lembaga.satlinmas')" wire:navigate class="text-white hover:text-white">
                        Satlinmas
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="home-modern" :href="route('admin.rtrw')" :current="request()->routeIs('admin.rtrw')" wire:navigate class="text-white hover:text-white">
                        RT / RW
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <!-- Media & Kontak -->
                <flux:sidebar.group :heading="__('Media & Kontak')" heading-class="text-emerald-200">
                    <flux:sidebar.item icon="photo" :href="route('admin.gallery')" :current="request()->routeIs('admin.gallery')" wire:navigate class="text-white hover:text-white">
                        Galeri
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="photo" :href="route('admin.carousel')" :current="request()->routeIs('admin.carousel')" wire:navigate class="text-white hover:text-white">
                        Carousel Hero
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chat-bubble-left-right" :href="route('admin.contacts')" :current="request()->routeIs('admin.contacts')" wire:navigate class="text-white hover:text-white">
                        Pesan Kontak
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <!-- Account Info - Sticky Bottom -->
            <div class="sticky bottom-0 z-10 mt-auto border-t border-emerald-700 bg-emerald-950/80 p-3 backdrop-blur-sm">
                <flux:dropdown position="top" align="start" class="w-full">
                    <button type="button" class="flex w-full items-center gap-2.5 rounded-xl px-2.5 py-2 text-left transition hover:bg-white/10">
                        <div class="size-8 shrink-0 rounded-full bg-gradient-to-br from-emerald-500 to-green-500 flex items-center justify-center text-white text-xs font-semibold ring-2 ring-white/30">
                            {{ auth()->user()->initials() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-emerald-200 truncate">{{ auth()->user()->email }}</div>
                        </div>
                        <flux:icon name="chevron-up-down" class="size-3.5 text-emerald-200" />
                    </button>

                    <flux:menu class="min-w-[200px]">
                        <div class="px-2 py-1.5 text-xs text-emerald-200">Akun Administrator</div>
                        <flux:menu.separator />
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full text-red-400">
                                Keluar dari Admin
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </div>
        </flux:sidebar>

        <!-- Content -->
        <div class="flex-1 flex flex-col min-w-0 lg:h-screen">
            <!-- Mobile Header -->
            <flux:header class="lg:hidden border-b border-emerald-100 bg-white dark:border-emerald-900/30 dark:bg-zinc-900">
                <flux:sidebar.toggle icon="bars-2" inset="left" class="lg:hidden text-emerald-600" />
                <div class="font-semibold text-emerald-800 dark:text-emerald-100 truncate">{{ $pageTitle }}</div>
                <flux:spacer />
                <flux:dropdown position="bottom" align="end">
                    <flux:profile :initials="auth()->user()->initials()" />
                    <flux:menu>
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full text-red-600">
                                Keluar
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            </flux:header>

            <!-- Main Content -->
            <flux:main class="flex-1 bg-zinc-50 dark:bg-zinc-950 overflow-auto">
                <!-- Desktop Header -->
                <div class="hidden lg:flex items-center justify-between border-b border-emerald-100 bg-white/70 backdrop-blur px-6 py-4 dark:border-emerald-900/30 dark:bg-zinc-900/70">
                    <div>
                        <h1 class="text-xl font-semibold tracking-tight text-emerald-900 dark:text-emerald-100">{{ $pageTitle }}</h1>
                    </div>
                    <div class="flex items-center gap-2">
                        <flux:button variant="ghost" size="sm" icon="arrow-top-right-on-square" :href="route('home')" wire:navigate>
                            Lihat Situs
                        </flux:button>
                    </div>
                </div>

                <div class="p-4 lg:p-6">
                    {{ $slot }}
                </div>
            </flux:main>
        </div>
    </div>

    @fluxScripts
    @livewireScripts
</body>

</html>