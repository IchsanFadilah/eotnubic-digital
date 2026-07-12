<?php

use App\Enums\AgendaCategory;
use App\Models\AgendaEvent;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Agenda & Kalender Desa')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $title = '';
    public string $description = '';
    public string $location = '';
    public string $category = '';
    public string $start_at = '';
    public string $end_at = '';
    public bool $is_published = true;
    public $image;

    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;

    public string $filterMonth = '';
    public string $filterCategory = '';

    public function mount(): void
    {
        $this->filterMonth = now()->format('Y-m');
    }

    public function updatedMonth(): void
    {
        $this->dispatch('agenda-calendar-refresh');
    }

    public function updatedCategory(): void
    {
        $this->dispatch('agenda-calendar-refresh');
    }

    #[Computed]
    public function events()
    {
        $q = AgendaEvent::query()->orderBy('start_at', 'desc');

        if ($this->filterMonth) {
            [$y, $m] = explode('-', $this->filterMonth);
            $q->whereYear('start_at', $y)->whereMonth('start_at', $m);
        }
        if ($this->filterCategory) {
            $q->where('category', $this->filterCategory);
        }

        return $q->get();
    }

    #[Computed]
    public function calendarEvents(): array
    {
        return $this->events->map(fn ($e) => [
            'id' => $e->id,
            'title' => $e->title,
            'start' => $e->start_at->toIso8601String(),
            'end' => $e->end_at?->toIso8601String(),
            'url' => null,
        ])->all();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $e = AgendaEvent::findOrFail($id);
        $this->editingId = $id;
        $this->title = $e->title;
        $this->description = $e->description;
        $this->location = $e->location ?? '';
        $this->category = $e->category;
        $this->start_at = $e->start_at->format('Y-m-d\TH:i');
        $this->end_at = $e->end_at?->format('Y-m-d\TH:i') ?? '';
        $this->is_published = $e->is_published;
        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'nullable|string',
            'category' => 'required|string',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after_or_equal:start_at',
        ]);

        $event = $this->editingId ? AgendaEvent::findOrFail($this->editingId) : new AgendaEvent();

        $event->fill([
            'title' => $data['title'],
            'description' => $data['description'],
            'location' => $data['location'],
            'category' => $data['category'],
            'start_at' => $data['start_at'],
            'end_at' => $data['end_at'] ?: null,
            'is_published' => $this->is_published,
        ]);

        if ($this->image) {
            if ($event->image_path) Storage::disk('public')->delete($event->image_path);
            $event->image_path = $this->image->store('agenda', 'public');
        }

        if (!$event->slug) {
            $event->slug = \Illuminate\Support\Str::slug($event->title . '-' . now()->format('His'));
        }

        $event->save();

        $this->toast($this->editingId ? 'Agenda diperbarui.' : 'Agenda baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $e = AgendaEvent::find($this->confirmDeleteId);
        if ($e) {
            if ($e->image_path) Storage::disk('public')->delete($e->image_path);
            $e->delete();
            $this->toast('Agenda dihapus.');
        }
        $this->showDeleteModal = false;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['title', 'description', 'location', 'category', 'start_at', 'end_at', 'image', 'editingId']);
        $this->is_published = true;
        $this->start_at = now()->format('Y-m-d\TH:i');
    }

    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('toast', message: $message, type: $type);
    }
}; ?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Agenda &amp; Kalender Desa</h1>
            <p class="text-sm text-zinc-500">Kelola kegiatan desa + tampilan kalender interaktif.</p>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="bg-emerald-600">Tambah Kegiatan</flux:button>
    </div>

    <div class="flex gap-3">
        <input type="month" wire:model.live="filterMonth" class="rounded-xl border px-3 py-2 text-sm">
        <select wire:model.live="filterCategory" class="rounded-xl border border-emerald-200 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
            <option value="">Semua Kategori</option>
            @foreach (AgendaCategory::cases() as $cat)
                <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
            @endforeach
        </select>
    </div>

    {{-- Calendar --}}
    <div class="rounded-2xl border border-emerald-100 bg-white p-4">
        <div wire:ignore id="admin-agenda-calendar" class="public-calendar min-h-[420px]"></div>
    </div>

    {{-- List --}}
    <div class="rounded-2xl border bg-white">
        <table class="min-w-full text-sm">
            <thead>
                <tr class="border-b text-left text-xs uppercase tracking-wider text-emerald-700 bg-emerald-50">
                    <th class="px-4 py-3">Kegiatan</th>
                    <th class="px-4 py-3">Waktu &amp; Lokasi</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($this->events as $event)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $event->title }}</td>
                        <td class="px-4 py-3 text-xs text-zinc-600">
                            {{ $event->start_at->translatedFormat('d M Y H:i') }}
                            @if($event->location) · {{ $event->location }} @endif
                        </td>
                        <td class="px-4 py-3"><span class="rounded bg-emerald-100 px-2 py-0.5 text-xs">{{ $event->category }}</span></td>
                        <td class="px-4 py-3">{{ $event->is_published ? 'Publik' : 'Draft' }}</td>
                        <td class="px-4 py-3 text-right space-x-1">
                            <flux:button size="sm" wire:click="openEdit({{ $event->id }})" variant="ghost">Edit</flux:button>
                            <flux:button size="sm" wire:click="confirmDelete({{ $event->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-zinc-500">Tidak ada agenda.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal Form --}}
    <flux:modal wire:model="showModal" class="max-w-lg">
        <div class="p-6 space-y-4">
            <h3 class="font-semibold">{{ $editingId ? 'Edit' : 'Tambah' }} Agenda Kegiatan</h3>

            <div>
                <label class="text-xs font-medium">Judul Kegiatan</label>
                <flux:input wire:model="title" class="w-full" />
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-xs font-medium">Mulai</label>
                    <input type="datetime-local" wire:model="start_at" class="w-full rounded border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="text-xs font-medium">Selesai</label>
                    <input type="datetime-local" wire:model="end_at" class="w-full rounded border px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="text-xs font-medium">Lokasi</label>
                <flux:input wire:model="location" class="w-full" />
            </div>
            <div>
                <label class="text-xs font-medium">Kategori</label>
                <x-admin.select wire:model="category" label="Kategori">
                    @foreach (AgendaCategory::cases() as $c)
                        <option value="{{ $c->value }}">{{ $c->label() }}</option>
                    @endforeach
                </x-admin.select>
            </div>
            <div>
                <label class="text-xs font-medium">Deskripsi</label>
                <flux:textarea wire:model="description" rows="4" class="w-full" />
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" wire:model="is_published" id="pub" class="rounded">
                <label for="pub" class="text-sm">Publikasikan</label>
            </div>

            <div class="pt-2 flex gap-2 justify-end">
                <flux:button wire:click="closeModal" variant="ghost">Batal</flux:button>
                <flux:button wire:click="save" variant="primary" class="bg-emerald-600">Simpan</flux:button>
            </div>
        </div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <p class="font-semibold">Hapus Agenda Ini?</p>
            <div class="mt-4 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>

@script
<script>
    let adminCalendar = null;

    function renderAdminCalendar(events) {
        const el = document.getElementById('admin-agenda-calendar');
        if (!el) return;

        if (adminCalendar) {
            try { adminCalendar.destroy(); } catch (e) {}
            adminCalendar = null;
        }

        if (typeof window.initPublicCalendar === 'function') {
            adminCalendar = window.initPublicCalendar('admin-agenda-calendar', events);
        } else {
            console.warn('initPublicCalendar not available yet');
        }
    }

    // Initial render
    renderAdminCalendar(@js($this->calendarEvents));

    // Re-render on custom event or livewire update
    $wire.on('agenda-calendar-refresh', () => {
        setTimeout(() => {
            if (typeof window.initPublicCalendar === 'function') {
                renderAdminCalendar(@js($this->calendarEvents));
            }
        }, 80);
    });

    $wire.on('livewire:update', () => {
        // Fallback for filter changes
        setTimeout(() => {
            if (typeof window.initPublicCalendar === 'function') {
                renderAdminCalendar(@js($this->calendarEvents));
            }
        }, 120);
    });
</script>
@endscript
