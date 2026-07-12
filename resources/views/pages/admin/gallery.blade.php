<?php

use App\Enums\GalleryMediaType;
use App\Models\GalleryItem;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Galeri')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $title = '';
    public string $category = 'Kegiatan';
    public string $media_type = 'image';
    public bool $is_published = true;
    public $file;

    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;

    #[Computed]
    public function items() { return GalleryItem::query()->orderBy('sort_order')->get(); }

    public function openCreate() { $this->resetForm(); $this->showModal = true; }
    public function openEdit($id) {
        $g = GalleryItem::findOrFail($id);
        $this->editingId = $id;
        $this->title = $g->title;
        $this->category = $g->category;
        $this->media_type = $g->media_type->value ?? 'image';
        $this->is_published = $g->is_published;
        $this->showModal = true;
    }

    public function save() {
        $data = $this->validate(['title' => 'required|string', 'category' => 'required']);
        $item = $this->editingId ? GalleryItem::findOrFail($this->editingId) : new GalleryItem();
        $item->fill($data);
        $item->is_published = $this->is_published;
        $item->media_type = GalleryMediaType::from($this->media_type);

        if ($this->file) {
            $path = $this->file->store('gallery', 'public');
            $item->file_path = $path;
        }
        if (!$item->sort_order) $item->sort_order = 0;
        $item->save();

        $this->toast('Item galeri disimpan.');
        $this->closeModal();
    }

    public function confirmDelete($id) { $this->confirmDeleteId = $id; $this->showDeleteModal = true; }
    public function delete() {
        $g = GalleryItem::find($this->confirmDeleteId);
        if ($g && $g->file_path) Storage::disk('public')->delete($g->file_path);
        $g?->delete();
        $this->toast('Item galeri dihapus.');
        $this->showDeleteModal = false;
    }

    public function closeModal() { $this->showModal = false; $this->resetForm(); }
    private function resetForm() { $this->reset(['title','category','file','editingId']); $this->is_published = true; }

    protected function toast($m, $t='success') { $this->dispatch('toast', message:$m, type:$t); }
}; ?>

<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold">Manajemen Galeri</h1>
        <flux:button wire:click="openCreate" variant="primary" class="bg-emerald-600">+ Tambah Media</flux:button>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @forelse ($this->items as $item)
            <div class="rounded-2xl border overflow-hidden bg-white">
                <div class="aspect-video bg-emerald-50 flex items-center justify-center">
                    @if ($item->media_type->value === 'image' && $item->file_path)
                        <img src="{{ Storage::disk('public')->url($item->file_path) }}" class="max-h-full object-cover">
                    @else
                        <span class="text-emerald-400">Video / Media</span>
                    @endif
                </div>
                <div class="p-3 text-sm flex justify-between">
                    <div>{{ $item->title }} <span class="text-[10px] text-zinc-400">({{ $item->category }})</span></div>
                    <div class="flex gap-1">
                        <flux:button size="xs" wire:click="openEdit({{ $item->id }})" variant="ghost">Edit</flux:button>
                        <flux:button size="xs" wire:click="confirmDelete({{ $item->id }})" variant="ghost" class="text-red-600">×</flux:button>
                    </div>
                </div>
            </div>
        @empty
            <p class="col-span-full text-center py-10 text-zinc-500">Belum ada item galeri.</p>
        @endforelse
    </div>

    <flux:modal wire:model="showModal" class="max-w-md">
        <div class="p-6">
            <h3 class="font-semibold mb-4">Item Galeri</h3>
            <form wire:submit="save" class="space-y-4">
                <flux:input wire:model="title" label="Judul" />
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs">Kategori</label>
                        <input wire:model="category" class="w-full border rounded px-3 py-2 text-sm" list="cats">
                        <datalist id="cats"><option>Kegiatan</option><option>Budaya</option><option>Infrastruktur</option><option>Kesehatan</option><option>Ekonomi</option><option>Alam</option></datalist>
                    </div>
                    <div>
                        <x-admin.select wire:model="media_type" label="Tipe">
                            <option value="image">Gambar</option>
                            <option value="video">Video</option>
                        </x-admin.select>
                    </div>
                </div>
                <input type="file" wire:model="file" class="text-sm">
                <label class="flex gap-2 text-sm"><input type="checkbox" wire:model="is_published"> Publikasikan</label>
                <div class="flex justify-end gap-2">
                    <flux:button type="button" wire:click="$set('showModal',false)" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <p class="font-semibold">Hapus item galeri?</p>
            <div class="mt-4 flex justify-center gap-2">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
