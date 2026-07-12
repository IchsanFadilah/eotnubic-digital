<?php

use App\Enums\OrganizationRole;
use App\Models\OrganizationMember;
use App\Models\VillagePotential;
use App\Services\VillageSettings;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
    #[Layout('layouts.public')]
    #[Title('Profil Desa')]
    class extends Component {
        public string $activeTab = 'informasi-umum';

        public string $activeGeoTab = 'luas';

        public string $potentialCategory = '';

        #[Computed]
        public function settings(): VillageSettings
        {
            return app(VillageSettings::class);
        }

        #[Computed]
        public function potentials()
        {
            return VillagePotential::query()
                ->published()
                ->when($this->potentialCategory, fn($q) => $q->where('category', $this->potentialCategory))
                ->orderBy('sort_order')
                ->get();
        }

        #[Computed]
        public function potentialCategories()
        {
            return [
                'Semua Potensi',
                'Sumber Daya Alam',
                'Peternakan',
                'Pertanian',
                'Pariwisata',
                'Industri/UMKM',
                'Budaya/Kesenian',
            ];
        }

        #[Computed]
        public function kepalaDesa()
        {
            return OrganizationMember::query()
                ->active()
                ->where('role', OrganizationRole::KepalaDesa)
                ->first();
        }
    }; ?>

