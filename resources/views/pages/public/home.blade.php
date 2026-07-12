<?php

use App\Models\Announcement;
use App\Models\CarouselSlide;
use App\Models\NewsArticle;
use App\Models\PopulationStatistic;
use App\Models\VillageGoal;
use App\Services\VillageSettings;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
    #[Layout('layouts.public')]
    #[Title('Beranda')]
    class extends Component {
        #[Computed]
        public function slides()
        {
            return CarouselSlide::query()->active()->orderBy('sort_order')->get();
        }

        #[Computed]
        public function statistics()
        {
            return PopulationStatistic::query()
                ->whereIn('label', ['Jumlah Penduduk', 'Kepala Keluarga', 'Luas Wilayah'])
                ->orderBy('sort_order')
                ->get();
        }

        #[Computed]
        public function announcements()
        {
            return Announcement::query()->published()->latest('published_at')->limit(3)->get();
        }

        #[Computed]
        public function articles()
        {
            return NewsArticle::query()->published()->latest('published_at')->limit(3)->get();
        }

        #[Computed]
        public function villageName(): string
        {
            return app(VillageSettings::class)->villageName();
        }

        #[Computed]
        public function kepalaDesa()
        {
            return \App\Models\OrganizationMember::query()
                ->active()
                ->where('role', \App\Enums\OrganizationRole::KepalaDesa)
                ->first();
        }

        public string $activeTab = 'sambutan';

        public string $activeTujuanTab = 'prioritas';

        #[Computed]
        public function prioritasGoals()
        {
            return VillageGoal::query()
                ->published()
                ->where('is_priority', true)
                ->orderBy('sort_order')
                ->get();
        }

        #[Computed]
        public function biasaGoals()
        {
            return VillageGoal::query()
                ->published()
                ->where('is_priority', false)
                ->orderBy('sort_order')
                ->get();
        }

        public function settings(): \App\Services\VillageSettings
        {
            return app(\App\Services\VillageSettings::class);
        }
    }; ?>

