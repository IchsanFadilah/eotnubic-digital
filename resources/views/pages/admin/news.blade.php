<?php

use App\Models\NewsArticle;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

new
#[Layout('layouts.admin')]
#[Title('Manajemen Berita')]
class extends Component {
    use WithFileUploads;

    public bool $showModal = false;
    public ?int $editingId = null;

    public string $title = '';
    public string $slug = '';
    public string $excerpt = '';
    public string $content = '';
    public string $author = 'Humas Desa';
    public bool $is_published = true;
    public $published_at = '';
    public $image;
    public ?string $currentImage = null;
    public bool $removeImage = false;

    public string $search = '';
    public string $filterStatus = 'all'; // all, published, draft

    public string $confirmDeleteId = '';
    public bool $showDeleteModal = false;

    #[Computed]
    public function articles()
    {
        $q = NewsArticle::query()->latest('published_at');

        if ($this->search) {
            $q->where(function ($qq) {
                $qq->where('title', 'like', "%{$this->search}%")
                   ->orWhere('author', 'like', "%{$this->search}%");
            });
        }

        if ($this->filterStatus === 'published') {
            $q->where('is_published', true);
        } elseif ($this->filterStatus === 'draft') {
            $q->where('is_published', false);
        }

        return $q->get();
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->editingId = null;
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $a = NewsArticle::findOrFail($id);
        $this->editingId = $id;
        $this->title = $a->title;
        $this->slug = $a->slug ?? '';
        $this->excerpt = $a->excerpt ?? '';
        $this->content = $a->content ?? '';
        $this->author = $a->author ?? 'Humas Desa';
        $this->is_published = $a->is_published;
        $this->published_at = $a->published_at ? $a->published_at->format('Y-m-d\TH:i') : '';
        $this->currentImage = $a->image_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($a->image_path) : null;
        $this->image = null;
        $this->removeImage = false;
        $this->showModal = true;
    }

