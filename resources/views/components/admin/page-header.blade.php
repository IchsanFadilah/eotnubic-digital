@props([
    'title' => '',
    'description' => null,
])

<div class="mb-4">
    <h2 class="text-lg font-semibold text-emerald-900 dark:text-white">{{ $title }}</h2>
    @if ($description)
        <p class="text-sm text-zinc-500">{{ $description }}</p>
    @endif
</div>
