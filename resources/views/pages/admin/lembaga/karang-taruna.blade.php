<?php

use App\Enums\InstitutionType;
use App\Models\Institution;
use App\Models\InstitutionActivity;
use App\Models\InstitutionOfficer;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.admin')]
#[Title('Karang Taruna')]
class extends Component
{
    public string $name = '';

    public string $profile = '';

    public string $vision = '';

    public string $mission = '';

    public string $contact_phone = '';

    public string $contact_email = '';
    public bool $is_published = true;

    public bool $showOfficerModal = false;

    public ?int $editingOfficerId = null;

    public string $officerName = '';

    public string $officerPos = 'Ketua';

    public int $officerSort = 10;

    public bool $showActivityModal = false;

    public ?int $editingActivityId = null;

    public string $activityTitle = '';

    public string $activityDesc = '';

    public string $activityDate = '';

    public string $confirmDeleteId = '';

    public bool $showDeleteModal = false;

    public string $deleteType = '';

    #[Computed]
    public function institution()
    {
        return Institution::where('type', InstitutionType::KarangTaruna)->first();
    }

    #[Computed]
    public function officers()
    {
        return $this->institution?->officers()->orderBy('sort_order')->get() ?? collect();
    }

    #[Computed]
    public function activities()
    {
        return $this->institution?->activities()->orderBy('date', 'desc')->get() ?? collect();
    }

    public function mount(): void
    {
        if ($i = $this->institution) {
            $this->name = $i->name;
            $this->profile = $i->profile ?? '';
            $this->vision = $i->vision ?? '';
            $this->mission = $i->mission ?? '';
            $this->contact_phone = $i->contact_phone ?? '';
            $this->contact_email = $i->contact_email ?? '';
            $this->is_published = $i->is_published ?? true;
        }
    }

    public function saveProfile(): void
    {
        $this->validate(['name' => 'required|string|max:255']);
        Institution::updateOrCreate(['type' => InstitutionType::KarangTaruna->value], [
            'name' => $this->name, 'profile' => $this->profile, 'vision' => $this->vision, 'mission' => $this->mission,
            'contact_phone' => $this->contact_phone, 'contact_email' => $this->contact_email, 'is_published' => $this->is_published,
        ]);
        $this->toast('Profil Karang Taruna disimpan.');
    }

    public function openOfficerCreate()
    {
        $this->resetOfficer();
        $this->showOfficerModal = true;
    }

    public function openOfficerEdit($id)
    {
        $o = InstitutionOfficer::findOrFail($id);
        $this->editingOfficerId = $id;
        $this->officerName = $o->name;
        $this->officerPos = $o->position;
        $this->officerSort = $o->sort_order ?? 10;
        $this->showOfficerModal = true;
    }

    public function saveOfficer()
    {
        $this->validate(['officerName' => 'required', 'officerPos' => 'required']);
        $inst = $this->institution;
        if (! $inst) {
            return;
        }
        if ($this->editingOfficerId) {
            InstitutionOfficer::find($this->editingOfficerId)->update(['name' => $this->officerName, 'position' => $this->officerPos, 'sort_order' => $this->officerSort]);
        } else {
            InstitutionOfficer::create(['institution_id' => $inst->id, 'name' => $this->officerName, 'position' => $this->officerPos, 'sort_order' => $this->officerSort]);
        }
        $this->toast('Pengurus disimpan.');
        $this->showOfficerModal = false;
        $this->resetOfficer();
    }

    public function openActivityCreate()
    {
        $this->resetActivity();
        $this->showActivityModal = true;
    }

    public function openActivityEdit($id)
    {
        $a = InstitutionActivity::findOrFail($id);
        $this->editingActivityId = $id;
        $this->activityTitle = $a->title;
        $this->activityDesc = $a->description ?? '';
        $this->activityDate = $a->date?->format('Y-m-d') ?? now()->format('Y-m-d');
        $this->showActivityModal = true;
    }

    public function saveActivity()
    {
        $this->validate(['activityTitle' => 'required', 'activityDate' => 'required|date']);
        $inst = $this->institution;
        if (! $inst) {
            return;
        }
        if ($this->editingActivityId) {
            InstitutionActivity::find($this->editingActivityId)->update(['title' => $this->activityTitle, 'description' => $this->activityDesc, 'date' => $this->activityDate]);
        } else {
            InstitutionActivity::create(['institution_id' => $inst->id, 'title' => $this->activityTitle, 'description' => $this->activityDesc, 'date' => $this->activityDate]);
        }
        $this->toast('Kegiatan disimpan.');
        $this->showActivityModal = false;
        $this->resetActivity();
    }

    public function confirmDeleteOfficer($id)
    {
        $this->confirmDeleteId = $id;
        $this->deleteType = 'officer';
        $this->showDeleteModal = true;
    }

    public function confirmDeleteActivity($id)
    {
        $this->confirmDeleteId = $id;
        $this->deleteType = 'activity';
        $this->showDeleteModal = true;
    }

