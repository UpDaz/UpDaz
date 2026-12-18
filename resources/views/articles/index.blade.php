@extends('layouts.default')

@section('title', 'Articles sur le développement web | UpDaz')

@section('meta-description', 'Articles sur le développement web : Laravel, Webflow, e-commerce, intelligence artificielle, retours d\'expérience et conseils de développeur freelance.')

@push('structured-data')
    @include('elements.schema.breadcrumb', [
        'links' => ['Articles' => route('articles')],
    ])
@endpush

@section('content')
    <div class="container flex flex-col gap-16 mx-auto">
        <div class="relative mt-24 overflow-hidden text-center text-white ">
            <div class="flex flex-col gap-8 mx-auto">
                <h1 class="font-title text-4xl font-bold">Blog&nbsp;: développement web, Laravel et IA appliquée</h1>
                <p class="text-lg font-text font-normal">Les notes de terrain d’un développeur d’applications métier à Bordeaux&nbsp;: ce qui marche, ce qui casse, et comment garder le contrôle de l’IA.</p>
                <div class="text-blue-dark hidden lg:block absolute bottom-1/3 right-0 *:w-full *:h-auto w-1/10">
                    @include('elements.icon.scribble')
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-16 mb-16 md:grid-cols-2 items-start">
            @foreach ($articles->sortByDesc('published_at') as $article)
                @include('elements.article.box')
            @endforeach
        </div>
    </div>
@endsection
