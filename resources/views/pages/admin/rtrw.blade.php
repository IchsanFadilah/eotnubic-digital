<?php

use App\Models\RwUnit;
use App\Models\RtUnit;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.admin')]
#[Title('Manajemen RT / RW')]
class extends Component {
    public bool $showRwModal = false; public ?int $editingRw = null;
    public string $rw_name = ''; public string $chairman = ''; public int $rt_count = 4; public int $sort_order = 1;

    public bool $showRtModal = false; public ?int $editingRt = null; public ?int $rwIdForRt = null;
    public string $rt_name = ''; public string $rt_chairman = ''; public int $rt_pop = 0; public int $rt_sort_order = 0;

    public string $confirmDeleteId = ''; public bool $showDeleteModal = false; public string $deleteType = '';

    #[Computed] 
    public function rwUnits() { 
        return RwUnit::with(['rtUnits' => fn($q) => $q->orderBy('created_at')])
            ->withSum('rtUnits', 'population')
            ->orderBy('sort_order')
            ->get(); 
    }

    public function openRwCreate(){ 
        $this->resetRw(); 
        $maxOrder = RwUnit::max('sort_order') ?? 0;
        $this->sort_order = $maxOrder + 1; 
        $this->showRwModal = true; 
    }
    public function openRwEdit($id){
        $rw = RwUnit::findOrFail($id);
        $this->editingRw = $id; $this->rw_name = $rw->name; $this->chairman = $rw->chairman_name; $this->rt_count = $rw->rt_count; $this->sort_order = $rw->sort_order; $this->showRwModal = true;
    }
    public function saveRw(){
        $data = $this->validate(['rw_name'=>'required']);
        $rw = $this->editingRw ? RwUnit::find($this->editingRw) : new RwUnit();
        $rw->fill(['name'=>$this->rw_name, 'chairman_name'=>$this->chairman, 'rt_count'=>$this->rt_count, 'sort_order'=>$this->sort_order]);
        $rw->save();
        $this->toast('RW disimpan.'); $this->showRwModal = false;
    }

    public function openRtCreate($rwId){ 
        $this->rwIdForRt = $rwId; 
        $this->resetRt(); 
        $maxOrder = RtUnit::where('rw_unit_id', $rwId)->max('sort_order') ?? 0;
        $this->rt_sort_order = $maxOrder + 1; 
        $this->showRtModal = true; 
    }
    public function openRtEdit($id){
        $rt = RtUnit::findOrFail($id); $this->editingRt = $id; $this->rwIdForRt = $rt->rw_unit_id; $this->rt_name = $rt->name; $this->rt_chairman = $rt->chairman_name; $this->rt_pop = $rt->population; $this->rt_sort_order = $rt->sort_order ?? 0; $this->showRtModal = true;
    }
    public function saveRt(){
        $data = $this->validate(['rt_name'=>'required']);
        $rt = $this->editingRt ? RtUnit::find($this->editingRt) : new RtUnit();
        $rt->fill(['rw_unit_id' => $this->rwIdForRt, 'name'=>$this->rt_name, 'chairman_name'=>$this->rt_chairman, 'population'=>$this->rt_pop, 'sort_order' => $this->rt_sort_order]);
        $rt->save();
        $this->toast('RT disimpan.'); $this->showRtModal = false;
    }

    public function confirmDelete($id, $type){ $this->confirmDeleteId=$id; $this->deleteType=$type; $this->showDeleteModal=true; }
    public function delete(){
        if($this->deleteType==='rw') RwUnit::find($this->confirmDeleteId)?->delete();
        else RtUnit::find($this->confirmDeleteId)?->delete();
        $this->toast('Data dihapus.'); $this->showDeleteModal = false;
    }

    private function resetRw(){ $this->reset(['rw_name','chairman','rt_count','sort_order','editingRw']); }
    private function resetRt(){ $this->reset(['rt_name','rt_chairman','rt_pop','rt_sort_order','editingRt']); }

    protected function toast($m, $t='success'){ $this->dispatch('toast', message:$m, type:$t); }
}; ?>

