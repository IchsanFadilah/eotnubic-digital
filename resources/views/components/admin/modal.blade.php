@props([
    'name' => null,
    'maxWidth' => '2xl',
])

@php
    $modalName = $name ?? 'modal-' . uniqid();
    $maxWidthClass = match($maxWidth) {
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        default => 'max-w-2xl',
    };
@endphp

<flux:modal name="{{ $modalName }}" class="sm:{{ $maxWidthClass }}">
    <div class="space-y-4">
        @if (isset($header))
            <div class="flex items-center justify-between">
                {{ $header }}
                <flux:button variant="ghost" size="sm" icon="x-mark" x-on:click="$flux.modal('{{ $modalName }}').close()" />
            </div>
        @endif

        <div>
            {{ $slot }}
        </div>

        @if (isset($footer))
            <div class="flex justify-end gap-2 border-t pt-4 dark:border-zinc-700">
                {{ $footer }}
            </div>
        @endif
    </div>
</flux:modal>
