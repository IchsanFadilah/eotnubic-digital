@props([
    'title' => null,
])

<div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm dark:border-emerald-900/30 dark:bg-zinc-900">
    @if ($title)
        <div class="mb-3 text-sm font-medium text-emerald-700 dark:text-emerald-400">{{ $title }}</div>
    @endif
    {{ $slot }}
</div>
