<?php

use App\Models\LetterType;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
    #[Layout('layouts.public')]
    #[Title('Layanan Surat')]
    class extends Component {
        #[Computed]
        public function letterTypes()
        {
            return LetterType::query()->active()->orderBy('name')->get();
        }
    }; ?>

<div>
    <x-public.page-header
        title="Layanan Surat"
        subtitle="Pilih jenis surat yang ingin Anda ajukan"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Layanan Surat']]" />

    {{-- Daftar Surat yang Dapat Diajukan --}}
    <x-public.section variant="pattern" title="Jenis Surat yang Dapat Diajukan" subtitle="Pilih layanan surat yang sesuai dengan keperluan Anda">
        <div class="mb-8 flex flex-wrap gap-4 justify-center">
            <a href="{{ route('layanan.surat.form') }}"
               class="inline-flex items-center gap-2 rounded-2xl bg-emerald-600 px-8 py-3 text-sm font-semibold text-white hover:bg-emerald-700 transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Ajukan Permohonan Surat
            </a>
            <a href="{{ route('layanan.surat.form') }}?tab=track"
               class="inline-flex items-center gap-2 rounded-2xl border border-emerald-600 px-8 py-3 text-sm font-semibold text-emerald-600 hover:bg-emerald-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 01-14 0 7 7 0 0114 0z" />
                </svg>
                Lacak Status Surat
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($this->letterTypes as $type)
                <div class="group rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm transition hover:shadow-md flex flex-col">
                    <div class="flex-1">
                        <h3 class="font-semibold text-emerald-900 text-lg">{{ $type->name }}</h3>
                        <p class="mt-3 text-sm text-gray-600 line-clamp-3">
                            {{ $type->description ?: 'Surat keterangan resmi dari Desa Cibuntu untuk keperluan administrasi.' }}
                        </p>
                    </div>
                    <div class="mt-5 flex gap-2">
                        <a href="{{ route('layanan.surat.detail', $type->slug) }}"
                           class="inline-flex flex-1 items-center justify-center rounded-xl border border-emerald-200 bg-white px-3 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-50">
                            Detail Layanan
                        </a>
                        <a href="{{ route('layanan.surat.form') }}?jenis={{ $type->slug }}"
                           class="inline-flex flex-1 items-center justify-center rounded-xl bg-emerald-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                            Ajukan
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </x-public.section>
</div>