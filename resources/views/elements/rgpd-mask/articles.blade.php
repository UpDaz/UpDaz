<section id="articles" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-8">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                @include('elements.icon.write')
            </div>
            <h2>Articles sur l’IA et les données personnelles</h2>
        </div>
        <x-last-articles :categoryId="6" />
        <div class="text-center *:inline-block *:!w-auto">
            <x-button.primary href="{{ route('category', ['slug' => 'intelligence-artificielle']) }}" :small="true">Voir tous les articles</x-button.primary>
        </div>
    </div>
</section>
