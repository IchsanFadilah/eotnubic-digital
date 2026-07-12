<x-layouts::app.sidebar :title="$title ?? null">
    <div class="flux-main-replaced">
        {{ $slot }}
    </div>
</x-layouts::app.sidebar>
