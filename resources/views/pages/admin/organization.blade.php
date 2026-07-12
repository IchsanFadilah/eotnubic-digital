<?php

use App\Enums\OrganizationRole;
use App\Models\OrganizationMember;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Struktur Organisasi')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $name = '';
    public string $position = '';
    public string $role = '';
    public string $bio = '';
    public int $sort_order = 0;
    public bool $is_active = true;
    public $photo;

    public ?string $currentPhoto = null;

    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;

    #[Computed]
    public function members()
    {
        return OrganizationMember::query()->orderBy('sort_order')->get();
    }

    #[Computed]
    public function kepalaDesa()
    {
        return $this->members->firstWhere(fn ($m) => $m->role === OrganizationRole::KepalaDesa);
    }

    #[Computed]
    public function staff()
    {
        return $this->members->filter(fn ($m) => $m->role !== OrganizationRole::KepalaDesa);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string'],
            'bio' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ];
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $member = OrganizationMember::findOrFail($id);
        $this->editingId = $id;
        $this->name = $member->name;
        $this->position = $member->position;
        $this->role = $member->role instanceof OrganizationRole ? $member->role->value : (string) $member->role;
        $this->bio = $member->bio ?? '';
        $this->sort_order = $member->sort_order;
        $this->is_active = $member->is_active;
        $this->currentPhoto = $member->photo_path ? Storage::disk('public')->url($member->photo_path) : null;
        $this->photo = null;
        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate();

        if ($this->editingId) {
            $member = OrganizationMember::findOrFail($this->editingId);
        } else {
            $member = new OrganizationMember();
        }

        $member->fill([
            'name' => $data['name'],
            'position' => $data['position'],
            'role' => $data['role'],
            'bio' => $data['bio'],
            'sort_order' => (int) ($data['sort_order'] ?? 0),
            'is_active' => $this->is_active,
        ]);

        if ($this->photo) {
            if ($member->photo_path) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $member->photo_path = $this->photo->store('organization', 'public');
        }

        $member->save();

        $this->toast($this->editingId ? 'Data perangkat desa diperbarui.' : 'Perangkat desa baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $member = OrganizationMember::find($this->confirmDeleteId);
        if ($member) {
            if ($member->photo_path) Storage::disk('public')->delete($member->photo_path);
            $member->delete();
            $this->toast('Data perangkat desa dihapus.', 'success');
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
        $this->reset(['name', 'position', 'role', 'bio', 'sort_order', 'is_active', 'photo', 'currentPhoto', 'editingId']);
        $this->sort_order = 0;
        $this->is_active = true;
    }

    protected function toast(string $message, string $type = 'success'): void
    {
        $this->dispatch('toast', message: $message, type: $type);
    }
}; ?>

