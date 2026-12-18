@props(['name', 'source', 'date', 'rating' => 5])

@php
    $initials = collect(explode(' ', $name))->map(fn($word) => mb_strtoupper(mb_substr($word, 0, 1)))->take(2)->implode('');

    $logoPath = match (strtolower($source)) {
        'google' => 'img/logos/google.svg',
        'malt' => 'img/logos/malt.svg',
        'cosme' => 'img/logos/cosme.svg',
        default => null,
    };

    $logoWidth = match (strtolower($source)) {
        'google' => 47,
        'malt' => 46,
        'cosme' => 59,
        default => null,
    };
@endphp

<div class="card relative flex flex-col gap-5 p-6">
    <div class="flex flex-col-reverse items-start justify-between gap-4 md:flex-row">
        <div class="flex items-center gap-3">
            <div class="border-dark bg-blue flex size-10 shrink-0 items-center justify-center rounded-md border-2 text-sm font-semibold text-white">
                {{ $initials }}
            </div>
            <div class="flex flex-col gap-1">
                <span class="text-left font-semibold leading-none">{{ $name }}</span>
                <div class="flex items-center gap-2 text-xs text-white/75">
                    <span class="sr-only">Note&nbsp;: {{ $rating }} sur 5</span>
                    <span class="flex" aria-hidden="true">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $rating ? 'text-yellow' : 'text-white/30' }} *:size-3">
                                @include('elements.icon.star')
                            </span>
                        @endfor
                    </span>
                    <span aria-hidden="true">·</span>
                    <span class="text-nowrap">{{ $date }}</span>
                </div>
            </div>
        </div>
        <div class="self-end">
            @if ($logoPath)
                <img src="{{ asset($logoPath) }}" alt="{{ $source }}" class="h-4 w-auto shrink-0" loading="lazy" width="{{ $logoWidth }}" height="16" />
            @else
                <span class="text-xs uppercase tracking-widest text-white/75">{{ $source }}</span>
            @endif
        </div>
    </div>
    <p class="text-left italic text-white before:content-['«\00a0'] after:content-['\00a0»']">{{ $slot }}</p>
</div>
