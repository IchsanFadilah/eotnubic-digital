<?php

use App\Models\AgendaEvent;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.public')]
class extends Component {
    public AgendaEvent $event;

    public function mount(AgendaEvent $event): void
    {
        $this->event = $event;
    }

    public function title(): string
    {
        return $this->event->title;
    }
}; ?>

<div>
    <x-public.page-header
        :title="$event->title"
        :subtitle="$event->location"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Agenda Kegiatan', 'route' => 'informasi.agenda'], ['label' => $event->title]]"
    />

    <x-public.section variant="white-card">
        <div class="grid gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="prose prose-emerald max-w-none">
                    {!! nl2br(e($event->description)) !!}
                </div>
            </div>
            <aside class="space-y-4">
                <div class="rounded-xl border border-gray-100 bg-gray-50 p-5">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500">Detail Kegiatan</h3>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div>
                            <dt class="text-gray-500">Kategori</dt>
                            <dd class="font-medium text-emerald-900">{{ $event->category->label() }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Waktu Mulai</dt>
                            <dd class="font-medium text-emerald-900">{{ $event->start_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        @if ($event->end_at)
                            <div>
                                <dt class="text-gray-500">Waktu Selesai</dt>
                                <dd class="font-medium text-emerald-900">{{ $event->end_at->translatedFormat('d F Y, H:i') }} WIB</dd>
                            </div>
                        @endif
                        @if ($event->location)
                            <div>
                                <dt class="text-gray-500">Lokasi</dt>
                                <dd class="font-medium text-emerald-900">{{ $event->location }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
                @if ($event->image_path)
                    <img src="{{ Storage::url($event->image_path) }}" alt="{{ $event->title }}" class="w-full rounded-xl object-cover">
                @endif
            </aside>
        </div>

        <div class="mt-8">
            <a href="{{ route('informasi.agenda') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">← Kembali ke agenda</a>
        </div>
    </x-public.section>
</div>