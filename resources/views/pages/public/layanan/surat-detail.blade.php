<?php

use App\Models\LetterType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
class extends Component {
    public LetterType $letterType;
    public string $activeDetailTab = 'persyaratan';

    public function mount(string $letter): void
    {
        $this->letterType = LetterType::query()
            ->active()
            ->where('slug', $letter)
            ->firstOrFail();
    }

    public function title(): string
    {
        return 'Detail Layanan - ' . $this->letterType->name;
    }
}; ?>

<div>
    <x-public.page-header
        :title="$letterType->name"
        subtitle="Informasi lengkap, persyaratan, dan prosedur pengajuan"
        :breadcrumbs="[
            ['label' => 'Beranda', 'route' => 'home'],
            ['label' => 'Layanan Surat', 'route' => 'layanan.surat'],
            ['label' => $letterType->name]
        ]" />

    {{-- First Section: Nama Surat + Deskripsi only --}}
    <x-public.section variant="gradient" max-width="max-w-4xl">
        <div class="mx-auto max-w-3xl text-center">
            <a href="{{ route('layanan.surat') }}" class="inline-flex items-center gap-1 text-sm text-emerald-700 hover:text-emerald-800 mb-3">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke Daftar Layanan
            </a>

            <h1 class="text-3xl font-bold tracking-tight text-emerald-950 lg:text-4xl">{{ $letterType->name }}</h1>

            <div class="mt-4 text-lg text-emerald-800/90 max-w-2xl mx-auto">
                @if ($letterType->description)
                    {{ $letterType->description }}
                @else
                    Surat resmi yang diterbitkan oleh Pemerintah Desa Cibuntu untuk memenuhi keperluan administrasi warga.
                @endif
            </div>
        </div>
    </x-public.section>

    {{-- Eye-catching Tabs Section: Persyaratan & Prosedur --}}
    <x-public.section variant="white-card" max-width="max-w-4xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold tracking-wider mb-3">
                PANDUAN PENGAJUAN
            </div>
            <h2 class="text-2xl font-bold text-emerald-900 tracking-tight">Langkah Mudah Mengajukan Surat</h2>
            <p class="mt-2 text-emerald-700 max-w-md mx-auto text-sm">Ikuti persyaratan dan prosedur berikut untuk proses yang cepat dan lancar.</p>
        </div>

        {{-- Enhanced Eye-catching Tab Navigation --}}
        <div class="mb-6 flex justify-center">
            <div class="inline-flex rounded-3xl bg-white p-1.5 shadow-inner ring-1 ring-emerald-100">
                <button
                    type="button"
                    wire:click="$set('activeDetailTab', 'persyaratan')"
                    class="group flex items-center gap-2.5 px-7 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ $activeDetailTab === 'persyaratan' ? 'bg-white text-emerald-700 shadow-md ring-1 ring-emerald-200' : 'text-emerald-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="flex h-6 w-6 items-center justify-center rounded-lg {{ $activeDetailTab === 'persyaratan' ? 'bg-emerald-100 text-emerald-600' : 'bg-emerald-50 text-emerald-500 group-hover:bg-emerald-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2m0-2a2 2 0 012-2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                        </svg>
                    </div>
                    <span>Persyaratan</span>
                </button>
                <button
                    type="button"
                    wire:click="$set('activeDetailTab', 'prosedur')"
                    class="group flex items-center gap-2.5 px-7 py-3 text-sm font-semibold rounded-2xl transition-all duration-200 {{ $activeDetailTab === 'prosedur' ? 'bg-white text-emerald-700 shadow-md ring-1 ring-emerald-200' : 'text-emerald-600 hover:bg-emerald-50 hover:text-emerald-700' }}">
                    <div class="flex h-6 w-6 items-center justify-center rounded-lg {{ $activeDetailTab === 'prosedur' ? 'bg-emerald-100 text-emerald-600' : 'bg-emerald-50 text-emerald-500 group-hover:bg-emerald-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                    <span>Prosedur</span>
                </button>
            </div>
        </div>

        {{-- Tab Content - More Attractive --}}
        <div class="rounded-3xl border border-emerald-100 bg-white p-8 shadow-sm min-h-[280px]">
            @php
                $persyaratanText = $letterType->persyaratan ?: "Fotokopi KTP pemohon\nFotokopi Kartu Keluarga\nSurat pengantar dari RT/RW (jika diperlukan)\nDokumen pendukung lainnya sesuai keperluan";
                $persyaratanItems = array_filter(array_map('trim', preg_split('/\r\n|\r|\n|•|-/', $persyaratanText)));

                $prosedurText = $letterType->prosedur ?: "Ajukan melalui form online atau datang ke balai desa.\nPetugas memverifikasi dokumen.\nSurat diproses dan dapat diambil atau diunduh.";
                $prosedurSteps = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $prosedurText)));
            @endphp

            @if ($activeDetailTab === 'persyaratan')
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-600 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2m0-2a2 2 0 012-2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold text-emerald-900">Persyaratan Pengajuan</h3>
                            <p class="text-sm text-emerald-600">Dokumen yang harus disiapkan</p>
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($persyaratanItems as $item)
                            <div class="group flex items-start gap-3 rounded-2xl border border-emerald-100 bg-white p-4 transition-all hover:border-emerald-200 hover:shadow-sm">
                                <div class="mt-0.5 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7" />
                                    </svg>
                                </div>
                                <span class="text-sm leading-snug text-gray-700 pt-0.5">{{ $item }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div>
                    <div class="flex items-center gap-3 mb-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-emerald-600 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-semibold text-emerald-900">Prosedur Pengajuan</h3>
                            <p class="text-sm text-emerald-600">Langkah-langkah yang harus diikuti</p>
                        </div>
                    </div>

                    {{-- Enhanced Preline-style Stepper --}}
                    <div class="relative pl-2">
                        @foreach ($prosedurSteps as $index => $step)
                            <div class="flex gap-x-4 {{ !$loop->last ? 'pb-8' : '' }}">
                                <!-- Step Circle + Line -->
                                <div class="flex flex-col items-center">
                                    <div class="z-10 flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-emerald-500 to-emerald-600 text-sm font-bold text-white shadow-md">
                                        {{ $index + 1 }}
                                    </div>
                                    @if (!$loop->last)
                                        <div class="w-0.5 flex-1 bg-gradient-to-b from-emerald-300 to-emerald-100 mt-1"></div>
                                    @endif
                                </div>

                                <!-- Content -->
                                <div class="flex-1 -mt-1">
                                    <div class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 transition hover:bg-white hover:shadow-sm">
                                        <div class="text-sm text-gray-700 leading-relaxed">{{ $step }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Eye-catching CTA - Points to Permohonan Surat --}}
        <div class="mt-8 text-center">
            <a href="{{ route('layanan.surat.form') }}?jenis={{ $letterType->slug }}"
               class="group inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-emerald-600 to-emerald-700 px-8 py-3.5 text-sm font-semibold text-white shadow-lg transition-all hover:from-emerald-700 hover:to-emerald-800 hover:shadow-xl active:scale-[0.985]">
                <span>Ajukan {{ $letterType->name }} Sekarang</span>
                <svg class="size-4 transition group-hover:translate-x-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7-7 7m-4-14l7 7-7 7" />
                </svg>
            </a>
            <p class="mt-3 text-xs text-gray-500">Proses cepat • Gratis • Transparan</p>
        </div>
    </x-public.section>
</div>
