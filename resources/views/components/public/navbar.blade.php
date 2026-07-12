@props([
'villageSettings',
'logoUrl' => null,
])

@php
$villageName = $villageSettings->villageName();

$informasiMenu = [
['label' => 'Profil Desa', 'route' => 'informasi.profil', 'description' => 'Sejarah, visi, dan identitas desa'],
['label' => 'Struktur Pemerintahan', 'route' => 'informasi.struktur', 'description' => 'Perangkat desa dan tugas fungsi'],
['label' => 'Program Desa', 'route' => 'informasi.program', 'description' => 'Program pembangunan dan pemberdayaan'],
['label' => 'Pengumuman', 'route' => 'informasi.pengumuman', 'description' => 'Informasi resmi dari pemerintah desa'],
['label' => 'Agenda Kegiatan', 'route' => 'informasi.agenda', 'description' => 'Jadwal kegiatan dan acara desa'],
['label' => 'Data Penduduk', 'route' => 'informasi.penduduk', 'description' => 'Statistik kependudukan desa'],
];

$layananMenu = [
['label' => 'Layanan Surat', 'route' => 'layanan.surat', 'description' => 'Pengajuan surat keterangan dan administrasi'],
['label' => 'PPID Desa', 'route' => 'layanan.ppid', 'description' => 'Pejabat Pengelola Informasi dan Dokumentasi'],
['label' => 'JDIH Desa', 'route' => 'layanan.jdih', 'description' => 'Jaringan Dokumentasi dan Informasi Hukum'],
];

$lembagaMenu = [
['label' => 'RT / RW', 'route' => 'lembaga.rtrw', 'description' => 'Struktur organisasi tingkat RT dan RW'],
['label' => 'PKK', 'route' => 'lembaga.pkk', 'description' => 'Pemberdayaan Kesejahteraan Keluarga'],
['label' => 'Karang Taruna', 'route' => 'lembaga.karang-taruna', 'description' => 'Organisasi pemuda desa'],
['label' => 'Posyandu', 'route' => 'lembaga.posyandu', 'description' => 'Pos pelayanan terpadu kesehatan'],
['label' => 'LPM', 'route' => 'lembaga.lpm', 'description' => 'Lembaga Pemberdayaan Masyarakat'],
['label' => 'Satlinmas', 'route' => 'lembaga.satlinmas', 'description' => 'Satuan Perlindungan Masyarakat'],
];
@endphp

