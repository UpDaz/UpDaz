@php
    $supports = [
        [
            'icon' => 'view-search',
            'title' => 'Comprendre votre métier',
            'items' => [
                ['text' => 'Échanges sur vos processus réels avant toute ligne de code'],
            ],
        ],
        [
            'icon' => 'calendar',
            'title' => 'Piloter le projet',
            'items' => [
                ['text' => 'Points d’avancement réguliers'],
            ],
        ],
        [
            'icon' => 'hand-tag',
            'title' => 'Modéliser vos processus',
            'items' => [
                ['text' => 'Transformer tableurs et échanges de mails en écrans et règles métier'],
            ],
        ],
        [
            'icon' => 'view-dot-com',
            'title' => 'Structurer vos données',
            'items' => [
                ['text' => 'Un modèle de données challengé avant d’être figé'],
            ],
        ],
        [
            'icon' => 'database',
            'title' => 'Connecter vos outils',
            'items' => [
                ['text' => 'API, ERP, CRM, paiement, fournisseurs d’IA'],
            ],
        ],
        [
            'icon' => 'view-search',
            'title' => 'Performance et SEO',
            'items' => [
                ['text' => 'Pages publiques optimisées pour la vitesse'],
            ],
        ],
        [
            'icon' => 'hand-tag',
            'title' => 'Convertir vos visiteurs',
            'items' => [
                ['text' => 'Formulaires et parcours mesurés'],
            ],
        ],
        [
            'icon' => 'pencil',
            'title' => 'Des écrans pensés pour vos équipes',
            'items' => [
                ['text' => 'Écrans validés avec vos équipes avant la mise en ligne'],
            ],
        ],
        [
            'icon' => 'database',
            'title' => 'Livrer et maintenir',
            'items' => [
                ['text' => 'Revue IA et humaine, tests, mises à jour de sécurité'],
            ],
        ],
    ];
@endphp

<section id="accompagnement" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="text-3xl md:text-center sm:text-4xl">Mon accompagnement,<br/>pour votre <span class="text-yellow">application Laravel</span></h2>
        <p class="md:text-center">Laravel est un outil puissant mais obtenir un résultat professionnel demande méthode et expertise.<br/>En tant que développeur Laravel à Bordeaux, <span class="text-nowrap">je vous aide à&nbsp;:</span></p>
        <div class="grid grid-cols-1 gap-4 md:gap-x-8 md:gap-y-16 md:grid-cols-3">

            @foreach($supports as $support)
                <x-skills.box>
                    <x-slot:icon>
                        @include("elements.icon.{$support['icon']}")
                    </x-slot:icon>
                    <x-slot:title>
                        <h3>{{ $support['title'] }}</h3>
                    </x-slot:title>
                    <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                        @foreach($support['items'] as $item)
                            <x-skills.item :text="$item['text']" :href="$item['href'] ?? null" />
                        @endforeach
                    </div>
                </x-skills.box>
            @endforeach
        </div>
    </div>
</section>
