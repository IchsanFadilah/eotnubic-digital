<?php

use App\Models\CarouselSlide;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Carousel Hero')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false; public ?int $editingId = null;
    public string $title = ''; public string $subtitle = ''; public string $link = ''; public int $sort_order = 0; public bool $is_active = true;
    public $image;

    public string $confirmDeleteId = ''; public bool $showDeleteModal = false;

    #[Computed] public function slides() { return CarouselSlide::orderBy('sort_order')->get(); }

    public function openCreate(){$this->resetForm();$this->showModal=true;}
    public function openEdit($id){
        $s = CarouselSlide::findOrFail($id);
        $this->editingId = $id; $this->title = $s->title; $this->subtitle = $s->subtitle ?? ''; $this->link = $s->link ?? ''; $this->sort_order = $s->sort_order; $this->is_active = $s->is_active; $this->showModal = true;
    }
    public function save(){
        $data = $this->validate(['title'=>'required']);
        $s = $this->editingId ? CarouselSlide::findOrFail($this->editingId) : new CarouselSlide();
        $s->fill(array_merge($data, ['subtitle'=>$this->subtitle,'link'=>$this->link,'sort_order'=>$this->sort_order,'is_active'=>$this->is_active]));
        if ($this->image) $s->image_path = $this->image->store('carousel','public');
        $s->save();
        $this->toast('Slide carousel disimpan.'); $this->closeModal();
    }
    public function confirmDelete($id){$this->confirmDeleteId=$id;$this->showDeleteModal=true;}
    public function delete(){$s=CarouselSlide::find($this->confirmDeleteId); if($s&&$s->image_path)Storage::disk('public')->delete($s->image_path);$s?->delete();$this->toast('Slide dihapus.');$this->showDeleteModal=false;}
    public function closeModal(){$this->showModal=false;$this->resetForm();}
    private function resetForm(){$this->reset(['title','subtitle','link','image','editingId']);$this->is_active=true;$this->sort_order=0;}
    protected function toast($m,$t='success'){$this->dispatch('toast',message:$m,type:$t);}
}; ?>

<div class="space-y-6">
    <div class="flex justify-between"><h1 class="text-2xl font-semibold tracking-tight">Carousel Hero Beranda</h1><flux:button wire:click="openCreate" variant="primary" class="bg-emerald-600">+ Slide</flux:button></div>

    <div class="grid md:grid-cols-3 gap-4">
        @forelse ($this->slides as $slide)
            <div class="rounded-2xl border bg-white overflow-hidden">
                <div class="aspect-video bg-emerald-100 relative">
                    @if ($slide->image_path)<img src="{{ Storage::disk('public')->url($slide->image_path) }}" class="absolute inset-0 w-full h-full object-cover">@endif
                </div>
                <div class="p-3 text-sm">
                    <div class="font-semibold">{{ $slide->title }}</div>
                    <div class="text-xs text-zinc-500">{{ $slide->subtitle }}</div>
                    <div class="mt-2 flex gap-1">
                        <flux:button size="sm" wire:click="openEdit({{ $slide->id }})" variant="ghost">Edit</flux:button>
                        <flux:button size="sm" wire:click="confirmDelete({{ $slide->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                    </div>
                </div>
            </div>
        @empty <p class="col-span-full text-center py-8 text-zinc-500">Belum ada slide carousel.</p> @endforelse
    </div>

    <flux:modal wire:model="showModal" class="max-w-lg">
        <div class="p-6"><form wire:submit="save" class="space-y-3">
            <flux:input wire:model="title" label="Judul Slide" />
            <flux:input wire:model="subtitle" label="Sub Judul" />
            <flux:input wire:model="link" label="Link (opsional)" />
            <div class="grid grid-cols-2 gap-3"><flux:input type="number" wire:model="sort_order" label="Urutan" /><label class="flex items-center gap-2 pt-5 text-sm"><input type="checkbox" wire:model="is_active"> Aktif</label></div>
            <input type="file" wire:model="image" accept="image/*" class="text-sm" />
            <div class="flex justify-end gap-2 pt-2"><flux:button type="button" wire:click="$set('showModal',false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan Slide</flux:button></div>
        </form></div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm"><div class="p-6 text-center"><p class="font-semibold">Hapus slide?</p><div class="mt-4 flex justify-center gap-3"><flux:button wire:click="$set('showDeleteModal',false)" variant="ghost">Batal</flux:button><flux:button wire:click="delete" variant="danger">Hapus</flux:button></div></div></flux:modal>
</div>
