<?php

use App\Models\JdihDocument;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

new
#[Layout('layouts.admin')]
#[Title('JDIH')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false; public ?int $editingId = null;
    public string $title = ''; public string $number = ''; public string $year = ''; public string $type = 'Peraturan Desa';
    public string $description = ''; public $file; public bool $is_published = true;

    public string $confirmDeleteId = ''; public bool $showDeleteModal = false;

    #[Computed] public function documents() { return JdihDocument::latest()->get(); }

    public function openCreate() { $this->resetForm(); $this->showModal = true; }
    public function openEdit($id) {
        $d = JdihDocument::findOrFail($id);
        $this->editingId = $id; $this->title = $d->title; $this->number = $d->number; $this->year = $d->year; $this->type = $d->type; $this->description = $d->description ?? ''; $this->is_published = $d->is_published; $this->showModal = true;
    }
    public function save() {
        $data = $this->validate(['title'=>'required','number'=>'required','year'=>'required']);
        $d = $this->editingId ? JdihDocument::findOrFail($this->editingId) : new JdihDocument();
        $d->fill(array_merge($data, ['type'=>$this->type, 'description'=>$this->description, 'is_published'=>$this->is_published]));
        if ($this->file) $d->file_path = $this->file->store('jdih','public');
        if (!$d->slug) $d->slug = \Illuminate\Support\Str::slug($d->title);
        $d->save();
        $this->toast('Produk hukum disimpan.'); $this->closeModal();
    }
    public function confirmDelete($id){$this->confirmDeleteId=$id;$this->showDeleteModal=true;}
    public function delete(){ $d=JdihDocument::find($this->confirmDeleteId); if($d&&$d->file_path)Storage::disk('public')->delete($d->file_path); $d?->delete(); $this->toast('Dihapus.'); $this->showDeleteModal=false; }
    public function closeModal(){$this->showModal=false;$this->resetForm();}
    private function resetForm(){$this->reset(['title','number','year','type','description','file','editingId']);$this->is_published=true;}
    protected function toast($m,$t='success'){$this->dispatch('toast',message:$m,type:$t);}
}; ?>

<div class="space-y-6">
    <div class="flex justify-between"><h1 class="text-2xl font-semibold">JDIH - Produk Hukum Desa</h1><flux:button wire:click="openCreate" variant="primary" class="bg-emerald-600">+ Produk Hukum</flux:button></div>
    <div class="bg-white border rounded-2xl">
        <table class="min-w-full text-sm"><thead class="bg-emerald-50"><tr><th class="p-3 text-left">Nomor / Judul</th><th class="p-3">Jenis</th><th class="p-3">Tahun</th><th></th></tr></thead>
        <tbody>@forelse($this->documents as $d)<tr class="border-t"><td class="p-3">{{ $d->number }} — {{ $d->title }}</td><td class="p-3 text-xs">{{ $d->type }}</td><td class="p-3">{{ $d->year }}</td>
        <td class="p-3 text-right"><flux:button size="sm" wire:click="openEdit({{ $d->id }})" variant="ghost">Edit</flux:button> <flux:button size="sm" wire:click="confirmDelete({{ $d->id }})" variant="ghost" class="text-red-600">Hapus</flux:button></td></tr>@empty<tr><td colspan="4" class="p-8 text-center">Belum ada produk hukum.</td></tr>@endforelse</tbody></table>
    </div>

    <flux:modal wire:model="showModal" class="max-w-lg">
        <div class="p-6"><form wire:submit="save" class="space-y-3">
            <flux:input wire:model="title" label="Judul" />
            <div class="grid grid-cols-3 gap-3"><flux:input wire:model="number" label="Nomor" /><flux:input wire:model="year" label="Tahun" /><flux:input wire:model="type" label="Jenis" /></div>
            <flux:textarea wire:model="description" label="Deskripsi Singkat" />
            <input type="file" wire:model="file" class="text-sm" />
            <label class="inline-flex items-center gap-2 text-sm"><input type="checkbox" wire:model="is_published"> Publikasikan</label>
            <div class="pt-3 flex justify-end gap-2"><flux:button type="button" wire:click="$set('showModal', false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button></div>
        </form></div>
    </flux:modal>
    <flux:modal wire:model="showDeleteModal" class="max-w-sm"><div class="p-6 text-center"><p class="font-semibold">Hapus produk hukum?</p><div class="mt-4 flex justify-center gap-3"><flux:button wire:click="$set('showDeleteModal',false)" variant="ghost">Batal</flux:button><flux:button wire:click="delete" variant="danger">Hapus</flux:button></div></div></flux:modal>
</div>