<div>
    {{-- Hero Carousel --}}
    @if ($this->slides->isNotEmpty())
    <div
        data-hs-carousel='{"loadingClasses": "opacity-0", "isAutoPlay": true, "speed": 5000}'
        class="relative">
        <div class="hs-carousel relative overflow-hidden w-full min-h-[420px] lg:min-h-[520px]">
            <div class="hs-carousel-body absolute top-0 bottom-0 start-0 flex flex-nowrap transition-transform duration-700">
                @foreach ($this->slides as $slide)
                <div class="hs-carousel-slide w-full shrink-0">
                    <div class="relative flex h-[420px] items-center lg:h-[520px]">
                        <div class="absolute inset-0 bg-gradient-to-br from-emerald-700 via-emerald-800 to-green-900"></div>
                        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\" 60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"none\" fill-rule=\"evenodd\"%3E%3Cg fill=\"%23ffffff\" fill-opacity=\"0.05\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
                        <div class="relative z-10 mx-auto max-w-7xl px-4 text-center lg:px-6">
                            <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-amber-300">Portal Resmi</p>
                            <h1 class="text-3xl font-bold text-white lg:text-5xl">{{ $slide->title }}</h1>
                            @if ($slide->subtitle)
                            <p class="mx-auto mt-4 max-w-2xl text-lg text-emerald-100">{{ $slide->subtitle }}</p>
                            @endif
                            @if ($slide->link)
                            <a href="{{ $slide->link }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-amber-400 px-6 py-3 text-sm font-semibold text-amber-950 transition hover:bg-amber-300">
                                Selengkapnya
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                </svg>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        <button type="button" class="hs-carousel-prev absolute start-4 top-1/2 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur hover:bg-white/30">
            <span class="sr-only">Sebelumnya</span>
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m15 18-6-6 6-6" />
            </svg>
        </button>
        <button type="button" class="hs-carousel-next absolute end-4 top-1/2 inline-flex size-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/20 text-white backdrop-blur hover:bg-white/30">
            <span class="sr-only">Selanjutnya</span>
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m9 18 6-6-6-6" />
            </svg>
        </button>
        <div class="hs-carousel-pagination absolute bottom-6 start-0 end-0 flex justify-center gap-2"></div>
    </div>
    @endif

    {{-- Stats --}}
    <x-public.section variant="pattern" title="{{ $this->villageName }} Dalam Angka" subtitle="Data kependudukan dan wilayah desa">
        <div class="grid gap-6 sm:grid-cols-3">
            <!-- Jumlah Penduduk -->
            <div class="group relative overflow-hidden rounded-3xl border border-emerald-100 bg-white p-7 shadow-sm transition-all hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute left-0 top-0 h-full w-1.5 bg-emerald-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Jumlah Penduduk</p>
                        <p class="mt-3 text-4xl font-extrabold tracking-tighter text-gray-900">
                            {{ $this->statistics->firstWhere('label', 'Jumlah Penduduk')?->value ?? '0' }}
                            <span class="ml-1 text-xl font-semibold text-gray-500">jiwa</span>
                        </p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 group-hover:bg-emerald-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Kepala Keluarga -->
            <div class="group relative overflow-hidden rounded-3xl border border-sky-100 bg-white p-7 shadow-sm transition-all hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute left-0 top-0 h-full w-1.5 bg-sky-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Kepala Keluarga</p>
                        <p class="mt-3 text-4xl font-extrabold tracking-tighter text-gray-900">
                            {{ $this->statistics->firstWhere('label', 'Kepala Keluarga')?->value ?? '0' }}
                            <span class="ml-1 text-xl font-semibold text-gray-500">KK</span>
                        </p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-sky-100 text-sky-600 group-hover:bg-sky-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 21v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21m0 0h4.5V3.545M12.75 21h7.5V10.75M2.25 21h1.5m18 0h-18M2.25 9l4.5-1.636M18.75 3l-1.5.545m0 6.205 3 1m1.5.5-1.5-.5M6.75 7.364V3h-3v18m3-13.636 10.5-3.819" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Luas Wilayah -->
            <div class="group relative overflow-hidden rounded-3xl border border-amber-100 bg-white p-7 shadow-sm transition-all hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute left-0 top-0 h-full w-1.5 bg-amber-500"></div>
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Luas Wilayah</p>
                        <p class="mt-3 text-4xl font-extrabold tracking-tighter text-gray-900">
                            {{ $this->statistics->firstWhere('label', 'Luas Wilayah')?->value ?? '0' }}
                            <span class="ml-1 text-xl font-semibold text-gray-500">Ha</span>
                        </p>
                    </div>
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 group-hover:bg-amber-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a href="{{ route('informasi.penduduk') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                Lihat data lengkap
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    </x-public.section>

    {{-- Sambutan & Tujuan Kerja (terpisah dari Program Desa, dikelola di admin) --}}
    <div class="mx-auto max-w-7xl px-4 lg:px-6 my-16">
        <div class="mb-6 flex justify-center">
            <div class="inline-flex items-center gap-1 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-emerald-100 mb-8">
                <button
                    type="button"
                    wire:click="$set('activeTab', 'sambutan')"
                    class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'sambutan' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square-text-icon lucide-message-square-text size-5">
                        <path d="M22 17a2 2 0 0 1-2 2H6.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 2 21.286V5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2z" />
                        <path d="M7 11h10" />
                        <path d="M7 15h6" />
                        <path d="M7 7h8" />
                    </svg>
                    Sambutan
                </button>
                <button
                    type="button"
                    wire:click="$set('activeTab', 'tujuan')"
                    class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold rounded-xl transition-all {{ $activeTab === 'tujuan' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow-lg' : 'text-emerald-700 hover:bg-emerald-50 hover:text-emerald-800' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-notepad-text-icon lucide-notepad-text size-5">
                        <path d="M8 2v4" />
                        <path d="M12 2v4" />
                        <path d="M16 2v4" />
                        <rect width="16" height="18" x="4" y="4" rx="2" />
                        <path d="M8 10h6" />
                        <path d="M8 14h8" />
                        <path d="M8 18h5" />
                    </svg>
                    Program Kerja
                </button>
            </div>
        </div>

        @if ($activeTab === 'sambutan' && $this->kepalaDesa)
        <div class="grid items-start gap-8 lg:grid-cols-12 rounded-3xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-white p-6 shadow-sm">
            {{-- Foto Kepala Desa --}}
            <div class="lg:col-span-4">
                <div class="overflow-hidden rounded-2xl border border-emerald-100 shadow">
                    @if ($this->kepalaDesa->photo_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($this->kepalaDesa->photo_path) }}" alt="{{ $this->kepalaDesa->name }}" class="w-full object-cover aspect-[4/3]">
                    @else
                    <div class="flex aspect-[4/3] w-full items-center justify-center bg-emerald-100 text-6xl font-bold text-emerald-700">
                        {{ strtoupper(substr($this->kepalaDesa->name, 0, 1)) }}
                    </div>
                    @endif
                </div>
                <div class="mt-4">
                    <p class="text-xl font-bold text-emerald-900">{{ $this->kepalaDesa->name }}</p>
                    <p class="text-sm text-emerald-600">{{ $this->kepalaDesa->position }}</p>
                </div>
            </div>

            {{-- Isi Sambutan --}}
            <div class="lg:col-span-8">
                <div class="prose prose-emerald max-w-none text-gray-700">
                    {!! $this->kepalaDesa->bio ?? 'Selamat datang di portal resmi ' . $this->villageName . '. Melalui platform digital ini, kami berkomitmen memberikan pelayanan terbaik dan transparan kepada seluruh warga desa.' !!}
                </div>
            </div>
        </div>
        @endif

        @if ($activeTab === 'tujuan')
        <div class="space-y-6">
            {{-- RINGKASAN CARD (top) --}}
            <div class="rounded-3xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-white p-6 shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-inner">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open-text-icon lucide-book-open-text">
                            <path d="M12 7v14" />
                            <path d="M16 12h2" />
                            <path d="M16 8h2" />
                            <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z" />
                            <path d="M6 12h2" />
                            <path d="M6 8h2" />
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h3 class="text-lg font-semibold text-emerald-900">Ringkasan Tujuan Kerja</h3>
                        <p class="text-xs text-emerald-600/80">Fokus utama pembangunan dan pelayanan desa</p>
                        <div class="prose prose-sm prose-emerald mt-3 max-w-none text-gray-700">
                            {!! nl2br(e($this->settings()->get('tujuan_kerja_ringkasan', 'Tujuan kerja desa difokuskan pada peningkatan kesejahteraan masyarakat, pembangunan infrastruktur berkelanjutan, serta pelayanan publik yang cepat dan transparan.'))) !!}
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2 SUB-TABS: Prioritas & Biasa --}}
            <div class="flex justify-center">
                <div class="inline-flex items-center gap-1 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-emerald-100">
                    <button
                        type="button"
                        wire:click="$set('activeTujuanTab', 'prioritas')"
                        class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-semibold rounded-xl transition-all {{ $activeTujuanTab === 'prioritas' ? 'bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow' : 'text-amber-700 hover:bg-amber-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star-check-icon lucide-star-check size-5">
                            <path d="m19.06 12.501 2.78-2.707a.53.53 0 0 0-.294-.905l-5.166-.755a2.1 2.1 0 0 1-1.595-1.16l-2.31-4.68a.53.53 0 0 0-.95.001L9.216 6.974a2.1 2.1 0 0 1-1.597 1.16l-5.165.755a.53.53 0 0 0-.294.906l3.736 3.637a2.1 2.1 0 0 1 .611 1.879l-.88 5.139a.53.53 0 0 0 .769.56l4.617-2.428.027-.014" />
                            <path d="m15 18 2 2 4-4" />
                        </svg>
                        Program Prioritas
                    </button>
                    <button
                        type="button"
                        wire:click="$set('activeTujuanTab', 'biasa')"
                        class="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-semibold rounded-xl transition-all {{ $activeTujuanTab === 'biasa' ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 text-white shadow' : 'text-emerald-700 hover:bg-emerald-50' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clipboard-list-icon lucide-clipboard-list size-5">
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                            <path d="M12 11h4" />
                            <path d="M12 16h4" />
                            <path d="M8 11h.01" />
                            <path d="M8 16h.01" />
                        </svg>
                        Program Kerja
                    </button>
                </div>
            </div>

            {{-- Sub tab contents --}}
            @if ($activeTujuanTab === 'prioritas')
            <div class="space-y-3">
                @forelse ($this->prioritasGoals as $index => $goal)
                <div class="rounded-2xl border border-amber-200 bg-white p-4 transition hover:-translate-y-px hover:shadow">
                    <div class="flex items-start gap-3">
                        <div class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-amber-100 text-xs font-bold text-amber-700">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded bg-amber-100 px-2 py-px text-[10px] font-semibold uppercase tracking-wider text-amber-700">Prioritas</span>
                                <h4 class="font-semibold text-emerald-900">{{ $goal->title }}</h4>
                            </div>
                            <p class="mt-1 text-sm text-gray-600">{{ $goal->description }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="rounded-xl border border-dashed border-amber-200 bg-amber-50/50 p-4 text-center text-sm text-amber-700">
                    Belum ada tujuan prioritas. Tambahkan di Admin Dashboard dan centang "Prioritas".
                </div>
                @endforelse
            </div>
            @else
            <div class="space-y-3">
                @forelse ($this->biasaGoals as $index => $goal)
                <div class="rounded-2xl border border-emerald-100 bg-white p-4 transition hover:-translate-y-px hover:shadow">
                    <div class="flex items-start gap-3">
                        <div class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">
                            {{ $index + 1 }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="font-semibold text-emerald-900">{{ $goal->title }}</h4>
                            <p class="mt-1 text-sm text-gray-600">{{ $goal->description }}</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="rounded-xl border border-dashed border-emerald-200 bg-emerald-50/50 p-4 text-center text-sm text-emerald-700">
                    Belum ada tujuan biasa. Tambahkan melalui Admin Dashboard.
                </div>
                @endforelse
            </div>
            @endif

            {{-- BOTTOM CARD (editable from admin dashboard) --}}
            <div class="rounded-3xl border border-sky-200 bg-gradient-to-br from-sky-50 to-white p-5 shadow-sm">
                <div class="flex gap-3">
                    <div class="mt-0.5 flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-2xl bg-sky-600 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-sky-900">{{ $this->settings()->get('tujuan_kerja_card_title', 'Komitmen Kami') }}</h4>
                        <p class="mt-1 text-sm text-gray-600">{{ $this->settings()->get('tujuan_kerja_card_content', 'Seluruh tujuan kerja di atas akan diwujudkan secara bertahap dengan melibatkan partisipasi aktif masyarakat dan dukungan seluruh pemangku kepentingan.') }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    {{-- Announcements --}}
    <x-public.section variant="gradient" title="Pengumuman Terbaru" subtitle="Informasi resmi dari pemerintah desa">
        <div class="grid gap-6 md:grid-cols-3">
            @forelse ($this->announcements as $announcement)
            <article class="flex flex-col rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                <time class="text-xs font-medium text-emerald-600" datetime="{{ $announcement->published_at?->toDateString() }}">
                    {{ $announcement->published_at?->translatedFormat('d F Y') }}
                </time>
                <h3 class="mt-2 text-lg font-bold text-emerald-900">{{ $announcement->title }}</h3>
                <p class="mt-2 flex-1 text-sm text-gray-600">{{ $announcement->excerpt }}</p>
                <a href="{{ route('informasi.pengumuman') }}" class="mt-4 text-sm font-semibold text-emerald-700 hover:text-emerald-900">Baca selengkapnya →</a>
            </article>
            @empty
            <p class="col-span-3 text-center text-gray-500">Belum ada pengumuman.</p>
            @endforelse
        </div>
    </x-public.section>

    {{-- News --}}
    <x-public.section variant="white-card" title="Berita Desa" subtitle="Kabar terkini dari {{ $this->villageName }}">
        <div class="grid gap-6 md:grid-cols-3">
            @forelse ($this->articles as $article)
            <article class="group overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm transition hover:shadow-md">
                <div class="aspect-video bg-gradient-to-br from-emerald-100 to-emerald-200"></div>
                <div class="p-5">
                    <time class="text-xs text-gray-500">{{ $article->published_at?->translatedFormat('d F Y') }}</time>
                    <h3 class="mt-1 text-lg font-bold text-emerald-900 group-hover:text-emerald-700">{{ $article->title }}</h3>
                    <p class="mt-2 text-sm text-gray-600 line-clamp-2">{{ $article->excerpt }}</p>
                    <a href="{{ route('berita.show', $article) }}" class="mt-3 inline-block text-sm font-semibold text-emerald-700">Selengkapnya →</a>
                </div>
            </article>
            @empty
            <p class="col-span-3 text-center text-gray-500">Belum ada berita.</p>
            @endforelse
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-700">Semua Berita</a>
        </div>
    </x-public.section>
</div>