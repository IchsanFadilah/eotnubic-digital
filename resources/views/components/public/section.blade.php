@props([
'variant' => 'gradient',
'title' => null,
'subtitle' => null,
'container' => true,
'maxWidth' => 'max-w-7xl',
'containerClass' => null,
])

@php
$variantClass = match ($variant) {
'gradient' => 'section-emerald-gradient',
'pattern' => 'section-emerald-pattern',
'layered' => 'section-layered',
'white-card' => 'section-white-card',
default => 'section-emerald-gradient',
};

$needsInner = in_array($variant, ['layered', 'white-card'], true);
$textOnDark = $variant === 'layered';

$innerContainerClasses = collect([
$needsInner ? 'section-inner' : 'relative z-10',
$container ? 'mx-auto px-4 lg:px-6' : null,
$container ? $maxWidth : null,
! $needsInner && $container ? 'py-12 lg:py-16' : null,
$containerClass,
])->filter()->implode(' ');
@endphp

<section {{ $attributes->class(["relative {$variantClass}"]) }}>
    @if ($needsInner)
    <div @class($innerContainerClasses)>
        @if ($title || $subtitle)
        <div class="mb-8 text-center lg:mb-12">
            @if ($title)
            <h2 @class([ 'text-2xl font-bold tracking-tight lg:text-3xl' , 'text-white'=> $textOnDark,
                'text-emerald-900' => ! $textOnDark,
                ])>
                {{ $title }}
            </h2>
            @endif
            @if ($subtitle)
            <p @class([ 'mt-2 text-base lg:text-lg' , 'text-emerald-100'=> $textOnDark,
                'text-gray-600' => ! $textOnDark,
                ])>
                {{ $subtitle }}
            </p>
            @endif
        </div>
        @endif

        {{ $slot }}
    </div>
    @else
    <div @class($innerContainerClasses)>
        @if ($title || $subtitle)
        <div class="mb-8 text-center lg:mb-12">
            @if ($title)
            <h2 class="text-2xl font-bold tracking-tight text-emerald-900 lg:text-3xl">
                {{ $title }}
            </h2>
            @endif
            @if ($subtitle)
            <p class="mt-2 text-base text-gray-600 lg:text-lg">
                {{ $subtitle }}
            </p>
            @endif
        </div>
        @endif

        {{ $slot }}
    </div>
    @endif
</section>