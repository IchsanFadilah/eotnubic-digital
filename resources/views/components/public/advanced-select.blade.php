@props([
    'id' => null,
    'placeholder' => 'Pilih...',
    'hasSearch' => false,
    'searchPlaceholder' => 'Cari...',
    'wireModel' => null,
])

@php
    $config = [
        'placeholder' => $placeholder,
        'toggleTag' => '<button type="button" aria-expanded="false"></button>',
        'toggleClasses' => 'hs-select-disabled:pointer-events-none hs-select-disabled:opacity-50 relative w-full cursor-pointer rounded-xl border border-emerald-200 bg-white px-4 py-2.5 pe-9 text-sm text-emerald-900 text-start focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 focus:outline-none',
        'dropdownClasses' => 'mt-1 z-50 w-full max-h-72 p-1 bg-white border border-emerald-100 rounded-xl shadow-lg overflow-hidden overflow-y-auto',
        'optionClasses' => 'hs-selected:bg-emerald-100 hs-selected:text-emerald-800 py-2 px-3 w-full text-sm text-gray-700 cursor-pointer hover:bg-emerald-50 rounded-lg',
        'optionTemplate' => '<div class="flex justify-between items-center w-full"><span data-title></span><span class="hidden hs-selected:block"><svg class="shrink-0 size-4 text-emerald-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span></div>',
        'extraMarkup' => '<div class="absolute top-1/2 end-3 -translate-y-1/2 pointer-events-none"><svg class="shrink-0 size-4 text-emerald-500" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 15 5 5 5-5"/><path d="m7 9 5-5 5 5"/></svg></div>',
    ];

    if ($hasSearch) {
        $config['hasSearch'] = true;
        $config['searchPlaceholder'] = $searchPlaceholder;
        $config['searchWrapperClasses'] = 'p-2 border-b border-emerald-100';
        $config['searchClasses'] = 'w-full rounded-lg border border-emerald-200 bg-white px-3 py-1.5 text-sm placeholder:text-emerald-400 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500';
    }

    $dataAttribute = json_encode($config);
@endphp

<select
    @if($id) id="{{ $id }}" @endif
    @if($wireModel) wire:model="{{ $wireModel }}" @endif
    data-hs-select='{!! $dataAttribute !!}'
    class="hidden"
    {{ $attributes }}
>
    {{ $slot }}
</select>