    public function save(): void
    {
        $data = $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'author' => 'nullable|string',
            'published_at' => 'nullable|date',
        ]);

        $article = $this->editingId ? NewsArticle::findOrFail($this->editingId) : new NewsArticle();

        $article->title = $data['title'];
        $article->slug = $data['slug'] ?: \Illuminate\Support\Str::slug($data['title']);
        $article->excerpt = $data['excerpt'];
        $article->content = $data['content'];
        $article->author = $data['author'];
        $article->is_published = $this->is_published;

        // Handle publish date
        if ($this->is_published) {
            $article->published_at = $data['published_at'] ? \Carbon\Carbon::parse($data['published_at']) : ($article->published_at ?? now());
        } else {
            $article->published_at = $data['published_at'] ? \Carbon\Carbon::parse($data['published_at']) : null;
        }

        // Image handling
        if ($this->removeImage && $article->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($article->image_path);
            $article->image_path = null;
        } elseif ($this->image) {
            if ($article->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($article->image_path);
            }
            $article->image_path = $this->image->store('news', 'public');
        }

        $article->save();

        $this->toast('Berita berhasil disimpan.');
        $this->closeModal();
    }

    public function confirmDelete(int $id) { $this->confirmDeleteId = $id; $this->showDeleteModal = true; }

    public function delete() {
        $a = NewsArticle::find($this->confirmDeleteId);
        if ($a && $a->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($a->image_path);
        }
        $a?->delete();
        $this->toast('Berita dihapus.');
        $this->showDeleteModal = false;
    }

    public function closeModal() {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm() {
        $this->reset([
            'title', 'slug', 'excerpt', 'content', 'author', 'image', 'published_at',
            'currentImage', 'removeImage', 'editingId'
        ]);
        $this->is_published = true;
        $this->author = 'Humas Desa';
        // keep search and filter when closing modal
    }

    protected function toast($m, $t = 'success') { $this->dispatch('toast', message: $m, type: $t); }
}; ?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-2xl font-semibold tracking-tight">Manajemen Berita</h1>
        <flux:button 
            wire:click="openCreate" 
            wire:loading.attr="disabled"
            wire:target="openCreate"
            variant="primary" 
            class="bg-emerald-600">
            + Tulis Berita Baru
        </flux:button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-col sm:flex-row gap-3">
        <input 
            type="text" 
            wire:model.live.debounce.300ms="search" 
            placeholder="Cari judul atau penulis..." 
            class="w-full sm:w-80 rounded-xl border border-emerald-200 px-4 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500"
        >
        <select wire:model="filterStatus" class="rounded-xl border border-emerald-200 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
            <option value="all">Semua Status</option>
            <option value="published">Dipublikasikan</option>
            <option value="draft">Draft</option>
        </select>
    </div>

    <div class="bg-white border border-emerald-100 rounded-2xl overflow-hidden shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-emerald-50 text-emerald-700">
                <tr>
                    <th class="p-3 text-left w-16">Gambar</th>
                    <th class="p-3 text-left">Judul</th>
                    <th class="p-3 text-left">Penulis</th>
                    <th class="p-3">Status</th>
                    <th class="p-3 text-left">Dipublikasikan</th>
                    <th class="p-3 w-px"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-emerald-100">
                @forelse ($this->articles as $a)
                    <tr class="hover:bg-emerald-50/50">
                        <td class="p-3">
                            @if ($a->image_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($a->image_path) }}" 
                                     class="h-12 w-16 object-cover rounded-lg border" alt="">
                            @else
                                <div class="h-12 w-16 bg-emerald-100 rounded-lg flex items-center justify-center text-xs text-emerald-400">No Image</div>
                            @endif
                        </td>
                        <td class="p-3">
                            <div class="font-medium text-emerald-900">{{ $a->title }}</div>
                            <div class="text-xs text-gray-500 line-clamp-1">{{ \Illuminate\Support\Str::limit($a->excerpt, 80) }}</div>
                        </td>
                        <td class="p-3 text-sm text-gray-600">{{ $a->author }}</td>
                        <td class="p-3 text-center">
                            @if ($a->is_published)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-700">Publik</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">Draft</span>
                            @endif
                        </td>
                        <td class="p-3 text-xs text-gray-500">
                            {{ $a->published_at ? $a->published_at->translatedFormat('d M Y H:i') : '-' }}
                        </td>
                        <td class="p-3 text-right">
                            <div class="flex items-center gap-1.5 justify-end">
                                @if ($a->is_published)
                                    <a href="{{ route('berita.show', $a) }}" target="_blank" 
                                       class="text-xs px-2 py-1 rounded hover:bg-emerald-100 text-emerald-700">Lihat</a>
                                @endif
                                <flux:button size="sm" wire:click="openEdit({{ $a->id }})" variant="ghost">Edit</flux:button>
                                <flux:button size="sm" wire:click="confirmDelete({{ $a->id }})" variant="ghost" class="text-red-600">Hapus</flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-8 text-center text-sm text-gray-500">Tidak ada berita yang cocok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal wire:model="showModal" lazy class="max-w-3xl">
        @if ($showModal)
        <div class="p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-semibold">{{ $editingId ? 'Edit Berita' : 'Tulis Berita Baru' }}</h3>
                @if ($editingId)
                    <a href="{{ route('berita.show', $editingId) }}" target="_blank" class="text-sm text-emerald-600 hover:underline flex items-center gap-1">
                        Lihat di situs publik →
                    </a>
                @endif
            </div>

            <form wire:submit="save" class="space-y-6">
                {{-- Basic Info --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <flux:input wire:model="title" label="Judul Berita" class="w-full" placeholder="Masukkan judul yang menarik..." />
                    </div>
                    <div>
                        <flux:input wire:model="slug" label="Slug (URL)" class="w-full" placeholder="otomatis-dari-judul" />
                        <p class="text-[10px] text-gray-500 mt-1">Bisa dikosongkan, akan dibuat otomatis.</p>
                    </div>
                    <div>
                        <flux:input wire:model="author" label="Penulis" class="w-full" />
                    </div>
                </div>

                {{-- Excerpt --}}
                <div>
                    <flux:textarea wire:model="excerpt" label="Ringkasan / Excerpt" rows="2" class="w-full" placeholder="Ringkasan singkat yang muncul di daftar berita..." />
                </div>

                {{-- Featured Image --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar Utama (Featured Image)</label>
                    
                    @if ($currentImage)
                        <div class="mb-3 flex items-start gap-4">
                            <img src="{{ $currentImage }}" class="h-32 w-48 object-cover rounded-xl border shadow-sm" alt="Current image">
                            <div class="flex flex-col gap-2">
                                <label class="inline-flex items-center gap-2 text-sm text-red-600 cursor-pointer">
                                    <input type="checkbox" wire:model="removeImage" class="rounded border-red-300">
                                    Hapus gambar ini
                                </label>
                                <p class="text-xs text-gray-500">Ganti dengan upload gambar baru di bawah.</p>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-3">
                        <input type="file" wire:model="image" accept="image/*" class="block w-full text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-sm file:font-medium file:text-emerald-700">
                        @if ($image)
                            <span class="text-xs text-emerald-600">Siap diupload</span>
                        @endif
                    </div>
                    @error('image') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    <p class="text-[10px] text-gray-500 mt-1">Disarankan ukuran minimal 1200×630px</p>
                </div>

                {{-- Content --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Isi Berita</label>
                    <flux:textarea wire:model="content" rows="14" class="w-full font-mono text-sm" placeholder="Tulis isi lengkap berita di sini. Mendukung HTML (contoh: &lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;&lt;li&gt;...)." />
                <p class="text-xs text-emerald-600">Tip: Gunakan heading untuk struktur yang baik dan mudah dibaca.</p>
                    <p class="text-[10px] text-gray-500 mt-1">Mendukung HTML. Gunakan tag &lt;h2&gt;, &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt;, &lt;li&gt; dll.</p>
                </div>

                {{-- Publish Settings --}}
                <div class="border border-emerald-100 rounded-xl p-4 bg-emerald-50/40">
                    <div class="font-medium text-emerald-800 mb-3">Pengaturan Publikasi</div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" wire:model="is_published" id="pub" class="h-4 w-4 text-emerald-600 rounded border-emerald-300">
                            <label for="pub" class="text-sm font-medium">Publikasikan sekarang</label>
                        </div>

                        <div>
                            <label class="text-xs text-gray-600">Tanggal &amp; Waktu Publikasi</label>
                            <input type="datetime-local" wire:model="published_at" class="mt-1 block w-full rounded-lg border border-emerald-200 px-3 py-2 text-sm">
                        </div>
                    </div>
                    <p class="text-[10px] text-emerald-700 mt-2">Jika kosong dan dipublikasikan, tanggal akan diisi otomatis dengan waktu sekarang.</p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t">
                    <flux:button type="button" wire:click="$set('showModal', false)" variant="ghost">Batal</flux:button>
                    <flux:button type="submit" variant="primary" class="bg-emerald-600 px-6">Simpan Berita</flux:button>
                </div>
            </form>
        </div>
        @endif
    </flux:modal>

    <flux:modal wire:model="showDeleteModal" class="max-w-sm">
        <div class="p-6 text-center">
            <p class="font-semibold">Hapus Berita?</p>
            <div class="mt-4 flex justify-center gap-3">
                <flux:button wire:click="$set('showDeleteModal', false)" variant="ghost">Batal</flux:button>
                <flux:button wire:click="delete" variant="danger">Hapus</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