<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-emerald-950">Struktur Organisasi</h1>
            <p class="text-sm text-zinc-500">Kelola Kepala Desa dan perangkat desa lainnya. Kepala Desa ditampilkan terpisah di halaman publik.</p>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="bg-emerald-600">Tambah Perangkat</flux:button>
    </div>

    {{-- Kepala Desa Section --}}
    @if ($this->kepalaDesa)
        <div class="rounded-2xl border border-emerald-200 bg-white p-6">
            <div class="mb-3 text-xs font-semibold uppercase tracking-widest text-emerald-600">Kepala Desa</div>
            <div class="flex flex-col items-start gap-6 sm:flex-row">
                @if ($this->kepalaDesa->photo_path)
                    <img src="{{ Storage::disk('public')->url($this->kepalaDesa->photo_path) }}" class="size-28 rounded-2xl object-cover ring-4 ring-emerald-100" alt="">
                @else
                    <div class="flex size-28 items-center justify-center rounded-2xl bg-emerald-100 text-3xl font-bold text-emerald-700">{{ substr($this->kepalaDesa->name, 0, 1) }}</div>
                @endif
                <div class="flex-1">
                    <div class="text-xl font-bold text-emerald-900">{{ $this->kepalaDesa->name }}</div>
                    <div class="text-emerald-700">{{ $this->kepalaDesa->position }}</div>
                    @if ($this->kepalaDesa->bio)
                        <p class="mt-2 text-sm text-gray-600">{{ $this->kepalaDesa->bio }}</p>
                    @endif
                    <div class="mt-3 flex gap-2">
                        <flux:button size="sm" wire:click="openEdit({{ $this->kepalaDesa->id }})" variant="ghost">Edit</flux:button>
                        <flux:button size="sm" wire:click="confirmDelete({{ $this->kepalaDesa->id }})" variant="danger">Hapus</flux:button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Staff / Other --}}
    <div class="rounded-2xl border border-emerald-100 bg-white">
        <div class="border-b px-6 py-4 text-sm font-semibold text-emerald-700">Perangkat &amp; Staff Desa</div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-emerald-100">
                <thead class="bg-emerald-50/60">
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-emerald-700">
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Jabatan</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Urutan</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 w-px"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-100 bg-white">
                    @forelse ($this->staff as $member)
                        <tr class="hover:bg-emerald-50/40">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($member->photo_path)
                                        <img src="{{ Storage::disk('public')->url($member->photo_path) }}" class="size-9 rounded-xl object-cover" alt="">
                                    @else
                                        <div class="flex size-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-600 text-xs font-bold">{{ substr($member->name,0,1) }}</div>
                                    @endif
                                    <div class="font-medium">{{ $member->name }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-zinc-600">{{ $member->position }}</td>
                            <td class="px-6 py-4">
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">{{ $member->role?->label() ?? $member->role }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $member->sort_order }}</td>
                            <td class="px-6 py-4">
                                @if ($member->is_active)
                                    <span class="rounded px-2 py-0.5 text-xs bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span class="rounded px-2 py-0.5 text-xs bg-gray-200 text-gray-600">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <flux:button size="sm" wire:click="openEdit({{ $member->id }})" variant="ghost">Edit</flux:button>
                                    <flux:button size="sm" wire:click="confirmDelete({{ $member->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-sm text-zinc-500">Belum ada data perangkat desa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Add / Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-lg" on-close="closeModal">
        <div class="p-6">
            <h3 class="text-lg font-semibold">{{ $editingId ? 'Edit' : 'Tambah' }} Perangkat Desa</h3>

            <form wire:submit.prevent="save" class="mt-5 space-y-4">
                <div>
                    <label class="text-sm font-medium">Nama Lengkap</label>
                    <flux:input wire:model="name" class="mt-1 w-full" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Jabatan</label>
                        <flux:input wire:model="position" class="mt-1 w-full" />
                    </div>
                    <div>
                        <x-admin.select wire:model="role" label="Role">
                            <option value="">-- Pilih Role --</option>
                            @foreach (OrganizationRole::cases() as $r)
                                <option value="{{ $r->value }}">{{ $r->label() }}</option>
                            @endforeach
                        </x-admin.select>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Bio Singkat</label>
                    <flux:textarea wire:model="bio" rows="3" class="mt-1 w-full" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium">Urutan</label>
                        <flux:input type="number" wire:model="sort_order" class="mt-1 w-full" />
                    </div>
                    <div class="pt-6">
                        <label class="inline-flex items-center gap-2 text-sm">
                            <input type="checkbox" wire:model="is_active" class="rounded text-emerald-600"> Aktif
                        </label>
                    </div>
                </div>

                <div>
                    <label class="text-sm font-medium">Foto</label>
                    @if ($currentPhoto)
                        <div class="my-2"><img src="{{ $currentPhoto }}" class="h-16 w-16 rounded-xl object-cover"></div>
                    @endif
                    <input type="file" wire:model="photo" accept="image/*" class="text-sm">
                    @error('photo') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <flux:button type="button" wire:click="closeModal" variant="ghost">Batal</flux:button>
                    <flux:button type="button" wire:click="save" wire:loading.attr="disabled" variant="primary" class="bg-emerald-600">Simpan</flux:button>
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
            <h3 class="font-semibold">Hapus Data Perangkat?</h3>
            <p class="mt-1 text-sm text-zinc-600">Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-5 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Ya, Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
