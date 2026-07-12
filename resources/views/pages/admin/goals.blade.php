<?php

use App\Models\VillageGoal;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.admin')]
#[Title('Manajemen Tujuan Kerja')]
class extends Component
{
    public bool $showModal = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $description = '';

    public int $sort_order = 0;

    public bool $is_priority = false;

    public bool $is_published = true;

    public string $confirmDeleteId = '';

    public bool $showDeleteModal = false;

    #[Computed]
    public function goals()
    {
        return VillageGoal::query()->orderBy('sort_order')->latest('published_at')->get();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->sort_order = (int) (VillageGoal::query()->max('sort_order') ?? 0) + 1;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $goal = VillageGoal::findOrFail($id);
        $this->editingId = $id;
        $this->title = $goal->title;
        $this->description = $goal->description ?? '';
        $this->sort_order = $goal->sort_order ?? 0;
        $this->is_priority = $goal->is_priority ?? false;
        $this->is_published = $goal->is_published;
        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $goal = $this->editingId
            ? VillageGoal::findOrFail($this->editingId)
            : new VillageGoal;

        $goal->fill([
            'title' => $data['title'],
            'description' => $data['description'],
            'sort_order' => $data['sort_order'],
        ]);

        $goal->is_priority = $this->is_priority;
        $goal->is_published = $this->is_published;

        if (! $goal->published_at && $this->is_published) {
            $goal->published_at = now();
        }

        $goal->save();

        $this->toast($this->editingId ? 'Tujuan kerja diperbarui.' : 'Tujuan kerja baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $goal = VillageGoal::find($this->confirmDeleteId);
        if ($goal) {
            $goal->delete();
            $this->toast('Tujuan kerja dihapus.');
        }
        $this->showDeleteModal = false;
        $this->confirmDeleteId = '';
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset(['title', 'description', 'sort_order', 'editingId']);
        $this->is_priority = false;
        $this->is_published = true;
    }

    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('toast', message: $message, type: $type);
    }
}; ?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-emerald-950">Manajemen Tujuan Kerja</h1>
            <p class="text-sm text-zinc-500">Kelola tujuan kerja desa yang ditampilkan sebagai highlight di beranda (berbeda dengan Program Desa).</p>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="bg-emerald-600">+ Tujuan Baru</flux:button>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-emerald-50 text-emerald-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">No</th>
                    <th class="px-4 py-3 text-left font-semibold">Judul Tujuan</th>
                    <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                    <th class="px-4 py-3 text-left font-semibold">Urutan</th>
                    <th class="px-4 py-3 text-left font-semibold">Jenis</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                    <th class="w-px px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-emerald-100">
                @forelse ($this->goals as $index => $goal)
                    <tr class="hover:bg-emerald-50/50">
                        <td class="px-4 py-3 text-xs text-zinc-500">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 font-medium">{{ $goal->title }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-600">{{ \Illuminate\Support\Str::limit($goal->description, 80) }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center justify-center rounded bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-700">{{ $goal->sort_order }}</span>
                        </td>
                        <td class="px-4 py-3">
                            @if ($goal->is_priority)
                                <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">Prioritas</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">Biasa</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($goal->is_published)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Publik</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-zinc-500">{{ $goal->published_at?->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex justify-end gap-1">
                                <flux:button size="sm" wire:click="openEdit({{ $goal->id }})" variant="ghost">Edit</flux:button>
                                <flux:button size="sm" wire:click="confirmDelete({{ $goal->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-sm text-zinc-500">Belum ada tujuan kerja.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Add / Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-lg" on-close="closeModal">
        <div class="p-6">
            <h3 class="text-lg font-semibold">{{ $editingId ? 'Edit' : 'Tambah' }} Tujuan Kerja</h3>

            <form wire:submit.prevent="save" class="mt-5 space-y-4">
                <div>
                    <label class="text-sm font-medium">Judul Tujuan</label>
                    <flux:input wire:model="title" class="mt-1 w-full" placeholder="Contoh: Meningkatkan kesejahteraan masyarakat" />
                    @error('title') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium">Deskripsi Singkat</label>
                    <flux:textarea wire:model="description" rows="3" class="mt-1 w-full" placeholder="Penjelasan singkat tujuan kerja ini..." />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Urutan Tampil</label>
                        <flux:input type="number" wire:model="sort_order" class="mt-1 w-full" min="0" />
                        @error('sort_order') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-end">
                        <div class="flex items-center gap-2 pb-1">
                            <input type="checkbox" wire:model="is_published" id="pub" class="rounded text-emerald-600">
                            <label for="pub" class="text-sm">Publikasikan</label>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_priority" id="prio" class="rounded text-amber-600">
                    <label for="prio" class="text-sm font-medium">Tandai sebagai Tujuan Prioritas</label>
                    <span class="text-xs text-amber-600">(akan tampil di tab Prioritas)</span>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <flux:button type="button" wire:click="closeModal" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan Tujuan</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Delete Confirmation --}}
    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-red-100">
                <flux:icon name="trash" class="size-6 text-red-600" />
            </div>
            <h3 class="font-semibold">Hapus Tujuan Kerja?</h3>
            <p class="mt-1 text-sm text-zinc-600">Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-5 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Ya, Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
