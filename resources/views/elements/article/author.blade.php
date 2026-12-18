@php
    $offers = [
        'webflow' => ['route' => route('webflow'), 'label' => 'Sites vitrines Webflow'],
        'e-commerce' => ['route' => route('ecommerce'), 'label' => 'Boutiques e-commerce sur mesure'],
        'intelligence-artificielle' => ['route' => route('rgpdMask'), 'label' => 'RGPD Mask, l’IA sans exposer vos données'],
    ];

    $offer = $offers[$category?->slug] ?? ['route' => route('laravel'), 'label' => 'Applications métier sur mesure avec Laravel'];
@endphp

<aside class="container mx-auto max-w-screen-lg" aria-label="À propos de l’auteur">
    <div class="flex flex-col items-center gap-8 rounded-md border-2 border-gray p-8 md:flex-row md:items-start">
        <div class="relative shrink-0 overflow-hidden rounded-md border-2 border-dark">
            @include('elements.html.webp-image', [
                'source' => asset('img/profile.jpg'),
                'alt' => 'Photo de profil de Matthieu DAZORD',
                'width' => '120',
                'height' => '120',
                'class' => 'object-cover object-center',
                'title' => 'Matthieu DAZORD',
            ])
        </div>
        <div class="flex flex-col gap-4">
            <p class="font-title text-xl font-bold">Matthieu DAZORD</p>
            <p class="text-md leading-relaxed">
                À partir de votre expertise métier, de vos enjeux et de vos contraintes, je développe des outils et des
                automatisations adaptés, performants et sécurisés. J’utilise l’IA pour challenger mon travail, dans un
                cadre que je contrôle&nbsp;: chaque livraison est relue et testée.
            </p>
            <p class="text-md">
                Pour aller plus loin&nbsp;: <a href="{{ $offer['route'] }}" class="btn btn-white btn-xs">{{ $offer['label'] }}</a>
            </p>
            <div>
                <x-button.primary href="{{ route('home') }}#contact" :small="true" title="UpDaz : formulaire de contact">
                    Parlons de votre projet
                </x-button.primary>
            </div>
        </div>
    </div>
</aside>
