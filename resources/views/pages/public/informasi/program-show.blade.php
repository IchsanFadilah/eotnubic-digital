<?php

use App\Models\VillageProgram;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
class extends Component {
    public VillageProgram $program;

    public function mount(VillageProgram $program): void
    {
        $this->program = $program;
    }

    public function title(): string
    {
        return $this->program->title;
    }
}; ?>

<div>
    <x-public.page-header
        :title="$program->title"
        :subtitle="$program->excerpt"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Program Desa', 'route' => 'informasi.program'], ['label' => $program->title]]"
    />

    <x-public.section variant="white-card">
        <div class="prose prose-emerald max-w-none">
            {!! $program->content !!}
        </div>

        @if ($program->pdf_path)
            <div class="mt-8 border-t border-gray-100 pt-6">
                <a
                    href="{{ Storage::url($program->pdf_path) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700"
                >
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                    Unduh Dokumen PDF
                </a>
            </div>
        @endif

        <div class="mt-6">
            <a href="{{ route('informasi.program') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">← Kembali ke daftar program</a>
        </div>
    </x-public.section>
</div>