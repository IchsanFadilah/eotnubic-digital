<?php

use App\Enums\AgendaCategory;
use App\Models\AgendaEvent;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Agenda Kegiatan')]
class extends Component {
    public string $month = '';

    public string $category = '';

    public function mount(): void
    {
        $this->month = now()->format('Y-m');
    }

    public function updatedMonth(): void
    {
        $this->dispatch('calendar-events-updated', events: $this->calendarEvents);
    }

    public function updatedCategory(): void
    {
        $this->dispatch('calendar-events-updated', events: $this->calendarEvents);
    }

    #[Computed]
    public function categories(): array
    {
        return AgendaCategory::cases();
    }

    #[Computed]
    public function events()
    {
        return $this->buildQuery()->orderBy('start_at')->get();
    }

    #[Computed]
    public function calendarEvents(): array
    {
        return $this->events->map(fn (AgendaEvent $event): array => [
            'id' => $event->id,
            'title' => $event->title,
            'start' => $event->start_at->toIso8601String(),
            'end' => $event->end_at?->toIso8601String(),
            'url' => route('informasi.agenda.show', $event),
        ])->all();
    }

    protected function buildQuery()
    {
        $query = AgendaEvent::query()->published();

        if ($this->month) {
            [$year, $month] = explode('-', $this->month);
            $query->whereYear('start_at', $year)->whereMonth('start_at', $month);
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        return $query;
    }
}; ?>

<div>
    <x-public.page-header
        title="Agenda Kegiatan"
        subtitle="Jadwal kegiatan dan acara desa"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Agenda Kegiatan']]"
    />

    <x-public.section variant="gradient">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end">
            <div class="flex-1">
                <label for="month-filter" class="mb-1 block text-sm font-medium text-gray-700">Filter Bulan</label>
                <input
                    type="month"
                    id="month-filter"
                    wire:model.live="month"
                    class="block w-full rounded-xl border border-emerald-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500"
                >
            </div>
            <div class="flex-1">
                <label for="category-filter" class="mb-1 block text-sm font-medium text-gray-700">Kategori</label>
                <x-public.advanced-select
                    id="category-filter"
                    wire:model.live="category"
                    placeholder="Semua Kategori"
                >
                    <option value="">Semua Kategori</option>
                    @foreach ($this->categories as $cat)
                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                    @endforeach
                </x-public.advanced-select>
            </div>
        </div>

        <div wire:ignore id="agenda-calendar" class="public-calendar mb-10"></div>

        <div class="space-y-4">
            <h2 class="text-lg font-bold text-emerald-900">Daftar Kegiatan</h2>
            @forelse ($this->events as $event)
                <a href="{{ route('informasi.agenda.show', $event) }}" class="flex flex-col gap-2 rounded-xl border border-emerald-100 bg-white p-5 shadow-sm transition hover:border-emerald-300 hover:shadow-md sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium text-emerald-800">{{ $event->category->label() }}</span>
                        <h3 class="mt-2 font-bold text-emerald-900">{{ $event->title }}</h3>
                        <p class="text-sm text-gray-500">{{ $event->start_at->translatedFormat('d F Y, H:i') }} WIB @if($event->location) · {{ $event->location }} @endif</p>
                    </div>
                    <svg class="size-5 shrink-0 text-emerald-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            @empty
                <p class="text-center text-gray-500">Tidak ada kegiatan pada periode ini.</p>
            @endforelse
        </div>
    </x-public.section>
</div>

@script
<script>
    let agendaCalendar = null;

    function renderAgendaCalendar(events) {
        if (agendaCalendar) {
            agendaCalendar.destroy();
        }
        agendaCalendar = window.initPublicCalendar('agenda-calendar', events);
    }

    renderAgendaCalendar(@js($this->calendarEvents));

    $wire.on('calendar-events-updated', ({ events }) => {
        renderAgendaCalendar(events);
    });
</script>
@endscript