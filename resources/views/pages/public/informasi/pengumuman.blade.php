<?php

use App\Models\Announcement;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Pengumuman')]
class extends Component {
    #[Computed]
    public function announcements()
    {
        return Announcement::query()->published()->latest('published_at')->get();
    }
}; ?>

<div>
    <x-public.page-header
        title="Pengumuman"
        subtitle="Informasi resmi dan pengumuman pemerintah desa"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Pengumuman']]"
    />

    <x-public.section variant="pattern">
        <div class="space-y-6">
            @forelse ($this->announcements as $announcement)
                <article class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex-1">
                            <time class="text-xs font-medium text-emerald-600" datetime="{{ $announcement->published_at?->toDateString() }}">
                                {{ $announcement->published_at?->translatedFormat('d F Y') }}
                            </time>
                            <h2 class="mt-1 text-xl font-bold text-emerald-900">{{ $announcement->title }}</h2>
                            @if ($announcement->excerpt)
                                <p class="mt-2 text-gray-600">{{ $announcement->excerpt }}</p>
                            @endif
                            <div class="prose prose-sm prose-emerald mt-4 max-w-none">
                                {!! $announcement->content !!}
                            </div>
                        </div>
                        @if ($announcement->pdf_path)
                            <a
                                href="{{ Storage::url($announcement->pdf_path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-semibold text-emerald-800 hover:bg-emerald-100"
                            >
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                                Unduh PDF
                            </a>
                        @endif
                    </div>
                </article>
            @empty
                <p class="text-center text-gray-500">Belum ada pengumuman.</p>
            @endforelse
        </div>
    </x-public.section>
</div>