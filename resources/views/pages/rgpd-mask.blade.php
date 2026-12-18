@extends('layouts.default')

@section('title', 'Masquer les données personnelles avant l’IA (Make, n8n, Zapier) | RGPD Mask par UpDaz')

@section('meta-description', 'RGPD Mask masque les noms, e-mails, téléphones ou IBAN de vos prompts avant l’envoi à OpenAI, Anthropic ou Mistral, puis les restaure. Hébergé à Bordeaux.')

@section('og-image', asset('img/og/rgpd-mask.png'))

@push('structured-data')
    @include('elements.schema.software-application')
    @include('elements.schema.breadcrumb', [
        'links' => ['Masquage des données personnelles pour l’IA' => route('rgpdMask')],
    ])
@endpush

@section('content')
    @include('elements.rgpd-mask.header')
    @include('elements.separators.right')
    <div class="flex flex-col gap-16">
        @include('elements.rgpd-mask.problem')
        @include('elements.rgpd-mask.how')
        @include('elements.separators.center')
        @include('elements.rgpd-mask.integrations')
        @include('elements.separators.extern')
        @include('elements.rgpd-mask.trust')
        @include('elements.separators.left')
        @include('elements.rgpd-mask.pricing')
        @include('elements.separators.right')
        @include('elements.rgpd-mask.articles')
        @include('elements.separators.center')
        @include('elements.rgpd-mask.services')
        @include('elements.separators.extern')
        @include('elements.rgpd-mask.faq')
    </div>
@endsection
