<?php

use App\Models\VillagePotential;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Potensi Desa')]
class extends Component
{
    use WithFileUploads;

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $description = '';

    public string $location = '';

    public string $category = 'Sumber Daya Alam';

    public bool $is_published = true;

    public $image;

    public string $confirmDeleteId = '';

    public bool $showDeleteModal = false;

    public array $categories = [
        'Sumber Daya Alam',
        'Peternakan',
        'Pertanian',
        'Pariwisata',
        'Industri/UMKM',
        'Budaya/Kesenian',
    ];

    #[Computed]
    public function potentials()
    {
        return VillagePotential::query()->orderBy('sort_order')->get();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $item = VillagePotential::findOrFail($id);
        $this->editingId = $id;
        $this->title = $item->title;
        $this->description = $item->description ?? '';
        $this->location = $item->location ?? '';
        $this->category = $item->category;
        $this->is_published = $item->is_published;
        $this->image = null;
        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $item = $this->editingId
            ? VillagePotential::findOrFail($this->editingId)
            : new VillagePotential;

        $item->fill([
            'title' => $data['title'],
            'description' => $data['description'],
            'location' => $data['location'] ?? null,
            'category' => $data['category'],
        ]);

        $item->is_published = $this->is_published;

        if (! $item->published_at && $this->is_published) {
            $item->published_at = now();
        }

        if ($this->image) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $item->image_path = $this->image->store('potensi', 'public');
        }

        $item->save();

        $this->toast($this->editingId ? 'Potensi desa diperbarui.' : 'Potensi desa baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $item = VillagePotential::find($this->confirmDeleteId);
        if ($item) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $item->delete();
            $this->toast('Potensi desa dihapus.');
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
        $this->reset(['title', 'description', 'location', 'category', 'image', 'editingId']);
        $this->is_published = true;
        $this->category = 'Sumber Daya Alam';
    }

    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('toast', message: $message, type: $type);
    }
}; ?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-emerald-950">Manajemen Potensi Desa</h1>
            <p class="text-sm text-zinc-500">Kelola potensi desa yang ditampilkan di halaman Profil Desa dengan kategori.</p>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="bg-emerald-600">+ Potensi Baru</flux:button>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-emerald-50 text-emerald-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Judul</th>
                    <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                    <th class="px-4 py-3 text-left font-semibold">Lokasi</th>
                    <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="w-px px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-emerald-100">
                @forelse ($this->potentials as $item)
                    <tr class="hover:bg-emerald-50/50">
                        <td class="px-4 py-3 font-medium">{{ $item->title }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">{{ $item->category }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-zinc-600">{{ $item->location ?: '-' }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-600">{{ \Illuminate\Support\Str::limit($item->description, 60) }}</td>
                        <td class="px-4 py-3">
                            @if ($item->is_published)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Publik</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex justify-end gap-1">
                                <flux:button size="sm" wire:click="openEdit({{ $item->id }})" variant="ghost">Edit</flux:button>
                                <flux:button size="sm" wire:click="confirmDelete({{ $item->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-sm text-zinc-500">Belum ada potensi desa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Modal --}}
    <flux:modal wire:model="showModal" class="max-w-xl" on-close="closeModal">
        <div class="p-6">
            <h3 class="text-lg font-semibold">{{ $editingId ? 'Edit' : 'Tambah' }} Potensi Desa</h3>

            <form wire:submit.prevent="save" class="mt-5 space-y-4">
                <div>
                    <label class="text-sm font-medium">Judul Potensi</label>
                    <flux:input wire:model="title" class="mt-1 w-full" />
                    @error('title') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium">Kategori</label>
                    <x-admin.select wire:model="category" label="Kategori">
                        @foreach ($this->categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </x-admin.select>
                </div>

                <div>
                    <label class="text-sm font-medium">Deskripsi</label>
                    <flux:textarea wire:model="description" rows="3" class="mt-1 w-full" />
                </div>

                <div>
                    <label class="text-sm font-medium">Lokasi</label>
                    <flux:input wire:model="location" placeholder="Contoh: Dusun Kramat" class="mt-1 w-full" />
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_published" id="pub" class="rounded text-emerald-600">
                    <label for="pub" class="text-sm">Publikasikan</label>
                </div>

                <div>
                    <label class="text-sm font-medium">Gambar (opsional)</label>
                    <input type="file" wire:model="image" accept="image/*" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-emerald-700">
                    @error('image') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <flux:button type="button" wire:click="closeModal" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Delete --}}
    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-red-100">
                <flux:icon name="trash" class="size-6 text-red-600" />
            </div>
            <h3 class="font-semibold">Hapus Potensi?</h3>
            <p class="mt-1 text-sm text-zinc-600">Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-5 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Ya, Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
