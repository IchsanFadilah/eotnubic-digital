<?php

use App\Models\PopulationStatistic;
use App\Models\PopulationDemographic;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.admin')]
#[Title('Data Penduduk')]
class extends Component {
    public bool $showStatModal = false; public ?int $editingStat = null;
    public string $label = ''; public string $value = ''; public string $unit = ''; public int $sort_order = 0;

    public bool $showDemoModal = false; public ?int $editingDemo = null;
    public string $category = ''; public int $male = 0; public int $female = 0;

    public string $confirmDeleteId = ''; public bool $showDeleteModal = false; public string $deleteType = '';

    public string $activeTab = 'statistik';

    #[Computed] public function stats() { return PopulationStatistic::orderBy('sort_order')->get(); }
    #[Computed] public function demographics() { return PopulationDemographic::all(); }

    public function openStatCreate() { $this->resetStat(); $this->showStatModal = true; }
    public function openStatEdit($id) {
        $s = PopulationStatistic::findOrFail($id);
        $this->editingStat = $id; $this->label = $s->label; $this->value = $s->value; $this->unit = $s->unit ?? ''; $this->sort_order = $s->sort_order; $this->showStatModal = true;
    }
    public function saveStat() {
        $data = $this->validate(['label'=>'required','value'=>'required']);
        $s = $this->editingStat ? PopulationStatistic::find($this->editingStat) : new PopulationStatistic();
        $s->fill(array_merge($data, ['unit'=>$this->unit, 'sort_order'=>$this->sort_order])); $s->save();
        $this->toast('Statistik diperbarui.'); $this->showStatModal = false;
    }

    public function openDemoCreate() { $this->resetDemo(); $this->showDemoModal = true; }
    public function openDemoEdit($id) {
        $d = PopulationDemographic::findOrFail($id);
        $this->editingDemo = $id; $this->category = $d->category; $this->male = $d->male; $this->female = $d->female; $this->showDemoModal = true;
    }
    public function saveDemo() {
        $data = $this->validate(['category'=>'required']);
        $d = $this->editingDemo ? PopulationDemographic::find($this->editingDemo) : new PopulationDemographic();
        $d->fill(['category'=>$this->category, 'male'=>$this->male, 'female'=>$this->female, 'total' => $this->male + $this->female]);
        $d->save();
        $this->toast('Demografi diperbarui.'); $this->showDemoModal = false;
    }

    public function confirmDelete($id, $type) { $this->confirmDeleteId = $id; $this->deleteType = $type; $this->showDeleteModal = true; }
    public function delete() {
        if ($this->deleteType === 'stat') PopulationStatistic::find($this->confirmDeleteId)?->delete();
        else PopulationDemographic::find($this->confirmDeleteId)?->delete();
        $this->toast('Data dihapus.'); $this->showDeleteModal = false;
    }

    private function resetStat() { $this->reset(['label','value','unit','sort_order','editingStat']); }
    private function resetDemo() { $this->reset(['category','male','female','editingDemo']); }

    protected function toast($m, $t='success') { $this->dispatch('toast', message:$m, type:$t); }
}; ?>

