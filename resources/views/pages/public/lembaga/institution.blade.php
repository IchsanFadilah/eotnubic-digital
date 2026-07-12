<?php

use App\Enums\InstitutionType;
use App\Models\Institution;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

new
    #[Layout('layouts.public')]
    class extends Component {
        public InstitutionType $institutionType;

        public function mount(?string $type = null): void
        {
            $this->institutionType = match (request()->route()->getName()) {
                'lembaga.pkk' => InstitutionType::Pkk,
                'lembaga.karang-taruna' => InstitutionType::KarangTaruna,
                'lembaga.posyandu' => InstitutionType::Posyandu,
                'lembaga.lpm' => InstitutionType::Lpm,
                'lembaga.satlinmas' => InstitutionType::Satlinmas,
                default => InstitutionType::from($type ?? 'pkk'),
            };
        }

        #[Computed]
        public function institution()
        {
            return Institution::query()
                ->published()
                ->with(['officers', 'activities'])
                ->where('type', $this->institutionType)
                ->first();
        }

        public function title(): string
        {
            return $this->institutionType->label();
        }
    }; ?>

<div>
    <x-public.page-header
        :title="$this->institutionType->label()"
        :subtitle="$this->institution?->name ?? 'Lembaga kemasyarakatan desa'"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => $this->institutionType->label()]]" />

    @if ($this->institution)
    <x-public.section variant="gradient">
        <div class="grid gap-10 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <div class="prose prose-emerald max-w-none">
                    {!! $this->institution->profile !!}
                </div>
                @if ($this->institution->vision || $this->institution->mission)
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    @if ($this->institution->vision)
                    <div class="rounded-xl border border-emerald-100 bg-white p-5">
                        <h3 class="font-bold text-emerald-900">Visi</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $this->institution->vision }}</p>
                    </div>
                    @endif
                    @if ($this->institution->mission)
                    <div class="rounded-xl border border-emerald-100 bg-white p-5">
                        <h3 class="font-bold text-emerald-900">Misi</h3>
                        <p class="mt-2 text-sm text-gray-600">{{ $this->institution->mission }}</p>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            @if ($this->institution->image_path)
            <img src="{{ Storage::url($this->institution->image_path) }}" alt="{{ $this->institution->name }}" class="rounded-2xl object-cover shadow-md">
            @endif
        </div>
    </x-public.section>

    <x-public.section variant="pattern" title="Pengurus" subtitle="Struktur kepengurusan {{ $this->institutionType->label() }}">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($this->institution->officers as $officer)
            <div class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
                @if ($officer->photo_path)
                <img src="{{ Storage::url($officer->photo_path) }}" alt="{{ $officer->name }}" class="mx-auto size-20 rounded-xl object-cover">
                @else
                <div class="mx-auto flex size-20 items-center justify-center rounded-xl bg-emerald-100 text-xl font-bold text-emerald-700">
                    {{ strtoupper(substr($officer->name, 0, 1)) }}
                </div>
                @endif
                <h3 class="mt-4 font-bold text-emerald-900">{{ $officer->name }}</h3>
                <p class="text-sm text-emerald-600">{{ $officer->position }}</p>
            </div>
            @empty
            <p class="col-span-3 text-center text-gray-500">Data pengurus belum tersedia.</p>
            @endforelse
        </div>
    </x-public.section>

    <x-public.section variant="white-card" title="Kegiatan" subtitle="Aktivitas dan program terbaru">
        <div class="space-y-4">
            @forelse ($this->institution->activities as $activity)
            <div class="rounded-xl border border-gray-100 p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-emerald-900">{{ $activity->title }}</h3>
                        @if ($activity->description)
                        <p class="mt-1 text-sm text-gray-600">{{ $activity->description }}</p>
                        @endif
                    </div>
                    @if ($activity->date)
                    <time class="shrink-0 text-xs text-gray-500">{{ \Carbon\Carbon::parse($activity->date)->translatedFormat('d M Y') }}</time>
                    @endif
                </div>
            </div>
            @empty
            <p class="text-center text-gray-500">Belum ada kegiatan tercatat.</p>
            @endforelse
        </div>
    </x-public.section>

    <x-public.section variant="layered" title="Kontak" class="py-10">
        <div class="grid gap-4 sm:grid-cols-3">
            @if ($this->institution->contact_phone)
            <div class="rounded-xl bg-white/10 p-5 text-center backdrop-blur">
                <p class="text-xs uppercase tracking-wider text-emerald-200">Telepon</p>
                <p class="mt-2 font-semibold text-white">{{ $this->institution->contact_phone }}</p>
            </div>
            @endif
            @if ($this->institution->contact_email)
            <div class="rounded-xl bg-white/10 p-5 text-center backdrop-blur">
                <p class="text-xs uppercase tracking-wider text-emerald-200">Email</p>
                <p class="mt-2 font-semibold text-white">{{ $this->institution->contact_email }}</p>
            </div>
            @endif
            @if ($this->institution->contact_address)
            <div class="rounded-xl bg-white/10 p-5 text-center backdrop-blur">
                <p class="text-xs uppercase tracking-wider text-emerald-200">Alamat</p>
                <p class="mt-2 font-semibold text-white">{{ $this->institution->contact_address }}</p>
            </div>
            @endif
        </div>
    </x-public.section>
    @else
    <x-public.section variant="gradient">
        <p class="text-center text-gray-500">Informasi lembaga belum tersedia.</p>
    </x-public.section>
    @endif
</div>