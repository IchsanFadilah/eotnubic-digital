@props([
    'title' => null,
])

@php
    $pageTitle = filled($title ?? null)
        ? $title.' - '.$villageSettings->villageName()
        : $villageSettings->villageName().' — Portal Resmi Desa';

    $logoUrl = $villageSettings->logo()
        ? \Illuminate\Support\Facades\Storage::url($villageSettings->logo())
        : null;

    $faviconUrl = $villageSettings->favicon()
        ? \Illuminate\Support\Facades\Storage::url($villageSettings->favicon())
        : null;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $villageSettings->tagline() ?? 'Portal resmi pemerintahan desa' }}">

        <title>{{ $pageTitle }}</title>

        @if ($faviconUrl)
            <link rel="icon" href="{{ $faviconUrl }}">
        @else
            <link rel="icon" href="/favicon.ico" sizes="any">
            <link rel="icon" href="/favicon.svg" type="image/svg+xml">
            <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @endif

        @fonts

        @vite(['resources/css/public.css', 'resources/js/public.js'])
        @livewireStyles
    </head>
    <body class="public-site flex min-h-screen flex-col bg-white">
        <x-public.navbar :village-settings="$villageSettings" :logo-url="$logoUrl" />

        <main class="flex-1">
            {{ $slot }}
        </main>

        <x-public.footer :village-settings="$villageSettings" :logo-url="$logoUrl" />

        @livewireScripts
    </body>
</html>