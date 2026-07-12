<?php

use App\Models\GalleryItem;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Galeri')]
class extends Component {
    public string $category = '';

    public ?int $lightboxItemId = null;

    #[Computed]
    public function categories(): array
    {
        return GalleryItem::query()
            ->published()
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values()
            ->all();
    }

    #[Computed]
    public function items()
    {
        return GalleryItem::query()
            ->published()
            ->when($this->category, fn ($q) => $q->where('category', $this->category))
            ->orderBy('sort_order')
            ->get();
    }

    #[Computed]
    public function lightboxItem()
    {
        if (! $this->lightboxItemId) {
            return null;
        }

        return $this->items->firstWhere('id', $this->lightboxItemId);
    }

    public function openLightbox(int $itemId): void
    {
        $this->lightboxItemId = $itemId;
    }

    public function closeLightbox(): void
    {
        $this->lightboxItemId = null;
    }
}; ?>

<div>
    <x-public.page-header
        title="Galeri"
        subtitle="Dokumentasi kegiatan dan potensi desa"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Galeri']]"
    />

    <x-public.section variant="pattern">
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

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($this->items as $item)
                <button
                    type="button"
                    wire:click="openLightbox({{ $item->id }})"
                    class="group relative aspect-square overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-100 to-emerald-200 text-left shadow-sm transition hover:shadow-md focus:outline-hidden focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2"
                    data-public-gallery-lightbox
                >
                    @if ($item->file_path)
                        <img src="{{ Storage::disk('public')->url($item->file_path) }}" class="absolute inset-0 h-full w-full object-cover transition group-hover:scale-[1.03]" alt="{{ $item->title }}">
                    @else
                        <div class="absolute inset-0 flex items-center justify-center">
                            <svg class="size-12 text-emerald-400/50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                        </div>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent p-4">
                        <span class="text-xs font-medium text-emerald-200">{{ $item->category }}</span>
                        <p class="font-semibold text-white">{{ $item->title }}</p>
                    </div>
                </button>
            @empty
                <p class="col-span-3 text-center text-gray-500">Belum ada item galeri.</p>
            @endforelse
        </div>
    </x-public.section>

    @if ($this->lightboxItem)
        <div
            class="fixed inset-0 z-[60] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm"
            wire:click="closeLightbox"
            role="dialog"
            aria-modal="true"
            aria-label="Pratinjau galeri"
        >
            <div class="relative max-h-[90vh] max-w-4xl overflow-hidden rounded-2xl bg-white shadow-2xl" wire:click.stop>
                <button
                    type="button"
                    wire:click="closeLightbox"
                    class="absolute end-4 top-4 z-10 inline-flex size-10 items-center justify-center rounded-full bg-black/50 text-white hover:bg-black/70"
                    aria-label="Tutup"
                >
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                </button>
                <div class="flex aspect-video items-center justify-center bg-emerald-50 overflow-hidden">
                    @if ($this->lightboxItem->file_path)
                        <img src="{{ Storage::disk('public')->url($this->lightboxItem->file_path) }}" class="max-h-full w-full object-contain" alt="{{ $this->lightboxItem->title }}">
                    @else
                        <svg class="size-24 text-emerald-400/50" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/></svg>
                    @endif
                </div>
                <div class="p-6">
                    <span class="text-xs font-medium text-emerald-600">{{ $this->lightboxItem->category }}</span>
                    <h3 class="mt-1 text-xl font-bold text-emerald-900">{{ $this->lightboxItem->title }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $this->lightboxItem->media_type->label() }}</p>
                </div>
            </div>
        </div>
    @endif
</div>