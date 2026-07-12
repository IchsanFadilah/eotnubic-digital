<?php

use App\Models\RtUnit;
use App\Models\RwUnit;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('RT / RW')]
class extends Component {
    public array $expandedRw = [];

    #[Computed]
    public function rwUnits()
    {
        return RwUnit::query()
            ->with(['rtUnits' => fn($q) => $q->orderBy('sort_order')])
            ->withSum('rtUnits', 'population')
            ->orderBy('sort_order')
            ->get();
    }

    #[Computed]
    public function totalRw(): int
    {
        return RwUnit::query()->count();
    }

    #[Computed]
    public function totalRt(): int
    {
        return RtUnit::query()->count();
    }

    public function toggleRw(int $rwId): void
    {
        if (in_array($rwId, $this->expandedRw, true)) {
            $this->expandedRw = array_values(array_diff($this->expandedRw, [$rwId]));
        } else {
            $this->expandedRw[] = $rwId;
        }
    }
}; ?>

<div>
    <x-public.page-header
        title="Struktur RT / RW"
        subtitle="Organisasi kemasyarakatan tingkat RT dan RW"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'RT / RW']]"
    />

    <x-public.section variant="gradient">
        <div class="mb-10 grid gap-6 sm:grid-cols-2">
            <div class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-500 to-emerald-700 p-8 text-center text-white shadow-lg">
                <p class="text-sm font-medium uppercase tracking-wider text-emerald-100">Total RW</p>
                <p class="mt-2 text-5xl font-bold">{{ $this->totalRw }}</p>
            </div>
            <div class="rounded-2xl border border-amber-200 bg-gradient-to-br from-amber-400 to-amber-600 p-8 text-center text-amber-950 shadow-lg">
                <p class="text-sm font-medium uppercase tracking-wider text-amber-900/70">Total RT</p>
                <p class="mt-2 text-5xl font-bold">{{ $this->totalRt }}</p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-emerald-100 bg-white shadow-sm">
            <table class="w-full min-w-[600px] text-left text-sm">
                <thead class="bg-emerald-50 text-emerald-900">
                    <tr>
                        <th class="px-6 py-4 font-semibold">RW</th>
                        <th class="px-6 py-4 font-semibold">Ketua RW</th>
                        <th class="px-6 py-4 font-semibold text-center">Jumlah RT</th>
                        <th class="px-6 py-4 font-semibold text-center">Penduduk</th>
                        <th class="px-6 py-4 font-semibold text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($this->rwUnits as $rw)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="px-6 py-4 font-bold text-emerald-900">{{ $rw->name }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $rw->chairman_name }}</td>
                            <td class="px-6 py-4 text-center">{{ $rw->rtUnits->count() }}</td>
                            <td class="px-6 py-4 text-center">{{ number_format($rw->rt_units_sum_population ?? 0) }}</td>
                            <td class="px-6 py-4 text-center">
                                <button
                                    type="button"
                                    wire:click="toggleRw({{ $rw->id }})"
                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-200"
                                >
                                    {{ in_array($rw->id, $expandedRw) ? 'Tutup' : 'Lihat RT' }}
                                    <svg @class(['size-3.5 transition', 'rotate-180' => in_array($rw->id, $expandedRw)]) xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                            </td>
                        </tr>
                        @if (in_array($rw->id, $expandedRw))
                            <tr>
                                <td colspan="5" class="bg-emerald-50/50 px-6 py-4">
                                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                        @foreach ($rw->rtUnits as $rt)
                                            <div class="rounded-xl border border-emerald-100 bg-white p-4">
                                                <h4 class="font-bold text-emerald-900">{{ $rt->name }}</h4>
                                                <p class="mt-1 text-xs text-gray-500">Ketua: {{ $rt->chairman_name }}</p>
                                                <p class="mt-1 text-xs text-gray-500">{{ number_format($rt->population) }} jiwa</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-public.section>
</div>