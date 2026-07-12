@props([
    'paginate' => null,
    'empty' => 'Tidak ada data.',
])

<div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm dark:border-emerald-900/30 dark:bg-zinc-900">
    @if ($paginate && $paginate->total() === 0)
        <div class="p-8 text-center text-sm text-zinc-500">{{ $empty }}</div>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-emerald-100 text-sm dark:divide-emerald-900/30">
                {{ $slot }}
            </table>
        </div>

        @if ($paginate)
            <div class="border-t border-emerald-100 px-4 py-3 text-xs text-zinc-500 dark:border-emerald-900/30">
                Menampilkan {{ $paginate->firstItem() }}–{{ $paginate->lastItem() }} dari {{ $paginate->total() }}
            </div>
        @endif
    @endif
</div>
