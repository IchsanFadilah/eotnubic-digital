<?php

use App\Models\PpidDocument;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new
#[Layout('layouts.admin')]
#[Title('PPID')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $category = '';
    public string $description = '';
    public $file;
    public bool $is_published = true;

    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;

    #[Computed]
    public function documents() { return PpidDocument::latest()->get(); }

    public function openCreate() { $this->resetForm(); $this->showModal = true; }
    public function openEdit($id) {
        $d = PpidDocument::findOrFail($id);
        $this->editingId = $id; $this->title = $d->title; $this->category = $d->category; $this->description = $d->description ?? ''; $this->is_published = $d->is_published;
        $this->showModal = true;
    }

    public function save() {
        $data = $this->validate(['title' => 'required', 'category' => 'required']);
        $doc = $this->editingId ? PpidDocument::findOrFail($this->editingId) : new PpidDocument();
        $doc->fill($data); $doc->description = $this->description; $doc->is_published = $this->is_published;
        if ($this->file) $doc->file_path = $this->file->store('ppid', 'public');
        if (!$doc->slug) $doc->slug = \Illuminate\Support\Str::slug($doc->title);
        $doc->save();
        $this->toast('Dokumen PPID disimpan.');
        $this->closeModal();
    }

    public function confirmDelete($id) { $this->confirmDeleteId = $id; $this->showDeleteModal = true; }
    public function delete() {
        $d = PpidDocument::find($this->confirmDeleteId);
        if ($d && $d->file_path) Storage::disk('public')->delete($d->file_path);
        $d?->delete(); $this->toast('Dihapus.'); $this->showDeleteModal = false;
    }

    public function closeModal() { $this->showModal = false; $this->resetForm(); }
    private function resetForm() { $this->reset(['title','category','description','file','editingId']); $this->is_published = true; }
    protected function toast($m, $t='success') { $this->dispatch('toast', message:$m, type:$t); }
}; ?>

<div class="space-y-6">
    <div class="flex justify-between"><h1 class="text-2xl font-semibold">Manajemen PPID</h1><flux:button wire:click="openCreate" variant="primary" class="bg-emerald-600">+ Dokumen</flux:button></div>
    <div class="bg-white border rounded-2xl overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-emerald-50"><tr><th class="p-3 text-left">Judul</th><th class="p-3">Kategori</th><th class="p-3">Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($this->documents as $d)
                <tr class="border-t"><td class="p-3">{{ $d->title }}</td><td class="p-3 text-xs">{{ $d->category }}</td><td class="p-3 text-center">{{ $d->is_published ? 'Publik' : 'Draft' }}</td>
                <td class="p-3 text-right"><flux:button size="sm" wire:click="openEdit({{ $d->id }})" variant="ghost">Edit</flux:button> <flux:button size="sm" wire:click="confirmDelete({{ $d->id }})" variant="ghost" class="text-red-600">Hapus</flux:button></td></tr>
                @empty <tr><td colspan="4" class="p-6 text-center text-sm">Belum ada dokumen PPID.</td></tr> @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal wire:model="showModal" class="max-w-lg">
        <div class="p-6"><h3 class="font-semibold">Dokumen PPID</h3>
        <form wire:submit="save" class="mt-4 space-y-3">
            <flux:input wire:model="title" label="Judul" />
            <flux:input wire:model="category" label="Kategori" />
            <flux:textarea wire:model="description" label="Deskripsi" />
            <input type="file" wire:model="file" class="text-sm">
            <label class="flex gap-2 text-sm"><input type="checkbox" wire:model="is_published"> Publikasikan</label>
            <div class="flex justify-end gap-2"><flux:button type="button" wire:click="$set('showModal',false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button></div>
        </form></div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm"><div class="p-6 text-center"><p class="font-semibold">Hapus dokumen?</p><div class="mt-4 flex justify-center gap-3"><flux:button wire:click="$set('showDeleteModal',false)" variant="ghost">Batal</flux:button><flux:button wire:click="delete" variant="danger">Hapus</flux:button></div></div></flux:modal>
</div>
