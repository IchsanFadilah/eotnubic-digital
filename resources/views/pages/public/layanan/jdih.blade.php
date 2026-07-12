<?php

use App\Models\JdihDocument;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('JDIH Desa')]
class extends Component {
    public string $search = '';

    public string $type = '';

    #[Computed]
    public function types(): array
    {
        return JdihDocument::query()
            ->published()
            ->distinct()
            ->pluck('type')
            ->sort()
            ->values()
            ->all();
    }

    #[Computed]
    public function documents()
    {
        return JdihDocument::query()
            ->published()
            ->when($this->type, fn ($q) => $q->where('type', $this->type))
            ->when($this->search, fn ($q) => $q->where(function ($query) {
                $query->where('title', 'like', "%{$this->search}%")
                    ->orWhere('number', 'like', "%{$this->search}%");
            }))
            ->latest('published_at')
            ->get();
    }
}; ?>

<div>
    <x-public.page-header
        title="JDIH Desa"
        subtitle="Jaringan Dokumentasi dan Informasi Hukum Desa"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'JDIH Desa']]"
    />

    <x-public.section variant="pattern">
        <div class="mb-8 grid gap-4 sm:grid-cols-2">
            <div>
                <label for="jdih-search" class="mb-1 block text-sm font-medium text-gray-700">Cari Produk Hukum</label>
                <input type="search" id="jdih-search" wire:model.live.debounce.300ms="search" placeholder="Cari judul atau nomor..." class="block w-full rounded-xl border border-emerald-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            </div>
            <div>
                <label for="jdih-type" class="mb-1 block text-sm font-medium text-gray-700">Jenis Produk Hukum</label>
                <x-public.advanced-select
                    id="jdih-type"
                    wire:model.live="type"
                    placeholder="Semua Jenis"
                >
                    <option value="">Semua Jenis</option>
                    @foreach ($this->types as $docType)
                        <option value="{{ $docType }}">{{ $docType }}</option>
                    @endforeach
                </x-public.advanced-select>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-emerald-100 bg-white shadow-sm">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-emerald-50 text-emerald-900">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Judul</th>
                        <th class="px-6 py-4 font-semibold">Nomor</th>
                        <th class="px-6 py-4 font-semibold">Tahun</th>
                        <th class="px-6 py-4 font-semibold">Jenis</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($this->documents as $document)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900">{{ $document->title }}</p>
                                @if ($document->description)
                                    <p class="mt-1 text-xs text-gray-500">{{ \Illuminate\Support\Str::limit($document->description, 80) }}</p>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $document->number ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $document->year ?? '-' }}</td>
                            <td class="px-6 py-4"><span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800">{{ $document->type }}</span></td>
                            <td class="px-6 py-4 text-center">
                                @if ($document->file_path)
                                    <a href="{{ Storage::url($document->file_path) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                                        PDF
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada produk hukum ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-public.section>
</div>