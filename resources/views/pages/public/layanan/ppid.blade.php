<?php

use App\Models\PpidDocument;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('PPID Desa')]
class extends Component {
    public string $category = '';

    #[Computed]
    public function categories(): array
    {
        return PpidDocument::query()
            ->published()
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values()
            ->all();
    }

    #[Computed]
    public function documents()
    {
        return PpidDocument::query()
            ->published()
            ->when($this->category, fn ($q) => $q->where('category', $this->category))
            ->latest('published_at')
            ->get();
    }
}; ?>

<div>
    <x-public.page-header
        title="PPID Desa"
        subtitle="Pejabat Pengelola Informasi dan Dokumentasi — keterbukaan informasi publik"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'PPID Desa']]"
    />

    <x-public.section variant="gradient">
        <p class="mb-8 max-w-3xl text-gray-600">
            PPID Desa bertugas mengelola, menyimpan, mendokumentasikan, mengamankan, dan menyediakan informasi publik kepada masyarakat sesuai dengan peraturan perundang-undangan.
        </p>

        @if (count($this->categories) > 0)
            <div class="mb-8 flex flex-wrap gap-2">
                <button
                    type="button"
                    wire:click="$set('category', '')"
                    @class(['rounded-full px-4 py-2 text-sm font-medium transition', 'bg-emerald-600 text-white' => $category === '', 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' => $category !== ''])
                >
                    Semua
                </button>
                @foreach ($this->categories as $cat)
                    <button
                        type="button"
                        wire:click="$set('category', '{{ $cat }}')"
                        @class(['rounded-full px-4 py-2 text-sm font-medium transition', 'bg-emerald-600 text-white' => $category === $cat, 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' => $category !== $cat])
                    >
                        {{ $cat }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($this->documents as $document)
                <article class="flex flex-col gap-4 rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800">{{ $document->category }}</span>
                        <h2 class="mt-2 text-lg font-bold text-emerald-900">{{ $document->title }}</h2>
                        @if ($document->description)
                            <p class="mt-1 text-sm text-gray-600">{{ $document->description }}</p>
                        @endif
                        <time class="mt-2 block text-xs text-gray-500">{{ $document->published_at?->translatedFormat('d F Y') }}</time>
                    </div>
                    @if ($document->file_path)
                        <a href="{{ Storage::url($document->file_path) }}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                            Unduh
                        </a>
                    @elseif ($document->external_url)
                        <a href="{{ $document->external_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-emerald-200 px-4 py-2.5 text-sm font-semibold text-emerald-800 hover:bg-emerald-50">
                            Lihat Dokumen
                        </a>
                    @endif
                </article>
            @empty
                <p class="text-center text-gray-500">Belum ada dokumen PPID.</p>
            @endforelse
        </div>
    </x-public.section>
</div>