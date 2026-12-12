<div>
    @if ($articles->count())
        <div class="container mx-auto">
            <hr />
            <div class="pb-16 mt-8">

                <div class="flex flex-col gap-8">
                    <div class="flex flex-col md:flex-row md:items-center gap-8">
                        <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                            @include('elements.icon.book')
                        </div>
                        <h2>Ces articles pourraient vous intéresser</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-8 md:grid-cols-2 items-start">
                        @foreach ($articles->take(4) as $article)
                            @include('elements.article.box')
                        @endforeach
                    </div>
                    @if ($category && $articles->count() > 1)
                    <div class="flex justify-center *:md:!w-auto">
                        <x-button.secondary 
                            title="Lien page catégorie article {{ $category->name }}"
                            href="{{ route('category', ['slug' => $category->slug]) }}">
                            Voir plus d'articles sur le thème {{ $category->name }}
                        </x-button.secondary>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
