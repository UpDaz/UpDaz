<!DOCTYPE HTML>
<html lang="fr" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    @php
        $defaultTitle = 'Développeur Laravel & Webflow freelance à Bordeaux – UpDaz';
        $defaultDescription = 'Développeur web freelance à Bordeaux : applications métier et e-commerce sur mesure avec Laravel, sites vitrines Webflow. Conseil et maintenance.';
    @endphp
    <title>@yield('title', $defaultTitle)</title>
    <meta name="description" content="@yield('meta-description', $defaultDescription)" />
    <meta property="og:type" content="@yield('og-type', 'website')" />
    <meta property="og:site_name" content="UpDaz" />
    <meta property="og:locale" content="fr_FR" />
    <meta property="og:title" content="@yield('title', $defaultTitle)" />
    <meta property="og:description" content="@yield('meta-description', $defaultDescription)" />
    <meta property="og:image" content="@yield('og-image', asset('img/og/updaz.png'))" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta name="twitter:card" content="summary_large_image" />
    @stack('meta')
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="index,follow" />
    <meta name="author" content="Matthieu DAZORD" />
    <meta name="application-name" content="UpDaz" />
    <link rel="icon" href="{{ asset('img/favicon.png') }}" type="image/png">
    <x-canonical-url />
    @include('elements.fonts')
    @vite('resources/css/app.css')
    @include('elements.structured-data')
    @stack('structured-data')
    @include('elements.google-analytics')
</head>

<body class="text-white overflow-x-hidden bg-linear-to-br from-blue to-blue-dark">
    <div class="relative">
        <div class="absolute top-0 left-0 w-2 h-full md:w-4 background"></div>
        <div class="absolute top-0 right-0 w-2 h-full md:w-4 background"></div>
        <div class="min-h-[90vh]">
            @include('elements.menu')
            <main class="md:-mt-34 md:pt-34">
                @yield('content')
            </main>
        </div>
    </div>
    @include('elements.footer')
    {{-- @include('elements.cookie-banner') --}}
</body>

@vite('resources/js/app.js')
@yield('javascript')

</html>
