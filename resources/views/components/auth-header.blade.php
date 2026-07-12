@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-center">
    <h1 class="text-2xl font-semibold text-emerald-900 dark:text-emerald-100">{{ $title }}</h1>
    <p class="mt-1 text-sm text-emerald-700 dark:text-emerald-300">{{ $description }}</p>
</div>
