<?php

use App\Enums\OrganizationRole;
use App\Models\OrganizationMember;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
    #[Layout('layouts.public')]
    #[Title('Struktur Organisasi')]
    class extends Component {
        #[Computed]
        public function kepalaDesa()
        {
            return OrganizationMember::query()
                ->active()
                ->where('role', OrganizationRole::KepalaDesa)
                ->orderBy('sort_order')
                ->first();
        }

        #[Computed]
        public function staff()
        {
            return OrganizationMember::query()
                ->active()
                ->where('role', '!=', OrganizationRole::KepalaDesa)
                ->orderBy('sort_order')
                ->get();
        }
    }; ?>

<div>
    <x-public.page-header
        title="Struktur Organisasi"
        subtitle="Perangkat desa dan tugas fungsinya"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Struktur Organisasi']]" />

    @if ($this->kepalaDesa)
    <x-public.section variant="gradient">
        <div class="mx-auto max-w-5xl px-4 py-12 border border-emerald-100 rounded-2xl shadow-md text-center bg-white">
            <div class="mx-auto mb-4">
                @if ($this->kepalaDesa->photo_path)
                <img src="{{ Storage::url($this->kepalaDesa->photo_path) }}" alt="{{ $this->kepalaDesa->name }}" class="mx-auto size-32 rounded-2xl object-cover ring-4 ring-emerald-200">
                @else
                <div class="mx-auto flex size-32 items-center justify-center rounded-2xl bg-linear-to-br from-emerald-500 to-emerald-700 text-3xl font-bold text-white ring-4 ring-emerald-200">
                    {{ strtoupper(substr($this->kepalaDesa->name, 0, 1)) }}
                </div>
                @endif
            </div>
            <h2 class="text-xl font-bold text-emerald-900">{{ $this->kepalaDesa->name }}</h2>
            <p class="text-emerald-600">{{ $this->kepalaDesa->position }}</p>
            @if ($this->kepalaDesa->bio)
            <p class="mt-3 text-sm text-gray-600">{{ $this->kepalaDesa->bio }}</p>
            @endif
        </div>
    </x-public.section>
    @endif

    <x-public.section variant="pattern" title="Perangkat Desa" subtitle="Staf dan fungsionaris desa">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($this->staff as $member)
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
                @if ($member->photo_path)
                <img src="{{ Storage::url($member->photo_path) }}" alt="{{ $member->name }}" class="mx-auto size-24 rounded-xl object-cover">
                @else
                <div class="mx-auto flex size-24 items-center justify-center rounded-xl bg-emerald-100 text-2xl font-bold text-emerald-700">
                    {{ strtoupper(substr($member->name, 0, 1)) }}
                </div>
                @endif
                <h3 class="mt-4 font-bold text-emerald-900">{{ $member->name }}</h3>
                <p class="text-sm text-emerald-600">{{ $member->position }}</p>
                <span class="mt-2 inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">{{ $member->role->label() }}</span>
            </div>
            @endforeach
        </div>
    </x-public.section>
</div>