<div class="space-y-6">
    <div class="flex justify-between">
        <h1 class="text-2xl font-semibold tracking-tight">Data Penduduk &amp; Statistik</h1>
    </div>

    {{-- Tabs --}}
    <div class="border-b border-emerald-200">
        <nav class="flex -mb-px space-x-6" aria-label="Tabs">
            <button
                type="button"
                wire:click="$set('activeTab', 'statistik')"
                class="px-1 py-3 text-sm font-medium border-b-2 transition-colors focus:outline-none {{ $activeTab === 'statistik' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Statistik Utama
            </button>
            <button
                type="button"
                wire:click="$set('activeTab', 'demografi')"
                class="px-1 py-3 text-sm font-medium border-b-2 transition-colors focus:outline-none {{ $activeTab === 'demografi' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                Demografi Usia
            </button>
        </nav>
    </div>

    {{-- Statistik Tab --}}
    @if ($activeTab === 'statistik')
        <div>
            <div class="flex justify-between mb-2">
                <div class="font-semibold text-emerald-800">Statistik Utama</div>
                <flux:button size="sm" wire:click="openStatCreate" variant="primary" class="bg-emerald-600">+ Stat</flux:button>
            </div>
            <div class="bg-white border rounded-2xl overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-emerald-50">
                        <tr>
                            <th class="p-3 text-left">Label</th>
                            <th class="p-3">Nilai</th>
                            <th class="p-3">Satuan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->stats as $s)
                            <tr class="border-t">
                                <td class="p-3 font-medium">{{ $s->label }}</td>
                                <td class="p-3">{{ $s->value }}</td>
                                <td class="p-3 text-xs">{{ $s->unit }}</td>
                                <td class="p-3 text-right">
                                    <flux:button size="sm" wire:click="openStatEdit({{ $s->id }})" variant="ghost">Edit</flux:button>
                                    <flux:button size="sm" wire:click="confirmDelete({{ $s->id }}, 'stat')" variant="ghost" class="text-red-600">Hapus</flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-6 text-center">Belum ada statistik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Demografi Tab --}}
    @if ($activeTab === 'demografi')
        <div>
            <div class="flex justify-between mb-2">
                <div class="font-semibold text-emerald-800">Demografi Usia</div>
                <flux:button size="sm" wire:click="openDemoCreate" variant="primary" class="bg-emerald-600">+ Kelompok Usia</flux:button>
            </div>
            <div class="bg-white border rounded-2xl">
                <table class="min-w-full text-sm">
                    <thead class="bg-emerald-50">
                        <tr>
                            <th class="p-3 text-left">Kelompok Usia</th>
                            <th class="p-3">Laki-laki</th>
                            <th class="p-3">Perempuan</th>
                            <th class="p-3">Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($this->demographics as $d)
                            <tr class="border-t">
                                <td class="p-3">{{ $d->category }}</td>
                                <td class="p-3">{{ $d->male }}</td>
                                <td class="p-3">{{ $d->female }}</td>
                                <td class="p-3 font-semibold">{{ $d->total }}</td>
                                <td class="p-3 text-right">
                                    <flux:button size="sm" wire:click="openDemoEdit({{ $d->id }})" variant="ghost">Edit</flux:button>
                                    <flux:button size="sm" wire:click="confirmDelete({{ $d->id }}, 'demo')" variant="ghost" class="text-red-600">Hapus</flux:button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-6 text-center">Belum ada data demografi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <flux:modal wire:model="showStatModal" class="max-w-md"><div class="p-6"><form wire:submit="saveStat" class="space-y-3">
        <flux:input wire:model="label" label="Label" /><div class="grid grid-cols-2 gap-3"><flux:input wire:model="value" label="Nilai" /><flux:input wire:model="unit" label="Satuan" /></div>
        <flux:input type="number" wire:model="sort_order" label="Urutan" />
        <div class="flex justify-end gap-2 pt-2"><flux:button type="button" wire:click="$set('showStatModal',false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button></div>
    </form></div></flux:modal>

    <flux:modal wire:model="showDemoModal" class="max-w-md"><div class="p-6"><form wire:submit="saveDemo" class="space-y-3">
        <flux:input wire:model="category" label="Kelompok Usia" /><div class="grid grid-cols-2 gap-3"><flux:input type="number" wire:model="male" label="Laki-laki" /><flux:input type="number" wire:model="female" label="Perempuan" /></div>
        <div class="flex justify-end gap-2"><flux:button type="button" wire:click="$set('showDemoModal',false)" variant="ghost">Batal</flux:button><flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button></div>
    </form></div></flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm"><div class="p-6 text-center"><p class="font-semibold">Hapus data?</p><div class="mt-4 flex justify-center gap-3"><flux:button wire:click="$set('showDeleteModal',false)" variant="ghost">Batal</flux:button><flux:button wire:click="delete" variant="danger">Hapus</flux:button></div></div></flux:modal>
</div>
