<?php

use App\Models\ContactMessage;
use App\Services\VillageSettings;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Kontak')]
class extends Component {
    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $subject = '';

    public string $message = '';

    public bool $submitted = false;

    #[Computed]
    public function settings(): VillageSettings
    {
        return app(VillageSettings::class);
    }

    public function submit(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
        ]);

        ContactMessage::query()->create($validated);

        $this->submitted = true;
        $this->reset(['name', 'email', 'phone', 'subject', 'message']);
    }
}; ?>

<div>
    <x-public.page-header
        title="Kontak"
        subtitle="Hubungi kami untuk pertanyaan, saran, atau pengaduan"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Kontak']]"
    />

    <x-public.section variant="gradient">
        <div class="grid gap-10 lg:grid-cols-2">
            <div>
                <h2 class="text-xl font-bold text-emerald-900">Kirim Pesan</h2>
                <p class="mt-2 text-gray-600">Isi formulir di bawah dan kami akan merespons secepatnya.</p>

                @if ($submitted)
                    <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                        <p class="font-semibold">Pesan berhasil dikirim!</p>
                        <p class="mt-1 text-sm">Terima kasih telah menghubungi kami. Tim desa akan segera menindaklanjuti pesan Anda.</p>
                    </div>
                @endif

                <form wire:submit="submit" class="mt-6 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Nama</label>
                            <input type="text" id="name" wire:model="name" class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" wire:model="email" class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label for="phone" class="mb-1 block text-sm font-medium text-gray-700">Telepon (opsional)</label>
                        <input type="tel" id="phone" wire:model="phone" class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="subject" class="mb-1 block text-sm font-medium text-gray-700">Subjek</label>
                        <input type="text" id="subject" wire:model="subject" class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                        @error('subject') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message" class="mb-1 block text-sm font-medium text-gray-700">Pesan</label>
                        <textarea id="message" wire:model="message" rows="5" class="block w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-emerald-500"></textarea>
                        @error('message') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-700" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">Kirim Pesan</span>
                        <span wire:loading wire:target="submit">Mengirim...</span>
                    </button>
                </form>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <h3 class="font-bold text-emerald-900">Informasi Kontak</h3>
                    <ul class="mt-4 space-y-4 text-sm text-gray-600">
                        @if ($this->settings->address())
                            <li class="flex gap-3">
                                <svg class="mt-0.5 size-4 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                {{ $this->settings->address() }}
                            </li>
                        @endif
                        @if ($this->settings->phone())
                            <li class="flex gap-3">
                                <svg class="mt-0.5 size-4 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $this->settings->phone()) }}" class="hover:text-emerald-700">{{ $this->settings->phone() }}</a>
                            </li>
                        @endif
                        @if ($this->settings->email())
                            <li class="flex gap-3">
                                <svg class="mt-0.5 size-4 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                <a href="mailto:{{ $this->settings->email() }}" class="hover:text-emerald-700">{{ $this->settings->email() }}</a>
                            </li>
                        @endif
                        @if ($this->settings->officeHours())
                            <li class="flex gap-3">
                                <svg class="mt-0.5 size-4 shrink-0 text-emerald-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                {{ $this->settings->officeHours() }}
                            </li>
                        @endif
                    </ul>
                </div>

                @if ($this->settings->mapEmbed())
                    <div class="overflow-hidden rounded-2xl border border-emerald-100 shadow-sm">
                        {!! $this->settings->mapEmbed() !!}
                    </div>
                @endif
            </div>
        </div>
    </x-public.section>
</div>