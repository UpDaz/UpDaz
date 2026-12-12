<div class="article relative flex grid-cols-3 flex-col items-start justify-center gap-8">
    <div class="col-span-3 flex flex-col justify-start gap-4 self-start">
        <h3 class="text-xl text-white">
            <a class="hover:underline" href="{{ route('article', ['categorySlug' => $article->category->slug, 'slug' => $article->slug]) }}">{{ $article->title }}</a>
        </h3>

        <div class="flex w-full min-w-0 flex-wrap justify-start gap-1 overflow-hidden">
            @foreach ($article->categoriesWithMainFirst() as $articleCategory)
                <a class="btn btn-secondary btn-xs" title="Lien page catégorie article {{ $articleCategory->name }}" href="{{ route('category', ['slug' => $articleCategory->slug]) }}">{{ $articleCategory->name }}</a>
            @endforeach
            <span class="font-title ml-auto mt-3 text-xs">
                {{ $article->published_at->format('d/m/Y') }}
            </span>
        </div>
        <p>
            {{ $article->catch_phrase }}
        </p>
        <div class="*:inline-block *:!w-auto">
            <a class="btn btn-white btn-sm" title="Lien page article {{ $article->title }}" href="{{ route('article', ['categorySlug' => $article->category->slug, 'slug' => $article->slug]) }}">
                Lire l'article<span class="sr-only"> : {{ $article->title }}</span>
            </a>
        </div>
    </div>
</div>
