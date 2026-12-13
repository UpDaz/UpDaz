<div x-data='{ open: false }' x-id="['accordion-panel']" class="card relative mb-4 flex flex-col overflow-hidden">
    <h3 class="text-base md:text-lg">
        <button type="button" class="hover:bg-blue flex flex-col sm:flex-row w-full items-center justify-between gap-4 md:gap-8 pb-0 sm:pb-8 p-8 text-left md:px-16"
            @click="open = !open" :aria-expanded="open.toString()" :aria-controls="$id('accordion-panel')">
            <span>{!! $title !!}</span>
            <span class="w-8 h-8 shrink-0 *:w-full *:max-w-full transition-transform duration-200 ease-out-expo motion-reduce:transition-none" :class="open ? '' : 'sm:-rotate-90'" aria-hidden="true">
                @include('elements.icon.arrow-down')
            </span>
        </button>
    </h3>
    <div :id="$id('accordion-panel')" class="relative overflow-hidden [interpolate-size:allow-keywords] transition-[height] duration-300 ease-out-expo motion-reduce:transition-none"
        :style="open ? 'height: auto;' : 'height: 0;'" :inert="!open">
        <div class="p-8 [&>h3]:font-bold [&_a]:underline [&_p]:mb-4 [&_strong]:font-semibold">
            {!! $slot !!}
        </div>
    </div>
</div>
