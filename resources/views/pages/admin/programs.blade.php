<?php

use App\Models\VillageProgram;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Manajemen Program Desa')]
class extends Component
{
    use WithFileUploads;

    public bool $showModal = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $excerpt = '';

    public string $content = '';

    public bool $is_published = true;

    public $pdf;

    public ?string $currentPdf = null;

    public string $confirmDeleteId = '';

    public bool $showDeleteModal = false;

    #[Computed]
    public function programs()
    {
        return VillageProgram::query()->latest('published_at')->get();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $program = VillageProgram::findOrFail($id);
        $this->editingId = $id;
        $this->title = $program->title;
        $this->excerpt = $program->excerpt ?? '';
        $this->content = $program->content ?? '';
        $this->is_published = $program->is_published;
        $this->currentPdf = $program->pdf_path ? Storage::disk('public')->url($program->pdf_path) : null;
        $this->pdf = null;
        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $program = $this->editingId
            ? VillageProgram::findOrFail($this->editingId)
            : new VillageProgram;

        $program->fill([
            'title' => $data['title'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
        ]);

        $program->is_published = $this->is_published;

        if (! $program->published_at && $this->is_published) {
            $program->published_at = now();
        }

        if ($this->pdf) {
            if ($program->pdf_path) {
                Storage::disk('public')->delete($program->pdf_path);
            }
            $program->pdf_path = $this->pdf->store('programs', 'public');
        }

        if (! $program->slug) {
            $program->slug = Str::slug($program->title);
        }

        $program->save();

        $this->toast($this->editingId ? 'Program desa diperbarui.' : 'Program desa baru ditambahkan.');
        $this->closeModal();
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $program = VillageProgram::find($this->confirmDeleteId);
        if ($program) {
            if ($program->pdf_path) {
                Storage::disk('public')->delete($program->pdf_path);
            }
            $program->delete();
            $this->toast('Program desa dihapus.');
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
        $this->reset(['title', 'excerpt', 'content', 'pdf', 'currentPdf', 'editingId']);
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
            <h1 class="text-2xl font-semibold tracking-tight text-emerald-950">Manajemen Program Desa</h1>
            <p class="text-sm text-zinc-500">Kelola program pembangunan desa beserta dokumen PDF.</p>
        </div>
        <flux:button wire:click="openCreate" variant="primary" icon="plus" class="bg-emerald-600">+ Program Baru</flux:button>
    </div>

    <div class="rounded-2xl border border-emerald-100 bg-white overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-emerald-50 text-emerald-700">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold">Judul</th>
                    <th class="px-4 py-3 text-left font-semibold">Ringkasan</th>
                    <th class="px-4 py-3 text-left font-semibold">Status</th>
                    <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                    <th class="px-4 py-3 text-left font-semibold">Dokumen</th>
                    <th class="w-px px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-emerald-100">
                @forelse ($this->programs as $program)
                    <tr class="hover:bg-emerald-50/50">
                        <td class="px-4 py-3 font-medium">{{ $program->title }}</td>
                        <td class="px-4 py-3 text-sm text-zinc-600">{{ \Illuminate\Support\Str::limit($program->excerpt, 60) }}</td>
                        <td class="px-4 py-3">
                            @if ($program->is_published)
                                <span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-700">Publik</span>
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-600">Draft</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-zinc-500">{{ $program->published_at?->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">
                            @if ($program->pdf_path)
                                <a href="{{ Storage::disk('public')->url($program->pdf_path) }}" target="_blank"
                                   class="text-emerald-700 hover:underline text-xs inline-flex items-center gap-1">
                                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    PDF
                                </a>
                            @else
                                <span class="text-xs text-zinc-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-right">
                            <div class="flex justify-end gap-1">
                                <flux:button size="sm" wire:click="openEdit({{ $program->id }})" variant="ghost">Edit</flux:button>
                                <flux:button size="sm" wire:click="confirmDelete({{ $program->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-sm text-zinc-500">Belum ada program desa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Add / Edit Modal --}}
    <flux:modal wire:model="showModal" class="max-w-2xl" on-close="closeModal">
        <div class="p-6">
            <h3 class="text-lg font-semibold">{{ $editingId ? 'Edit' : 'Tambah' }} Program Desa</h3>

            <form wire:submit.prevent="save" class="mt-5 space-y-4">
                <div>
                    <label class="text-sm font-medium">Judul Program</label>
                    <flux:input wire:model="title" class="mt-1 w-full" />
                    @error('title') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium">Ringkasan (Excerpt)</label>
                    <flux:textarea wire:model="excerpt" rows="2" class="mt-1 w-full" />
                </div>

                <div>
                    <label class="text-sm font-medium">Isi Program (HTML diperbolehkan)</label>
                    <flux:textarea wire:model="content" rows="8" class="mt-1 w-full font-mono text-sm" />
                    @error('content') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" wire:model="is_published" id="pub" class="rounded text-emerald-600">
                    <label for="pub" class="text-sm">Publikasikan</label>
                </div>

                <div>
                    <label class="text-sm font-medium">Dokumen PDF (opsional)</label>
                    @if ($currentPdf)
                        <div class="my-2 flex items-center gap-2 text-sm">
                            <a href="{{ $currentPdf }}" target="_blank" class="text-emerald-700 hover:underline">Lihat PDF saat ini</a>
                        </div>
                    @endif
                    <input type="file" wire:model="pdf" accept=".pdf" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-emerald-700">
                    @error('pdf') <span class="text-xs text-red-600 mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <flux:button type="button" wire:click="closeModal" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600">Simpan Program</flux:button>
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
            <h3 class="font-semibold">Hapus Program?</h3>
            <p class="mt-1 text-sm text-zinc-600">Tindakan ini tidak bisa dibatalkan.</p>
            <div class="mt-5 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Ya, Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>