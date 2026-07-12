@props([
'title',
'subtitle' => null,
'breadcrumbs' => [],
])

<div class="relative overflow-hidden bg-gradient-to-br from-emerald-700 via-emerald-800 to-green-900 py-10 lg:py-12">
    <div class="pointer-events-none absolute -right-20 -top-20 size-80 rounded-full bg-emerald-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 -left-20 size-60 rounded-full bg-amber-400/10 blur-3xl"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 lg:px-6">
        @if (count($breadcrumbs) > 0)
        <nav aria-label="Breadcrumb" class="mb-4">
            <ol class="flex flex-wrap items-center gap-2 text-sm text-emerald-200">
                @foreach ($breadcrumbs as $index => $crumb)
                <li class="flex items-center gap-2">
                    @if ($index > 0)
                    <svg class="size-3 text-emerald-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                    @endif
                    @if (isset($crumb['route']))
                    <a href="{{ route($crumb['route']) }}" class="transition-colors hover:text-white">{{ $crumb['label'] }}</a>
                    @else
                    <span class="text-white" aria-current="page">{{ $crumb['label'] }}</span>
                    @endif
                </li>
                @endforeach
            </ol>
        </nav>
        @endif

        <h1 class="text-3xl font-bold tracking-tight text-white lg:text-4xl">{{ $title }}</h1>
        @if ($subtitle)
        <p class="mt-3 max-w-2xl text-base text-emerald-100 lg:text-lg">{{ $subtitle }}</p>
        @endif
    </div>
</div>