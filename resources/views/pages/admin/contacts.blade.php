<?php

use App\Models\ContactMessage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.admin')]
#[Title('Pesan Kontak')]
class extends Component {
    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;

    #[Computed]
    public function messages() {
        return ContactMessage::query()->latest()->get();
    }

    public function markRead(int $id) {
        ContactMessage::find($id)?->update(['is_read' => true]);
        $this->toast('Ditandai sudah dibaca.');
    }

    public function confirmDelete(int $id) { $this->confirmDeleteId = $id; $this->showDeleteModal = true; }
    public function delete() {
        ContactMessage::find($this->confirmDeleteId)?->delete();
        $this->toast('Pesan dihapus.');
        $this->showDeleteModal = false;
    }

    protected function toast($m, $t='success') { $this->dispatch('toast', message: $m, type: $t); }
}; ?>

<div>
    <h1 class="text-2xl font-semibold tracking-tight mb-4">Pesan Kontak Masuk</h1>
    <div class="space-y-3">
        @forelse ($this->messages as $msg)
            <div class="rounded-2xl border bg-white p-4 flex justify-between items-start">
                <div>
                    <div class="font-semibold">{{ $msg->name }} <span class="text-xs text-zinc-500">({{ $msg->email }})</span></div>
                    <div class="text-sm font-medium text-emerald-800">{{ $msg->subject }}</div>
                    <p class="text-sm mt-1 text-gray-600">{{ Str::limit($msg->message, 160) }}</p>
                    <div class="text-[10px] mt-1 text-zinc-500">{{ $msg->created_at->diffForHumans() }}</div>
                </div>
                <div class="flex flex-col items-end gap-1">
                    @if (!$msg->is_read)
                        <flux:button size="sm" wire:click="markRead({{ $msg->id }})" variant="ghost">Tandai Dibaca</flux:button>
                    @endif
                    <flux:button size="sm" wire:click="confirmDelete({{ $msg->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                </div>
            </div>
        @empty
            <p class="text-center py-8 text-zinc-500">Belum ada pesan.</p>
        @endforelse
    </div>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <p class="font-semibold">Hapus pesan ini?</p>
            <div class="mt-4 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
