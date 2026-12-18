@extends('layouts.default')

@section('title', "{$article->meta_title} | UpDaz")

@section('meta-description', $article->meta_description)

@section('og-type', 'article')

@if ($article->coverUrl())
    @section('og-image', $article->coverUrl())
@endif

@push('meta')
    <meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}" />
    <meta property="article:modified_time" content="{{ $article->lastModifiedAt()->toIso8601String() }}" />
@endpush

@if ($article->category)
    @push('structured-data')
        @include('elements.schema.breadcrumb', [
            'links' => [
                'Articles' => route('articles'),
                $article->category->name => route('category', ['slug' => $article->category->slug]),
                $article->title => route('article', ['categorySlug' => $article->category->slug, 'slug' => $article->slug]),
            ],
        ])
    @endpush
@endif

@section('content')
    @include('elements.article.structured-data')
    <div class="container mx-auto flex max-w-screen-lg flex-col gap-8">
        <div class="relative mt-12 overflow-hidden text-white lg:mt-24">
            <div class="flex flex-col items-start gap-8">
                <div class="flex flex-col gap-8 md:flex-row items-start md:items-center">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        @include('elements.icon.write-paper')
                    </div>
                    <h1>{{ $article->title }}</h1>
                </div>
                <p class="text-lg">{{ $article->catch_phrase }}</p>
                <div class="flex w-full flex-wrap items-center justify-between gap-4 md:gap-16">
                    <div class="flex flex-col gap-2 items-start">
                        @if ($article->category)
                            <x-breadcrumb :links="[
                                'Articles' => route('articles'),
                                e($article->category->name) => route('category', ['slug' => $article->category->slug]),
                            ]" />
                        @endif
                        <div class="font-title relative col-span-2 mb-1 min-w-0 truncate leading-8 text-white">
                            <span class="text-xs">Catégories&nbsp;:</span>
                            @foreach ($article->categoriesWithMainFirst() as $articleCategory)
                                <a class="btn btn-secondary btn-xs" title="Lien page catégorie article {{ $articleCategory->name }}" href="{{ route('category', ['slug' => $articleCategory->slug]) }}">{{ $articleCategory->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="md:text-right text-sm italic">
                        Publié le <time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->format('d/m/Y') }}</time>
                        @if ($article->wasUpdatedAfterPublication())
                            <br />Mis à jour le <time datetime="{{ $article->content_updated_at->toIso8601String() }}">{{ $article->content_updated_at->format('d/m/Y') }}</time>
                        @endif
                        <br />Par <a href="{{ route('home') }}#presentation" rel="author" class="underline">Matthieu DAZORD</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col gap-4">
            @if ($article->coverUrl())
                @include('elements.html.webp-image', [
                    'source' => $article->coverUrl(),
                    'alt' => $article->title,
                    'width' => 1200,
                    'height' => 630,
                    'loading' => 'eager',
                    'fetchpriority' => 'high',
                    'class' => 'w-full h-auto rounded-lg',
                ])
            @endif
            <div class="article-content">
                {!! $article->content !!}
            </div>
        </div>
    </div>
    @include('elements.article.author', ['category' => $article->category])
    <x-articles-with-same-category :article="$article" />
@endsection

@section('javascript')
    @parent
    <script src="{{ asset('js/article.js') }}" async defer></script>
@endsection