<div>
    <x-public.page-header
        title="Profil Desa"
        subtitle="Mengenal lebih dekat identitas dan visi {{ $this->settings->villageName() }}"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Profil Desa']]" />

    <x-public.section variant="gradient" max-width="max-w-7xl">
        {{-- Tabs Navigation - Centered Eye-catching Pills --}}
        <div class="mb-8 flex justify-center">
            <div class="inline-flex items-center gap-1 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-emerald-100">
                <button
                    type="button"
                    wire:click="$set('activeTab', 'informasi-umum')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'informasi-umum' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-info-icon lucide-info size-5">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 16v-4" />
                        <path d="M12 8h.01" />
                    </svg>
                    Informasi Umum
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'visi-misi')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'visi-misi' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scan-eye-icon lucide-scan-eye size-5">
                        <path d="M3 7V5a2 2 0 0 1 2-2h2" />
                        <path d="M17 3h2a2 2 0 0 1 2 2v2" />
                        <path d="M21 17v2a2 2 0 0 1-2 2h-2" />
                        <path d="M7 21H5a2 2 0 0 1-2-2v-2" />
                        <circle cx="12" cy="12" r="1" />
                        <path d="M18.944 12.33a1 1 0 0 0 0-.66 7.5 7.5 0 0 0-13.888 0 1 1 0 0 0 0 .66 7.5 7.5 0 0 0 13.888 0" />
                    </svg>
                    Visi &amp; Misi
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'sejarah')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'sejarah' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock-check-icon lucide-clock-check size-5">
                        <path d="M12 6v6l4 2" />
                        <path d="M22 12a10 10 0 1 0-11 9.95" />
                        <path d="m22 16-5.5 5.5L14 19" />
                    </svg>
                    Sejarah Desa
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'potensi')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'potensi' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles-icon lucide-sparkles size-5">
                        <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z" />
                        <path d="M20 2v4" />
                        <path d="M22 4h-4" />
                        <circle cx="4" cy="20" r="2" />
                    </svg>
                    Potensi Desa
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'geografis')"
                    class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'geografis' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 0 1-1.161.886l-.143.048a1.107 1.107 0 0 0-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 0 1-1.652.928l-.679-.906a1.125 1.125 0 0 0-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 0 0-8.862 12.872M12.75 3.031a9 9 0 0 1 6.69 14.036m0 0-.177-.529A2.25 2.25 0 0 0 17.128 15H16.5l-.324-.324a1.453 1.453 0 0 0-2.328.377l-.036.073a1.586 1.586 0 0 1-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.073.438c.08.474.49.821.97.821.846 0 1.598.542 1.865 1.345l.215.643m5.276-3.67a9.012 9.012 0 0 1-5.276 3.67m0 0a9 9 0 0 1-10.275-4.835M15.75 9c0 .896-.393 1.7-1.016 2.25" />
                    </svg>
                    Geografis Desa
                </button>
            </div>
        </div>

        {{-- Tab Contents --}}
        @if ($activeTab === 'informasi-umum')
        <div class="prose prose-emerald max-w-none">
            <h2 class="text-emerald-900">Tentang Desa</h2>
            {!! $this->settings->get('profile_content', '<p>Profil desa belum tersedia.</p>') !!}
        </div>

        {{-- Logo Desa & Foto Desa - Attractive & Precise Layout --}}
        @php
        $logoPath = $this->settings->logo();
        $logoUrl = $logoPath ? Storage::disk('public')->url($logoPath) : null;
        $photoPath = $this->settings->villagePhoto();
        $photoUrl = $photoPath ? Storage::disk('public')->url($photoPath) : null;
        $villageName = $this->settings->villageName();
        @endphp

        <div class="mt-8">
            <div class="mb-3 flex items-center gap-2">
                <div class="h-px flex-1 bg-emerald-100"></div>
                <span class="text-xs font-semibold uppercase tracking-[2px] text-emerald-600">Identitas Visual Desa</span>
                <div class="h-px flex-1 bg-emerald-100"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- Logo Desa - Elegant Card --}}
                <div class="lg:col-span-4">
                    <div class="group relative overflow-hidden rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm transition hover:shadow-md h-full flex flex-col">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <div class="text-[10px] font-semibold tracking-[1.5px] text-emerald-600">LOGO RESMI</div>
                                <div class="text-sm font-bold text-emerald-900 mt-0.5">{{ $villageName }}</div>
                            </div>
                            <div class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-medium">OFFICIAL</div>
                        </div>

                        <div class="flex-1 flex items-center justify-center py-3">
                            @if ($logoUrl)
                            <div class="relative">
                                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-transparent rounded-full scale-110"></div>
                                <img
                                    src="{{ $logoUrl }}"
                                    alt="Logo Resmi {{ $villageName }}"
                                    class="relative h-36 w-36 object-contain drop-shadow-xl transition group-hover:scale-[1.02]">
                            </div>
                            @else
                            <div class="flex flex-col items-center justify-center h-36 w-36 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/60 text-center">
                                <svg class="h-8 w-8 text-emerald-300" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="mt-2 text-xs text-emerald-500 font-medium">Belum ada logo</p>
                            </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-emerald-100 mt-auto">
                            <p class="text-[11px] text-emerald-600 leading-snug">Digunakan di seluruh portal resmi dan dokumen pemerintahan desa.</p>
                        </div>
                    </div>
                </div>

                {{-- Foto Desa - Premium Visual Card --}}
                <div class="lg:col-span-8">
                    <div class="group overflow-hidden rounded-3xl border border-emerald-100 bg-white shadow-sm transition hover:shadow-lg">
                        <div class="relative aspect-video bg-emerald-900/5 overflow-hidden">
                            @if ($photoUrl)
                            <img
                                src="{{ $photoUrl }}"
                                alt="Foto Desa {{ $villageName }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                            <div class="absolute inset-0 bg-gradient-to-b from-black/5 via-transparent to-black/30"></div>
                            <div class="absolute bottom-0 left-0 right-0 p-4 text-white">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs uppercase tracking-[1px] font-semibold bg-white/20 backdrop-blur px-2.5 py-0.5 rounded">Foto Desa</span>
                                </div>
                                <div class="text-sm font-medium mt-0.5 drop-shadow">{{ $villageName }}</div>
                            </div>
                            @else
                            <div class="absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-br from-emerald-100 to-white">
                                <div class="text-center">
                                    <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-inner border border-emerald-100">
                                        <svg class="h-7 w-7 text-emerald-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="text-emerald-600 text-sm font-semibold">Foto Desa</div>
                                    <p class="text-emerald-500 text-xs mt-0.5">Unggah foto representatif desa di pengaturan admin</p>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="px-4 py-2.5 bg-white text-[11px] text-emerald-600 flex items-center justify-between border-t border-emerald-50">
                            <span class="font-medium">Representasi visual desa</span>
                            @if ($photoUrl)
                            <span class="text-emerald-400">•</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Informasi & Kontak --}}
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                <h3 class="mb-3 text-lg font-bold text-emerald-900">Informasi Desa</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Nama Desa</span> <span class="font-medium">{{ $villageName }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Kecamatan</span> <span class="font-medium">{{ $this->settings->get('kecamatan', 'Ciampea') }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Kabupaten</span> <span class="font-medium">{{ $this->settings->get('kabupaten', 'Bogor') }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Provinsi</span> <span class="font-medium">{{ $this->settings->get('provinsi', 'Jawa Barat') }}</span></div>
                </div>
            </div>
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                <h3 class="mb-3 text-lg font-bold text-emerald-900">Kontak &amp; Alamat</h3>
                <div class="space-y-2 text-sm">
                    @if ($this->settings->address())
                    <div><span class="text-gray-500">Alamat:</span> {{ $this->settings->address() }}</div>
                    @endif
                    @if ($this->settings->phone())
                    <div>Telepon: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $this->settings->phone()) }}" class="text-emerald-700 hover:underline">{{ $this->settings->phone() }}</a></div>
                    @endif
                    @if ($this->settings->email())
                    <div>Email: <a href="mailto:{{ $this->settings->email() }}" class="text-emerald-700 hover:underline">{{ $this->settings->email() }}</a></div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        @if ($activeTab === 'visi-misi')
        <div class="grid gap-6 md:grid-cols-2">
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-emerald-900">Visi</h3>
                <p class="mt-3 text-gray-700">{{ $this->settings->get('vision', 'Visi belum tersedia.') }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-emerald-900">Misi</h3>
                <div class="mt-3 whitespace-pre-line text-gray-700">{{ $this->settings->get('mission', 'Misi belum tersedia.') }}</div>
            </div>
        </div>
        @endif

        @if ($activeTab === 'sejarah')
        <div class="prose prose-emerald max-w-none">
            <h2 class="text-emerald-900">Sejarah Desa</h2>
            {!! $this->settings->get('sejarah', '<p>Sejarah desa belum tersedia.</p>') !!}
        </div>
        @endif

        @if ($activeTab === 'potensi')
        {{-- Potensi Desa content (image-matched design) --}}
        <div class="max-w-none mx-auto px-4 lg:px-6 py-2">
            {{-- Header matching image --}}
            <div class="flex items-center gap-2 mb-4">
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-sm font-semibold">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                    </svg>
                    <span>POTENSI DESA</span>
                </div>
            </div>

            {{-- Filter pills --}}
            <div class="mb-6 flex flex-wrap gap-2">
                @foreach ($this->potentialCategories as $cat)
                @php
                $isAll = $cat === 'Semua Potensi';
                $catValue = $isAll ? '' : $cat;
                $isActive = $this->potentialCategory === $catValue;
                @endphp
                <button
                    type="button"
                    wire:click="$set('potentialCategory', '{{ $catValue }}')"
                    class="inline-flex items-center gap-2 px-4 py-1.5 text-sm font-medium transition rounded-full {{ $isActive ? 'bg-emerald-600 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' }}">
                    @php
                    $ficon = match($cat) {
                    'Semua Potensi' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>',
                    'Sumber Daya Alam' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-droplets-icon lucide-droplets size-4">
                        <path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z" />
                        <path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97" />
                    </svg>',
                    'Peternakan' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-egg-icon lucide-egg size-4">
                        <path d="M12 2C8 2 4 8 4 14a8 8 0 0 0 16 0c0-6-4-12-8-12" />
                    </svg>',
                    'Pertanian' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-land-plot-icon lucide-land-plot size-4">
                        <path d="m12 8 6-3-6-3v10" />
                        <path d="m8 11.99-5.5 3.14a1 1 0 0 0 0 1.74l8.5 4.86a2 2 0 0 0 2 0l8.5-4.86a1 1 0 0 0 0-1.74L16 12" />
                        <path d="m6.49 12.85 11.02 6.3" />
                        <path d="M17.51 12.85 6.5 19.15" />
                    </svg>',
                    'Pariwisata' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-parasol-icon lucide-parasol size-4">
                        <path d="M12.5 11.134 18.196 21" />
                        <path d="M20.425 5.299a10 10 0 0 0-16.941 9.78c.183.563.843.774 1.355.478L20.16 6.711c.512-.296.66-.973.264-1.413" />
                        <path d="M21 21H3" />
                    </svg>',
                    'Industri/UMKM' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-factory-icon lucide-factory size-4">
                        <path d="M12 16h.01" />
                        <path d="M16 16h.01" />
                        <path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.5a.5.5 0 0 0-.769-.422l-4.462 2.844A.5.5 0 0 1 15 10.5v-2a.5.5 0 0 0-.769-.422L9.77 10.922A.5.5 0 0 1 9 10.5V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z" />
                        <path d="M8 16h.01" />
                    </svg>',
                    'Budaya/Kesenian' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-drama-icon lucide-drama size-4">
                        <path d="M10 11h.01" />
                        <path d="M14 6h.01" />
                        <path d="M18 6h.01" />
                        <path d="M6.5 13.1h.01" />
                        <path d="M22 5c0 9-4 12-6 12s-6-3-6-12c0-2 2-3 6-3s6 1 6 3" />
                        <path d="M17.4 9.9c-.8.8-2 .8-2.8 0" />
                        <path d="M10.1 7.1C9 7.2 7.7 7.7 6 8.6c-3.5 2-4.7 3.9-3.7 5.6 4.5 7.8 9.5 8.4 11.2 7.4.9-.5 1.9-2.1 1.9-4.7" />
                        <path d="M9.1 16.5c.3-1.1 1.4-1.7 2.4-1.4" />
                    </svg>',
                    default => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4" />
                    </svg>',
                    };
                    @endphp
                    {!! $ficon !!}
                    <span>{{ $cat }}</span>
                </button>
                @endforeach
            </div>

            {{-- Cards --}}
            @if ($this->potentials->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($this->potentials as $potential)
                @php
                $accent = match($potential->category) {
                'Sumber Daya Alam' => ['border' => 'border-l-blue-500', 'badge' => 'bg-blue-100 text-blue-700', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-droplets-icon lucide-droplets size-6">
                    <path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z" />
                    <path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97" />
                </svg>'],
                'Peternakan' => ['border' => 'border-l-orange-500', 'badge' => 'bg-orange-100 text-orange-700', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-egg-icon lucide-egg size-6">
                    <path d="M12 2C8 2 4 8 4 14a8 8 0 0 0 16 0c0-6-4-12-8-12" />
                </svg>'],
                'Pertanian' => ['border' => 'border-l-green-500', 'badge' => 'bg-green-100 text-green-700', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-land-plot-icon lucide-land-plot size-6">
                    <path d="m12 8 6-3-6-3v10" />
                    <path d="m8 11.99-5.5 3.14a1 1 0 0 0 0 1.74l8.5 4.86a2 2 0 0 0 2 0l8.5-4.86a1 1 0 0 0 0-1.74L16 12" />
                    <path d="m6.49 12.85 11.02 6.3" />
                    <path d="M17.51 12.85 6.5 19.15" />
                </svg>'],
                'Pariwisata' => ['border' => 'border-l-teal-500', 'badge' => 'bg-teal-100 text-teal-700', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-parasol-icon lucide-parasol size-6">
                    <path d="M12.5 11.134 18.196 21" />
                    <path d="M20.425 5.299a10 10 0 0 0-16.941 9.78c.183.563.843.774 1.355.478L20.16 6.711c.512-.296.66-.973.264-1.413" />
                    <path d="M21 21H3" />
                </svg>'],
                'Industri/UMKM' => ['border' => 'border-l-gray-500', 'badge' => 'bg-gray-100 text-gray-700', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-factory-icon lucide-factory size-4">
                    <path d="M12 16h.01" />
                    <path d="M16 16h.01" />
                    <path d="M3 19a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V8.5a.5.5 0 0 0-.769-.422l-4.462 2.844A.5.5 0 0 1 15 10.5v-2a.5.5 0 0 0-.769-.422L9.77 10.922A.5.5 0 0 1 9 10.5V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2z" />
                    <path d="M8 16h.01" />
                </svg>'],
                'Budaya/Kesenian' => ['border' => 'border-l-rose-500', 'badge' => 'bg-rose-100 text-rose-700', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-drama-icon lucide-drama size-6">
                    <path d="M10 11h.01" />
                    <path d="M14 6h.01" />
                    <path d="M18 6h.01" />
                    <path d="M6.5 13.1h.01" />
                    <path d="M22 5c0 9-4 12-6 12s-6-3-6-12c0-2 2-3 6-3s6 1 6 3" />
                    <path d="M17.4 9.9c-.8.8-2 .8-2.8 0" />
                    <path d="M10.1 7.1C9 7.2 7.7 7.7 6 8.6c-3.5 2-4.7 3.9-3.7 5.6 4.5 7.8 9.5 8.4 11.2 7.4.9-.5 1.9-2.1 1.9-4.7" />
                    <path d="M9.1 16.5c.3-1.1 1.4-1.7 2.4-1.4" />
                </svg>'],
                default => ['border' => 'border-l-emerald-500', 'badge' => 'bg-emerald-100 text-emerald-700', 'icon' => '<svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4" />
                </svg>'],
                };
                @endphp
                <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden {{ $accent['border'] }} border-l-4">
                    <div class="p-4">
                        <div class="flex items-center gap-2 mb-3">
                            <div class="text-emerald-700">
                                {!! $accent['icon'] !!}
                            </div>
                            <h3 class="font-semibold text-gray-900">{{ $potential->title }}</h3>
                        </div>

                        <div class="mb-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $accent['badge'] }}">
                                {{ $potential->category }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 mb-3">{{ $potential->description }}</p>

                        @if ($potential->location)
                        <div class="flex items-center gap-1 text-xs text-gray-500">
                            <svg class="h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314-11.314z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ $potential->location }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-center text-gray-500 py-8">Belum ada potensi desa yang ditampilkan.</p>
            @endif
        </div>
        @endif

        @if ($activeTab === 'geografis')
        @php
        $luasWilayah = $this->settings->get('luas_wilayah', '');
        $batasUtara = $this->settings->get('batas_utara', '');
        $batasSelatan = $this->settings->get('batas_selatan', '');
        $batasBarat = $this->settings->get('batas_barat', '');
        $batasTimur = $this->settings->get('batas_timur', '');
        $geoContent = $this->settings->get('geografis', '');
        $mapEmbed = $this->settings->get('map_embed', '');
        @endphp

        <div class="space-y-8">
            {{-- Deskripsi Geografis --}}
            @if ($geoContent)
            <div class="prose prose-emerald max-w-none">
                <h2 class="text-emerald-900">Geografis Desa</h2>
                {!! $geoContent !!}
            </div>
            @endif

            {{-- Card Utama dengan Dua Tab: Informasi Wilayah & Batas Wilayah --}}
            <div class="rounded-3xl border border-emerald-100 bg-white shadow-sm overflow-hidden">
                {{-- Inner Tabs - Centered & Eye-catching --}}
                <div class="flex justify-center px-4 pt-5 pb-2 border-b border-emerald-100 bg-emerald-50/40">
                    <div class="inline-flex items-center gap-1 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-emerald-100">
                        <button
                            type="button"
                            wire:click="$set('activeGeoTab', 'luas')"
                            class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeGeoTab === 'luas' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pinned-icon lucide-map-pinned size-5">
                                <path d="M18 8c0 3.613-3.869 7.429-5.393 8.795a1 1 0 0 1-1.214 0C9.87 15.429 6 11.613 6 8a6 6 0 0 1 12 0" />
                                <circle cx="12" cy="8" r="2" />
                                <path d="M8.714 14h-3.71a1 1 0 0 0-.948.683l-2.004 6A1 1 0 0 0 3 22h18a1 1 0 0 0 .948-1.316l-2-6a1 1 0 0 0-.949-.684h-3.712" />
                            </svg>
                            Informasi Wilayah
                        </button>
                        <button
                            type="button"
                            wire:click="$set('activeGeoTab', 'batas')"
                            class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold rounded-xl transition-all {{ $activeGeoTab === 'batas' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-signpost-icon lucide-signpost size-6">
                                <path d="M12 13v8" />
                                <path d="M12 3v3" />
                                <path d="M2.354 10.354a1.207 1.207 0 0 1 0-1.708l2.06-2.06A2 2 0 0 1 5.828 6h12.344a2 2 0 0 1 1.414.586l2.06 2.06a1.207 1.207 0 0 1 0 1.708l-2.06 2.06a2 2 0 0 1-1.414.586H5.828a2 2 0 0 1-1.414-.586z" />
                            </svg>
                            Batas Wilayah
                        </button>
                    </div>
                </div>

                {{-- Tab Content --}}
                <div class="p-6">
                    @if ($activeGeoTab === 'luas')
                    {{-- Informasi Wilayah: Luas Wilayah --}}
                    <div class="max-w-md mx-auto text-center">
                        <div class="inline-flex items-center gap-2 text-emerald-600 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-move-icon lucide-move">
                                <path d="M12 2v20" />
                                <path d="m15 19-3 3-3-3" />
                                <path d="m19 9 3 3-3 3" />
                                <path d="M2 12h20" />
                                <path d="m5 9-3 3 3 3" />
                                <path d="m9 5 3-3 3 3" />
                            </svg>
                            <span class="uppercase text-xs font-semibold tracking-widest">Luas Wilayah</span>
                        </div>

                        <div class="mt-1 text-[3.25rem] leading-none font-extrabold tracking-tighter text-emerald-900">
                            {{ $luasWilayah ?: '—' }}
                        </div>

                        <p class="mt-3 text-sm text-gray-600">
                            Total luas wilayah administratif Desa yang mencakup seluruh kawasan permukiman, pertanian, dan fasilitas umum.
                        </p>

                        <div class="mt-5 inline-flex items-center gap-2 text-xs px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 font-medium">
                            Data Resmi Pemerintah Desa
                        </div>
                    </div>
                    @else
                    {{-- Batas Wilayah --}}
                    <div>
                        <div class="text-center mb-5">
                            <div class="inline-flex items-center gap-2 text-emerald-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-minus-icon lucide-map-minus size-6">
                                    <path d="m11 19-1.106-.552a2 2 0 0 0-1.788 0l-3.659 1.83A1 1 0 0 1 3 19.381V6.618a1 1 0 0 1 .553-.894l4.553-2.277a2 2 0 0 1 1.788 0l4.212 2.106a2 2 0 0 0 1.788 0l3.659-1.83A1 1 0 0 1 21 4.619V14" />
                                    <path d="M15 5.764V14" />
                                    <path d="M21 18h-6" />
                                    <path d="M9 3.236v15" />
                                </svg>
                                <span class="uppercase text-xs font-semibold tracking-widest">Perbatasan Desa</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- Utara --}}
                            <div class="flex items-start gap-4 rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-to-line-icon lucide-arrow-up-to-line">
                                        <path d="M5 3h14" />
                                        <path d="m18 13-6-6-6 6" />
                                        <path d="M12 7v14" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Utara</div>
                                    <div class="mt-0.5 text-sm font-medium text-emerald-900 leading-snug">{{ $batasUtara ?: '—' }}</div>
                                </div>
                            </div>

                            {{-- Selatan --}}
                            <div class="flex items-start gap-4 rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down-to-line-icon lucide-arrow-down-to-line">
                                        <path d="M12 17V3" />
                                        <path d="m6 11 6 6 6-6" />
                                        <path d="M19 21H5" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Selatan</div>
                                    <div class="mt-0.5 text-sm font-medium text-emerald-900 leading-snug">{{ $batasSelatan ?: '—' }}</div>
                                </div>
                            </div>

                            {{-- Barat --}}
                            <div class="flex items-start gap-4 rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left-to-line-icon lucide-arrow-left-to-line">
                                        <path d="M3 19V5" />
                                        <path d="m13 6-6 6 6 6" />
                                        <path d="M7 12h14" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Barat</div>
                                    <div class="mt-0.5 text-sm font-medium text-emerald-900 leading-snug">{{ $batasBarat ?: '—' }}</div>
                                </div>
                            </div>

                            {{-- Timur --}}
                            <div class="flex items-start gap-4 rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
                                <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right-to-line-icon lucide-arrow-right-to-line">
                                        <path d="M17 12H3" />
                                        <path d="m11 18 6-6-6-6" />
                                        <path d="M21 5v14" />
                                    </svg>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Timur</div>
                                    <div class="mt-0.5 text-sm font-medium text-emerald-900 leading-snug">{{ $batasTimur ?: '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Peta Embed --}}
            @if ($mapEmbed)
            <div>
                <div class="flex items-center gap-2 mb-3 px-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 text-emerald-600">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>

                    <div class="text-xs uppercase tracking-widest font-semibold text-emerald-600">Peta Lokasi</div>
                    <div class="h-px flex-1 bg-emerald-100"></div>
                </div>
                <div class="overflow-hidden rounded-3xl border border-emerald-100 shadow-sm">
                    {!! $mapEmbed !!}
                </div>
            </div>
            @endif
        </div>
        @endif
    </x-public.section>

</div>