<?php

use App\Models\VillageProgram;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Program Desa')]
class extends Component {
    #[Computed]
    public function programs()
    {
        return VillageProgram::query()->published()->latest('published_at')->get();
    }
}; ?>

<div>
    <x-public.page-header
        title="Program Desa"
        subtitle="Program pembangunan dan pemberdayaan masyarakat"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Program Desa']]"
    />

    <x-public.section variant="gradient">
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($this->programs as $program)
                <article class="flex flex-col rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm transition hover:shadow-md">
                    <time class="text-xs text-emerald-600">{{ $program->published_at?->translatedFormat('d F Y') }}</time>
                    <h2 class="mt-2 text-lg font-bold text-emerald-900">{{ $program->title }}</h2>
                    <p class="mt-2 flex-1 text-sm text-gray-600">{{ $program->excerpt }}</p>
                    <a href="{{ route('informasi.program.show', $program) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Detail program
                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                </article>
            @empty
                <p class="col-span-3 text-center text-gray-500">Belum ada program desa.</p>
            @endforelse
        </div>
    </x-public.section>
</div>