@props([
    'label' => null,
    'type' => 'text',
    'required' => false,
])

<div>
    @if ($label)
        <label class="mb-1 block text-sm font-medium text-emerald-800 dark:text-emerald-200">{{ $label }}</label>
    @endif
    <input 
        type="{{ $type }}" 
        {{ $attributes->class('w-full rounded-lg border border-emerald-200 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-emerald-800 dark:bg-zinc-900') }}
    >
</div>
