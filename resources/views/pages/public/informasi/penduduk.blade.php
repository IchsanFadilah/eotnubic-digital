<?php

use App\Models\PopulationDemographic;
use App\Models\PopulationStatistic;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Data Penduduk')]
class extends Component {
    #[Computed]
    public function statistics()
    {
        return PopulationStatistic::query()->orderBy('sort_order')->get();
    }

    #[Computed]
    public function demographics()
    {
        return PopulationDemographic::query()->get();
    }

    #[Computed]
    public function chartData(): array
    {
        return [
            'labels' => $this->demographics->pluck('category')->all(),
            'male' => $this->demographics->pluck('male')->all(),
            'female' => $this->demographics->pluck('female')->all(),
        ];
    }
}; ?>

<div>
    <x-public.page-header
        title="Data Penduduk"
        subtitle="Statistik kependudukan dan demografi desa"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Data Penduduk']]"
    />

    <x-public.section variant="gradient" title="Statistik Umum">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($this->statistics as $stat)
                <div class="rounded-2xl border border-emerald-100 bg-white p-6 text-center shadow-sm">
                    <p class="text-sm text-gray-500">{{ $stat->label }}</p>
                    <p class="mt-2 text-3xl font-bold text-emerald-700">
                        {{ $stat->value }}
                        @if ($stat->unit)<span class="text-base font-medium text-gray-500">{{ $stat->unit }}</span>@endif
                    </p>
                </div>
            @endforeach
        </div>
    </x-public.section>

    <x-public.section variant="pattern" title="Demografi Penduduk" subtitle="Perbandingan jumlah penduduk berdasarkan kelompok usia">
        <div class="overflow-x-auto rounded-2xl border border-emerald-100 bg-white shadow-sm">
            <table class="w-full min-w-[500px] text-left text-sm">
                <thead class="bg-emerald-50 text-emerald-900">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Kelompok Usia</th>
                        <th class="px-6 py-4 font-semibold text-center">Laki-laki</th>
                        <th class="px-6 py-4 font-semibold text-center">Perempuan</th>
                        <th class="px-6 py-4 font-semibold text-center">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($this->demographics as $demo)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="px-6 py-4 font-medium text-gray-900">{{ $demo->category }}</td>
                            <td class="px-6 py-4 text-center text-blue-700">{{ number_format($demo->male) }}</td>
                            <td class="px-6 py-4 text-center text-pink-700">{{ number_format($demo->female) }}</td>
                            <td class="px-6 py-4 text-center font-semibold text-emerald-800">{{ number_format($demo->total) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Simple bar chart visualization --}}
        <div class="mt-10 space-y-4">
            <h3 class="text-lg font-bold text-emerald-900">Grafik Demografi</h3>
            @foreach ($this->demographics as $demo)
                @php
                    $maxTotal = $this->demographics->max('total') ?: 1;
                    $malePercent = ($demo->male / $maxTotal) * 100;
                    $femalePercent = ($demo->female / $maxTotal) * 100;
                @endphp
                <div>
                    <div class="mb-1 flex justify-between text-sm">
                        <span class="font-medium text-gray-700">{{ $demo->category }}</span>
                        <span class="text-gray-500">{{ number_format($demo->total) }} jiwa</span>
                    </div>
                    <div class="flex h-6 overflow-hidden rounded-full bg-gray-100">
                        <div class="bg-blue-500 transition-all" style="width: {{ $malePercent }}%" title="Laki-laki: {{ $demo->male }}"></div>
                        <div class="bg-pink-500 transition-all" style="width: {{ $femalePercent }}%" title="Perempuan: {{ $demo->female }}"></div>
                    </div>
                </div>
            @endforeach
            <div class="flex gap-6 text-xs text-gray-500">
                <span class="flex items-center gap-2"><span class="size-3 rounded-full bg-blue-500"></span> Laki-laki</span>
                <span class="flex items-center gap-2"><span class="size-3 rounded-full bg-pink-500"></span> Perempuan</span>
            </div>
        </div>
    </x-public.section>
</div>