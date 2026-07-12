<?php

use App\Models\NewsArticle;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.public')]
#[Title('Berita Desa')]
class extends Component {
    #[Computed]
    public function articles()
    {
        return NewsArticle::query()->published()->latest('published_at')->get();
    }
}; ?>

<div>
    <x-public.page-header
        title="Berita Desa"
        subtitle="Kabar dan informasi terkini dari desa"
        :breadcrumbs="[['label' => 'Beranda', 'route' => 'home'], ['label' => 'Berita']]"
    />

    <x-public.section variant="gradient">
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($this->articles as $article)
                <article class="group overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm transition hover:shadow-md">
                    @if ($article->image_path)
                        <div class="aspect-video overflow-hidden bg-emerald-100">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->image_path) }}" 
                                 class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-300" 
                                 alt="{{ $article->title }}">
                        </div>
                    @else
                        <div class="aspect-video bg-gradient-to-br from-emerald-100 to-emerald-200 flex items-center justify-center">
                            <div class="text-center">
                                <svg class="mx-auto h-8 w-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2"/></svg>
                                <p class="mt-1 text-xs text-emerald-400">Berita</p>
                            </div>
                        </div>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-xs text-gray-500">
                            <time datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->translatedFormat('d F Y') }}</time>
                            @if ($article->author)
                                <span>· {{ $article->author }}</span>
                            @endif
                        </div>
                        <h2 class="mt-2 text-lg font-bold text-emerald-900 group-hover:text-emerald-700">
                            <a href="{{ route('berita.show', $article) }}">{{ $article->title }}</a>
                        </h2>
                        <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ $article->excerpt }}</p>
                        <a href="{{ route('berita.show', $article) }}" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-emerald-700">
                            Baca selengkapnya
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @empty
                <p class="col-span-3 text-center text-gray-500">Belum ada berita.</p>
            @endforelse
        </div>
    </x-public.section>
</div>