@props([
    'member',
    'villageName',
    'maxWidth' => 'max-w-7xl',
])

@php
    $defaultGreeting = 'Assalamualaikum Wr. Wb. Selamat datang di portal resmi ' . $villageName . '. Melalui platform digital ini, kami berkomitmen memberikan pelayanan terbaik dan transparan kepada seluruh warga desa.';
    $greeting = $member->bio ?? $defaultGreeting;
    $initial = strtoupper(substr($member->name, 0, 1));
@endphp

<section {{ $attributes->class(['relative py-12 lg:py-16']) }}>
    <div class="mx-auto px-4 lg:px-6" style="max-width: {{ $maxWidth }}">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <span class="inline-block rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold uppercase tracking-widest text-emerald-700">
                    Sambutan
                </span>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-emerald-900 lg:text-4xl">
                    Kata Sambutan Kepala Desa
                </h2>
                <p class="mt-1 text-sm text-gray-600">Pesan untuk seluruh warga {{ $villageName }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-3xl border border-emerald-100 bg-white shadow-xl">
            <div class="grid items-center gap-0 lg:grid-cols-12">
                {{-- Photo Section --}}
                <div class="relative lg:col-span-5">
                    <div class="aspect-[16/10] w-full overflow-hidden lg:aspect-auto lg:h-full">
                        @if ($member->photo_path)
                            <img
                                src="{{ Storage::url($member->photo_path) }}"
                                alt="Foto {{ $member->name }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-emerald-600 to-emerald-800 text-[120px] font-bold text-white/90">
                                {{ $initial }}
                            </div>
                        @endif
                    </div>
                    <div class="absolute bottom-4 left-4 rounded-2xl border border-white/30 bg-white/95 px-4 py-2 shadow-lg backdrop-blur">
                        <p class="text-sm font-semibold text-emerald-900">{{ $member->name }}</p>
                        <p class="text-xs text-emerald-700">{{ $member->position }}</p>
                    </div>
                </div>

                {{-- Message Section --}}
                <div class="p-8 lg:col-span-7 lg:p-12">
                    <div class="mb-6 text-emerald-600">
                        <svg class="h-9 w-9" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                        </svg>
                    </div>

                    <p class="text-lg leading-relaxed text-gray-700 lg:text-xl lg:leading-relaxed">
                        {{ $greeting }}
                    </p>

                    <div class="mt-8 flex items-center gap-4 border-t border-emerald-100 pt-6">
                        <div class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-full border-2 border-emerald-100">
                            @if ($member->photo_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($member->photo_path) }}" alt="" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-emerald-700 text-xl font-bold text-white">
                                    {{ $initial }}
                                </div>
                            @endif
                        </div>
                        <div>
                            <p class="font-semibold text-emerald-900">{{ $member->name }}</p>
                            <p class="text-sm text-emerald-600">{{ $member->position }} — {{ $villageName }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>