<div class="relative flex h-full grid-cols-[auto_1fr] flex-col items-start gap-4 rounded-lg">
    <div class="flex gap-4">
        @isset($icon)
            <div class="box box-secondary box-sm relative justify-self-center *:h-auto *:w-8">
                {{ $icon }}
            </div>
        @endisset
        <div class="relative flex items-center min-h-16">
            @isset($title)
                {{ $title }}
            @endisset
        </div>
    </div>
    <div class="col-span-2 grow md:pl-8">
        {{ $slot }}
    </div>
</div>