<div class="space-y-6">
    <div class="flex justify-between"><h1 class="text-2xl font-semibold tracking-tight">Manajemen RT / RW</h1><flux:button wire:click="openRwCreate" variant="primary" class="bg-emerald-600">+ RW Baru</flux:button></div>

    @foreach ($this->rwUnits as $rw)
        <div class="rounded-2xl border bg-white p-4">
            <div class="flex justify-between items-center mb-3">
                <div><span class="font-bold text-lg text-emerald-900">{{ $rw->name }}</span> <span class="text-xs text-emerald-600">Ketua: {{ $rw->chairman_name }}</span></div>
                <div class="flex gap-1 text-xs">
                    <flux:button size="sm" wire:click="openRwEdit({{ $rw->id }})" variant="ghost">Edit RW</flux:button>
                    <flux:button size="sm" wire:click="openRtCreate({{ $rw->id }})" variant="ghost">+ RT</flux:button>
                    <flux:button size="sm" wire:click="confirmDelete({{ $rw->id }}, 'rw')" variant="ghost" class="text-red-600">Hapus RW</flux:button>
                </div>
            </div>
            <div class="text-xs mb-2 text-emerald-600">{{ $rw->rtUnits->count() }} RT • {{ $rw->rt_units_sum_population ?? 0 }} jiwa</div>
            <table class="w-full text-sm border border-emerald-100 rounded-lg overflow-hidden">
                <thead>
                    <tr class="bg-emerald-50 text-emerald-700">
                        <th class="px-3 py-1.5 text-center font-medium w-8">No</th>
                        <th class="px-3 py-1.5 text-left font-medium">RT</th>
                        <th class="px-3 py-1.5 text-left font-medium">Ketua RT</th>
                        <th class="px-3 py-1.5 text-right font-medium">Jumlah Penduduk</th>
                        <th class="px-3 py-1.5 w-px"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100">
                    @foreach ($rw->rtUnits as $rt)
                        <tr>
                            <td class="px-3 py-1.5 text-center text-emerald-600 font-medium">{{ $loop->iteration }}</td>
                            <td class="px-3 py-1.5 font-medium">{{ $rt->name }}</td>
                            <td class="px-3 py-1.5">{{ $rt->chairman_name }}</td>
                            <td class="px-3 py-1.5 text-right">{{ $rt->population }} jiwa</td>
                            <td class="px-3 py-1.5 text-right">
                                <div class="flex gap-1 justify-end">
                                    <flux:button size="xs" wire:click="openRtEdit({{ $rt->id }})" variant="ghost">Edit</flux:button>
                                    <flux:button size="xs" wire:click="confirmDelete({{ $rt->id }}, 'rt')" variant="ghost" class="text-red-600">Hapus</flux:button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    <flux:modal wire:model="showRwModal" class="max-w-md"><div class="p-6"><form wire:submit="saveRw" class="space-y-3">
        <flux:input wire:model="rw_name" label="Nama RW" /><flux:input wire:model="chairman" label="Nama Ketua RW" />
        <div class="grid grid-cols-2 gap-3">
            <flux:input type="number" wire:model="rt_count" label="Jumlah RT" />
            <flux:input type="number" wire:model="sort_order" label="Nomor Urut" />
        </div>
        <div class="text-xs text-emerald-600">Jumlah Penduduk RW akan dihitung otomatis dari total penduduk semua RT di RW ini.</div>
        <div class="flex justify-end gap-2 pt-3"><flux:button type="button" wire:click="$set('showRwModal',false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan RW</flux:button></div>
    </form></div></flux:modal>

    <flux:modal wire:model="showRtModal" class="max-w-md"><div class="p-6"><form wire:submit="saveRt" class="space-y-3">
        <flux:input wire:model="rt_name" label="Nama RT" />
        <flux:input wire:model="rt_chairman" label="Ketua RT" />
        <div class="grid grid-cols-2 gap-3">
            <flux:input type="number" wire:model="rt_pop" label="Jumlah Penduduk" />
            <flux:input type="number" wire:model="rt_sort_order" label="Nomor Urut" />
        </div>
        <div class="flex justify-end gap-2 pt-3"><flux:button type="button" wire:click="$set('showRtModal',false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan RT</flux:button></div>
    </form></div></flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm"><div class="p-6 text-center"><p class="font-semibold">Hapus?</p><div class="mt-4 flex justify-center gap-3"><flux:button wire:click="$set('showDeleteModal',false)" variant="ghost">Batal</flux:button><flux:button wire:click="delete" variant="danger">Hapus</flux:button></div></div></flux:modal>
</div>
