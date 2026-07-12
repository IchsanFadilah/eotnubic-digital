<?php

use App\Models\NewsArticle;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;

new
#[Layout('layouts.public')]
class extends Component {
    public NewsArticle $article;

    public function mount(NewsArticle $article): void
    {
        $this->article = $article;
    }

    public function title(): string
    {
        return $this->article->title;
    }
}; ?>

<div>
    <x-public.page-header
        :title="$article->title"
        :subtitle="$article->excerpt"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Berita', 'route' => 'berita.index'], ['label' => $article->title]]"
    />

    <x-public.section variant="white-card">
        <div class="mb-6 flex flex-wrap items-center gap-4 text-sm text-gray-500">
            <div class="flex items-center gap-2">
                <time datetime="{{ $article->published_at?->toDateString() }}" class="font-medium">{{ $article->published_at?->translatedFormat('d F Y') }}</time>
                @if ($article->published_at)
                    <span class="text-gray-400">•</span>
                    <span>{{ $article->published_at->format('H:i') }} WIB</span>
                @endif
            </div>
            @if ($article->author)
                <span class="text-gray-400">•</span>
                <span>Oleh <strong class="text-emerald-700">{{ $article->author }}</strong></span>
            @endif
        </div>

        @if ($article->image_path)
            <div class="mb-8 -mx-1 overflow-hidden rounded-2xl shadow-sm border border-emerald-100">
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->image_path) }}" 
                     alt="{{ $article->title }}" 
                     class="w-full object-cover max-h-[480px]">
            </div>
        @endif

        <div class="prose prose-emerald max-w-none prose-headings:text-emerald-900 prose-a:text-emerald-700">
            {!! $article->content !!}
        </div>

        <div class="mt-10 pt-6 border-t border-gray-200 flex items-center justify-between text-sm">
            <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-1 text-emerald-700 hover:text-emerald-900 font-medium">
                ← Kembali ke daftar berita
            </a>
            
            <div class="text-gray-400 text-xs">
                Dibagikan oleh Desa Cibuntu
            </div>
        </div>
    </x-public.section>
</div>