<header class="sticky top-0 z-50 w-full px-4 pt-4 lg:px-6">
    <nav
        class="mx-auto max-w-7xl rounded-2xl border border-emerald-100/80 bg-white/90 shadow-lg shadow-emerald-900/5 backdrop-blur-md"
        aria-label="Navigasi utama">
        <div class="flex items-center justify-between gap-4 px-4 py-3 lg:px-6">
            <a
                href="{{ route('home') }}"
                class="flex shrink-0 items-center gap-3 transition-opacity hover:opacity-90">
                @if ($logoUrl)
                <img
                    src="{{ $logoUrl }}"
                    alt="Logo {{ $villageName }}"
                    class="size-10">
                @else
                <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-emerald-700 text-sm font-bold text-white shadow-md shadow-emerald-600/30">
                    {{ strtoupper(substr($villageName, 5, 2)) }}
                </span>
                @endif
                <div class="hidden sm:block">
                    <!-- <p class="text-xs font-medium uppercase tracking-wider text-emerald-600">Portal Resmi</p> -->
                    <p class="text-base font-bold leading-tight text-emerald-900 lg:text-2xl">{{ $villageName }}</p>
                </div>
            </a>

            <div class="hidden items-center gap-1 lg:flex xl:gap-2">
                <a
                    href="{{ route('home') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-800 transition-colors hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-900' : '' }}">
                    Beranda
                </a>

                <div
                    class="public-navbar-dropdown relative"
                    data-public-navbar-dropdown
                    data-dropdown-open="false">
                    <button
                        type="button"
                        class="public-navbar-dropdown-toggle inline-flex items-center gap-x-1 rounded-lg px-3 py-2 text-sm font-medium text-emerald-800 transition-colors hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs('informasi.*') ? 'bg-emerald-50 text-emerald-900' : '' }}"
                        data-public-navbar-dropdown-toggle
                        aria-expanded="false"
                        aria-haspopup="true">
                        Informasi
                        <svg class="size-4 shrink-0 text-emerald-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        class="public-navbar-dropdown-menu absolute start-0 top-full z-50 mt-2 w-72 rounded-xl border border-emerald-100 bg-white p-2 shadow-xl shadow-emerald-900/10"
                        data-public-navbar-dropdown-menu
                        role="menu">
                        @foreach ($informasiMenu as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex flex-col rounded-lg px-3 py-2.5 transition-colors hover:bg-emerald-50"
                            role="menuitem">
                            <span class="text-sm font-semibold text-emerald-900">{{ $item['label'] }}</span>
                            <span class="text-xs text-gray-500">{{ $item['description'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div
                    class="public-navbar-dropdown relative"
                    data-public-navbar-dropdown
                    data-dropdown-open="false">
                    <button
                        type="button"
                        class="public-navbar-dropdown-toggle inline-flex items-center gap-x-1 rounded-lg px-3 py-2 text-sm font-medium text-emerald-800 transition-colors hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs('layanan.*') ? 'bg-emerald-50 text-emerald-900' : '' }}"
                        data-public-navbar-dropdown-toggle
                        aria-expanded="false"
                        aria-haspopup="true">
                        Layanan
                        <svg class="size-4 shrink-0 text-emerald-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        class="public-navbar-dropdown-menu absolute start-0 top-full z-50 mt-2 w-72 rounded-xl border border-emerald-100 bg-white p-2 shadow-xl shadow-emerald-900/10"
                        data-public-navbar-dropdown-menu
                        role="menu">
                        @foreach ($layananMenu as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex flex-col rounded-lg px-3 py-2.5 transition-colors hover:bg-emerald-50"
                            role="menuitem">
                            <span class="text-sm font-semibold text-emerald-900">{{ $item['label'] }}</span>
                            <span class="text-xs text-gray-500">{{ $item['description'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <div
                    class="public-navbar-dropdown relative"
                    data-public-navbar-dropdown
                    data-dropdown-open="false">
                    <button
                        type="button"
                        class="public-navbar-dropdown-toggle inline-flex items-center gap-x-1 rounded-lg px-3 py-2 text-sm font-medium text-emerald-800 transition-colors hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs('lembaga.*') ? 'bg-emerald-50 text-emerald-900' : '' }}"
                        data-public-navbar-dropdown-toggle
                        aria-expanded="false"
                        aria-haspopup="true">
                        Lembaga Desa
                        <svg class="size-4 shrink-0 text-emerald-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </button>
                    <div
                        class="public-navbar-dropdown-menu absolute start-0 top-full z-50 mt-2 w-72 rounded-xl border border-emerald-100 bg-white p-2 shadow-xl shadow-emerald-900/10"
                        data-public-navbar-dropdown-menu
                        role="menu">
                        @foreach ($lembagaMenu as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="flex flex-col rounded-lg px-3 py-2.5 transition-colors hover:bg-emerald-50"
                            role="menuitem">
                            <span class="text-sm font-semibold text-emerald-900">{{ $item['label'] }}</span>
                            <span class="text-xs text-gray-500">{{ $item['description'] }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>

                <a
                    href="{{ route('berita.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-800 transition-colors hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs('berita.*') ? 'bg-emerald-50 text-emerald-900' : '' }}">
                    Berita
                </a>

                <a
                    href="{{ route('galeri.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-emerald-800 transition-colors hover:bg-emerald-50 hover:text-emerald-900 {{ request()->routeIs('galeri.*') ? 'bg-emerald-50 text-emerald-900' : '' }}">
                    Galeri
                </a>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('kontak') }}"
                    class="inline-flex items-center gap-x-2 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 px-4 py-2.5 text-sm font-semibold text-amber-950 shadow-md shadow-amber-500/30 transition-all hover:from-amber-500 hover:to-amber-600 hover:shadow-lg hover:shadow-amber-500/40 focus:outline-hidden focus:ring-2 focus:ring-amber-300 focus:ring-offset-2">
                    <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                    <span class="hidden sm:inline">Kontak</span>
                </a>

                <button
                    type="button"
                    class="inline-flex size-10 items-center justify-center rounded-xl border border-emerald-200 text-emerald-700 transition-colors hover:bg-emerald-50 lg:hidden"
                    aria-expanded="false"
                    aria-controls="public-mobile-menu"
                    data-hs-collapse="#public-mobile-menu">
                    <span class="sr-only">Buka menu</span>
                    <svg class="size-5 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" x2="20" y1="12" y2="12" />
                        <line x1="4" x2="20" y1="6" y2="6" />
                        <line x1="4" x2="20" y1="18" y2="18" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="public-mobile-menu" class="hs-collapse hidden overflow-hidden border-t border-emerald-100 lg:hidden">
            <div class="space-y-1 px-4 py-4">
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-emerald-800 hover:bg-emerald-50">Beranda</a>

                <p class="px-3 pt-3 text-xs font-semibold uppercase tracking-wider text-emerald-500">Informasi</p>
                @foreach ($informasiMenu as $item)
                <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2 text-sm text-emerald-800 hover:bg-emerald-50">{{ $item['label'] }}</a>
                @endforeach

                <p class="px-3 pt-3 text-xs font-semibold uppercase tracking-wider text-emerald-500">Layanan</p>
                @foreach ($layananMenu as $item)
                <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2 text-sm text-emerald-800 hover:bg-emerald-50">{{ $item['label'] }}</a>
                @endforeach

                <p class="px-3 pt-3 text-xs font-semibold uppercase tracking-wider text-emerald-500">Lembaga Desa</p>
                @foreach ($lembagaMenu as $item)
                <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2 text-sm text-emerald-800 hover:bg-emerald-50">{{ $item['label'] }}</a>
                @endforeach

                <a href="{{ route('berita.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-emerald-800 hover:bg-emerald-50">Berita</a>
                <a href="{{ route('galeri.index') }}" class="block rounded-lg px-3 py-2.5 text-sm font-medium text-emerald-800 hover:bg-emerald-50">Galeri</a>
            </div>
        </div>
    </nav>
</header>