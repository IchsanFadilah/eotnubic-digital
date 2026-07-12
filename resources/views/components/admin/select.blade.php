@props([
    'label' => null,
])

<div>
    @if ($label)
        <label class="mb-1.5 block text-sm font-semibold text-emerald-800">{{ $label }}</label>
    @endif
    <select {{ $attributes->class('w-full rounded-xl border border-emerald-200 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500') }}>
        {{ $slot }}
    </select>
</div>