    public function deleteConfirmed()
    {
        if ($this->deleteType === 'officer') {
            InstitutionOfficer::find($this->confirmDeleteId)?->delete();
        } else {
            InstitutionActivity::find($this->confirmDeleteId)?->delete();
        }
        $this->toast('Data dihapus.');
        $this->showDeleteModal = false;
    }

    private function resetOfficer()
    {
        $this->editingOfficerId = null;
        $this->officerName = '';
        $this->officerPos = 'Ketua';
        $this->officerSort = 10;
    }

    private function resetActivity()
    {
        $this->editingActivityId = null;
        $this->activityTitle = '';
        $this->activityDesc = '';
        $this->activityDate = now()->format('Y-m-d');
    }

    protected function toast($m, $t = 'success')
    {
        $this->dispatch('toast', message: $m, type: $t);
    }
}; ?>

<div class="space-y-6">
    <h1 class="text-2xl font-semibold">Manajemen Karang Taruna</h1>

    <div class="rounded-2xl border bg-white p-6">
        <h3 class="font-semibold mb-3">Profil Lembaga</h3>
        <form wire:submit="saveProfile" class="grid gap-4">
            <flux:input wire:model="name" label="Nama Lembaga" />
            <flux:textarea wire:model="profile" label="Profil" rows="4" />
            <div class="grid grid-cols-2 gap-4"><flux:input wire:model="vision" label="Visi" /><flux:input wire:model="mission" label="Misi" /></div>
            <div class="grid grid-cols-2 gap-4"><flux:input wire:model="contact_phone" label="Telepon" /><flux:input wire:model="contact_email" label="Email" /></div>
            <div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" wire:model="is_published" class="rounded text-emerald-600"> Publikasikan (tampil di halaman public)
                </label>
            </div>
            <flux:button type="submit" variant="primary" class="bg-emerald-600 w-fit">Simpan Profil</flux:button>
        </form>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="rounded-2xl border bg-white p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Struktur Pengurus</h3>
                <flux:button wire:click="openOfficerCreate" size="sm" variant="primary" class="bg-emerald-600">+ Pengurus</flux:button>
            </div>
            @forelse ($this->officers as $o)
                <div class="flex justify-between items-center py-1.5 border-b text-sm">
                    <span>{{ $o->name }} — <span class="text-emerald-700">{{ $o->position }}</span></span>
                    <div class="flex gap-1">
                        <flux:button size="xs" wire:click="openOfficerEdit({{ $o->id }})" variant="ghost">Edit</flux:button>
                        <flux:button size="xs" wire:click="confirmDeleteOfficer({{ $o->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500 py-2">Belum ada pengurus.</p>
            @endforelse
        </div>

        <div class="rounded-2xl border bg-white p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Program / Kegiatan</h3>
                <flux:button wire:click="openActivityCreate" size="sm" variant="primary" class="bg-emerald-600">+ Kegiatan</flux:button>
            </div>
            @forelse ($this->activities as $a)
                <div class="flex justify-between items-start py-1.5 border-b text-sm">
                    <div>
                        <div>{{ $a->title }}</div>
                        <div class="text-xs text-zinc-500">{{ $a->date?->format('d M Y') }}</div>
                    </div>
                    <div class="flex gap-1">
                        <flux:button size="xs" wire:click="openActivityEdit({{ $a->id }})" variant="ghost">Edit</flux:button>
                        <flux:button size="xs" wire:click="confirmDeleteActivity({{ $a->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                    </div>
                </div>
            @empty
                <p class="text-sm text-zinc-500 py-2">Belum ada kegiatan.</p>
            @endforelse
        </div>
    </div>

    <flux:modal wire:model="showOfficerModal" class="max-w-md">
        <div class="p-6">
            <h3 class="font-semibold mb-4">{{ $editingOfficerId ? 'Edit' : 'Tambah' }} Pengurus</h3>
            <form wire:submit="saveOfficer" class="space-y-4">
                <flux:input wire:model="officerName" label="Nama Lengkap" />
                <div class="grid grid-cols-2 gap-4">
                    <flux:input wire:model="officerPos" label="Jabatan" />
                    <flux:input type="number" wire:model="officerSort" label="Urutan" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <flux:button type="button" wire:click="$set('showOfficerModal', false)" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <flux:modal wire:model="showActivityModal" class="max-w-md">
        <div class="p-6">
            <h3 class="font-semibold mb-4">{{ $editingActivityId ? 'Edit' : 'Tambah' }} Kegiatan</h3>
            <form wire:submit="saveActivity" class="space-y-4">
                <flux:input wire:model="activityTitle" label="Judul Kegiatan" />
                <flux:input type="date" wire:model="activityDate" label="Tanggal" />
                <flux:textarea wire:model="activityDesc" label="Deskripsi" rows="3" />
                <div class="flex justify-end gap-2 pt-2">
                    <flux:button type="button" wire:click="$set('showActivityModal', false)" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <p class="font-semibold">Hapus data ini?</p>
            <div class="mt-4 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="deleteConfirmed" variant="danger">Ya, Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>