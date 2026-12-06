@extends('layouts.default')

@section('content')
    <div class="flex flex-col gap-16">
        @include('elements.home.welcome')
        @include('elements.separators.right')
        @include('elements.home.presentation')
        @include('elements.separators.left')
        @include('elements.home.skills')
        @include('elements.separators.center')
        @include('elements.home.rgpd-mask')
        @include('elements.separators.extern')
        @include('elements.home.references')
        @include('elements.separators.center')
        @include('elements.home.pricing')
        @include('elements.separators.extern')
        <div id="contact" class="pt-24 -mt-24">
            @include('elements.contact')
        </div>
        @include('elements.separators.left')
        @include('elements.home.articles')
        @include('elements.separators.right')
        @include('elements.home.faq')
    </div>
@endsection
