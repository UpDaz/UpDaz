<div class="relative grid h-full grid-cols-[auto_1fr] items-center gap-4 rounded-lg">
    @isset($icon)
        <div class="box box-secondary box-sm relative justify-self-center *:h-auto *:w-8">
            {{ $icon }}
        </div>
    @endisset
    <div class="relative flex min-h-16 items-center">
        @isset($title)
            {{ $title }}
        @endisset
    </div>
    <div class="col-span-2 grow md:pl-8">
        {{ $slot }}
    </div>
</div>
