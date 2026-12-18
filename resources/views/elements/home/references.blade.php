<section id="references" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 md:gap-16 mx-auto">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-center gap-4 sm:gap-8">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                @include('elements.icon.users-check')
            </div>
            <h2>Les clients Updaz</h2>
        </div>
        <div class="flex flex-col gap-4">
            <h3 class="text-xl">Des retours qui parlent d'eux-mêmes</h3>
            <div class="flex gap-4 md:gap-8 overflow-y-visible items-start -ml-6 p-6 -mt-6 overflow-x-auto no-scrollbar *:w-70 lg:*:w-80 *:shrink-0">
                @foreach($reviews as $review)
                    <x-review :name="$review->name" :source="$review->platform->value" :date="$review->formattedDate()" :rating="$review->rating">
                        {!! nl2br(e($review->content)) !!}
                    </x-review>
                @endforeach
            </div>
        </div>
        <div class="flex flex-col gap-4">
            <h3 class="text-xl">Ils m'ont déjà fait confiance</h3>
            <div class="grid md:grid-cols-2 items-center gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @include('elements.home.references-updaz')
            </div>
        </div>
    </div>
</section>
