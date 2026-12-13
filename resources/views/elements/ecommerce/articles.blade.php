<section id="articles" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-8">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                @include('elements.icon.write')
            </div>
            <h2>Articles Lunar et E-commerce</h2>
        </div>
        <x-last-articles :categoryId="4"/>
        <div class="text-center *:!w-auto *:inline-block">
            <x-button.primary href="{{ route('category', ['slug' => 'e-commerce']) }}" :small="true">Voir tous les articles</x-button.primary>
        </div>
    </div>
</section>
