@extends('layouts.default')

@section('title', 'Méthode et charte d’usage de l’IA | UpDaz')

@section('meta-description', 'Je cadre, l’IA produit, je relis et je valide. Les étapes d’un projet, les contrôles, la protection de vos données et ce que l’IA ne fait jamais.')

@push('structured-data')
    @include('elements.schema.breadcrumb', [
        'links' => ['Méthode et charte d’usage de l’IA' => route('method')],
    ])
@endpush

@section('content')
    @include('elements.method.header')
    @include('elements.separators.right')
    <div class="flex flex-col gap-16 pt-16">
        @include('elements.method.steps')
        @include('elements.separators.center')
        <div class="flex flex-col gap-16 sm:gap-0">
            @include('elements.method.limits')
            @include('elements.method.data')
        </div>
        @include('elements.method.tools')
        @include('elements.separators.right')
        @include('elements.method.responsibility')
    </div>
@endsection
