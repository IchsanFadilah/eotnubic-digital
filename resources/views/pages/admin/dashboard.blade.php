<?php

use App\Models\AgendaEvent;
use App\Models\ContactMessage;
use App\Models\LetterApplication;
use App\Models\NewsArticle;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.admin')] #[Title('Dashboard')] class extends Component {
    public function with(): array
    {
        return [
            'stats' => [
                'news' => NewsArticle::query()->count(),
                'pendingLetters' => LetterApplication::query()->where('status', 'pending')->count(),
                'unreadContacts' => ContactMessage::query()->where('is_read', false)->count(),
                'upcomingEvents' => AgendaEvent::query()->where('start_at', '>=', now())->count(),
            ],
            'recentActivities' => collect()
                ->merge(LetterApplication::latest()->limit(4)->get()->map(fn($i) => [
                    'type' => 'surat', 'title' => $i->applicant_name . ' — ' . $i->tracking_number, 'subtitle' => 'Permohonan surat', 'time' => $i->created_at
                ]))
                ->merge(ContactMessage::latest()->limit(3)->get()->map(fn($i) => [
                    'type' => 'kontak', 'title' => $i->subject, 'subtitle' => $i->name, 'time' => $i->created_at
                ]))
                ->sortByDesc('time')->take(6)->values(),
            'upcomingEvents' => AgendaEvent::where('start_at', '>=', now())->orderBy('start_at')->limit(5)->get(),
        ];
    }
}; ?>

<div class="space-y-8">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-emerald-950 dark:text-white">Dashboard</h1>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Ringkasan untuk {{ $villageSettings->villageName() ?? 'Desa Cibuntu' }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-admin.card>
            <div class="text-sm text-emerald-600">Total Berita</div>
            <div class="mt-1 text-3xl font-semibold">{{ $stats['news'] }}</div>
        </x-admin.card>
        <x-admin.card>
            <div class="text-sm text-amber-600">Surat Menunggu</div>
            <div class="mt-1 text-3xl font-semibold">{{ $stats['pendingLetters'] }}</div>
        </x-admin.card>
        <x-admin.card>
            <div class="text-sm text-sky-600">Kontak Belum Dibaca</div>
            <div class="mt-1 text-3xl font-semibold">{{ $stats['unreadContacts'] }}</div>
        </x-admin.card>
        <x-admin.card>
            <div class="text-sm text-violet-600">Agenda Mendatang</div>
            <div class="mt-1 text-3xl font-semibold">{{ $stats['upcomingEvents'] }}</div>
        </x-admin.card>
    </div>

    <div>
        <div class="mb-3 text-sm font-semibold text-emerald-700 dark:text-emerald-400">Aksi Cepat</div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            <a href="{{ route('admin.news') }}" class="rounded-2xl border border-emerald-100 bg-white p-4 text-center shadow-sm hover:border-emerald-200 dark:bg-zinc-900">+ Berita</a>
            <a href="{{ route('admin.agenda') }}" class="rounded-2xl border border-emerald-100 bg-white p-4 text-center shadow-sm hover:border-emerald-200 dark:bg-zinc-900">+ Agenda</a>
            <a href="{{ route('admin.announcements') }}" class="rounded-2xl border border-emerald-100 bg-white p-4 text-center shadow-sm hover:border-emerald-200 dark:bg-zinc-900">+ Pengumuman</a>
            <a href="{{ route('admin.gallery') }}" class="rounded-2xl border border-emerald-100 bg-white p-4 text-center shadow-sm hover:border-emerald-200 dark:bg-zinc-900">Galeri</a>
            <a href="{{ route('admin.letters') }}" class="rounded-2xl border border-emerald-100 bg-white p-4 text-center shadow-sm hover:border-emerald-200 dark:bg-zinc-900">Surat</a>
            <a href="{{ route('admin.settings') }}" class="rounded-2xl border border-emerald-100 bg-white p-4 text-center shadow-sm hover:border-emerald-200 dark:bg-zinc-900">Pengaturan</a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div>
            <div class="mb-3 text-sm font-semibold text-emerald-700 dark:text-emerald-400">Aktivitas Terbaru</div>
            <x-admin.data-table>
                <tbody>
                    @forelse ($recentActivities as $a)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $a['title'] }}</td>
                            <td class="px-4 py-3 text-xs text-zinc-500">{{ $a['time']->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-sm text-zinc-500">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </x-admin.data-table>
        </div>

        <div>
            <div class="mb-3 text-sm font-semibold text-emerald-700 dark:text-emerald-400">Agenda Mendatang</div>
            <x-admin.data-table>
                <tbody>
                    @forelse ($upcomingEvents as $e)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $e->title }}</td>
                            <td class="px-4 py-3 text-xs text-zinc-500">{{ $e->start_at->translatedFormat('d M H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-4 py-6 text-center text-sm text-zinc-500">Tidak ada agenda.</td></tr>
                    @endforelse
                </tbody>
            </x-admin.data-table>
        </div>
    </div>
</div>
