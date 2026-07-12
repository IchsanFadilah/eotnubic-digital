<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav class="flex-1 overflow-y-auto">
                <flux:sidebar.group :heading="__('Ringkasan')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('admin.dashboard')" :current="request()->routeIs('admin.dashboard')" wire:navigate>
                        Dashboard
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Pengaturan')" class="grid">
                    <flux:sidebar.item icon="cog-6-tooth" :href="route('admin.settings')" :current="request()->routeIs('admin.settings')" wire:navigate>
                        Pengaturan Umum
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Informasi Desa')">
                    <flux:sidebar.item icon="users" :href="route('admin.organization')" :current="request()->routeIs('admin.organization')" wire:navigate>
                        Struktur Organisasi
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="clipboard-document-list" :href="route('admin.programs')" :current="request()->routeIs('admin.programs')" wire:navigate>
                        Program Desa
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="megaphone" :href="route('admin.announcements')" :current="request()->routeIs('admin.announcements')" wire:navigate>
                        Pengumuman
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="calendar" :href="route('admin.agenda')" :current="request()->routeIs('admin.agenda')" wire:navigate>
                        Agenda &amp; Kalender
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chart-bar" :href="route('admin.population')" :current="request()->routeIs('admin.population')" wire:navigate>
                        Data Penduduk
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Layanan Publik')">
                    <flux:sidebar.item icon="document-text" :href="route('admin.letters')" :current="request()->routeIs('admin.letters')" wire:navigate>
                        Permohonan Surat
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="document" :href="route('admin.ppid')" :current="request()->routeIs('admin.ppid')" wire:navigate>
                        PPID
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="scale" :href="route('admin.jdih')" :current="request()->routeIs('admin.jdih')" wire:navigate>
                        JDIH
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Lembaga Desa')">
                    <flux:sidebar.item icon="building-office" :href="route('admin.lembaga.pkk')" :current="request()->routeIs('admin.lembaga.pkk')" wire:navigate>
                        PKK
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="building-office" :href="route('admin.lembaga.karang-taruna')" :current="request()->routeIs('admin.lembaga.karang-taruna')" wire:navigate>
                        Karang Taruna
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="building-office" :href="route('admin.lembaga.posyandu')" :current="request()->routeIs('admin.lembaga.posyandu')" wire:navigate>
                        Posyandu
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="building-office" :href="route('admin.lembaga.lpm')" :current="request()->routeIs('admin.lembaga.lpm')" wire:navigate>
                        LPM
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="building-office" :href="route('admin.lembaga.satlinmas')" :current="request()->routeIs('admin.lembaga.satlinmas')" wire:navigate>
                        Satlinmas
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="home-modern" :href="route('admin.rtrw')" :current="request()->routeIs('admin.rtrw')" wire:navigate>
                        RT / RW
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group :heading="__('Konten Publik')">
                    <flux:sidebar.item icon="newspaper" :href="route('admin.news')" :current="request()->routeIs('admin.news')" wire:navigate>
                        Berita
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="photo" :href="route('admin.gallery')" :current="request()->routeIs('admin.gallery')" wire:navigate>
                        Galeri
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="chat-bubble-left-right" :href="route('admin.contacts')" :current="request()->routeIs('admin.contacts')" wire:navigate>
                        Pesan Kontak
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="photo" :href="route('admin.carousel')" :current="request()->routeIs('admin.carousel')" wire:navigate>
                        Carousel Hero
                    </flux:sidebar.item>
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="folder-git-2" href="https://github.com/laravel/livewire-starter-kit" target="_blank">
                    {{ __('Repository') }}
                </flux:sidebar.item>

                <flux:sidebar.item icon="book-open-text" href="https://laravel.com/docs/starter-kits#livewire" target="_blank">
                    {{ __('Documentation') }}
                </flux:sidebar.item>
            </flux:sidebar.nav>

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        <!-- Toast area -->
        <!-- Flux scripts removed -->
    </body>
</html>
