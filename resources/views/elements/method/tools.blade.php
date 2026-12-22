@php
    $tools = [
        [
            'title' => 'Claude Code (Anthropic)',
            'logos' => ['tools/claude' => 'Claude'],
            'text' => 'Analyse, planification, développement et revue du code.',
            'points' => [
                'Étudie le code existant et les contraintes avant toute modification',
                'Découpe le travail en tâches que je valide',
                'Produit le code et les tests, puis le fait relire par un second agent',
            ],
        ],
        [
            'title' => 'RGPD Mask',
            'link' => 'https://www.rgpd-mask.fr/',
            'logos' => ['rgpd-mask-symbol' => 'RGPD Mask'],
            'text' => 'L’outil que j’ai créé pour masquer les données personnelles.',
            'points' => [
                'Remplace noms, e-mails ou IBAN par des balises, puis les restaure dans la réponse',
                'Modules Make, n8n, Zapier et Airtable, ou intégration dans votre code',
                '16 fournisseurs d’IA pris en charge, service hébergé en France',
            ],
        ],
        [
            'title' => 'Make, n8n ou Zapier',
            'logos' => ['tools/make' => 'Make', 'tools/n8n' => 'n8n', 'tools/zapier' => 'Zapier'],
            'text' => 'Vos automatisations, selon votre existant.',
            'points' => [
                'Relient vos outils entre eux, sans les remplacer',
                'Ajoutent un traitement par IA : tri, synthèse, rédaction de brouillons',
                'Passent par RGPD Mask dès que des données personnelles sont en jeu',
            ],
        ],
        [
            'title' => 'OpenAI, Anthropic, Mistral, etc.',
            'logos' => ['tools/openai' => 'OpenAI', 'tools/anthropic' => 'Anthropic', 'tools/mistralai' => 'Mistral AI'],
            'text' => 'Le modèle intégré à votre application, choisi avec vous.',
            'points' => [
                'Fournisseur retenu selon votre besoin, votre budget et vos contraintes',
                'Suivi des coûts à l’usage',
                'Validation humaine avant toute action sensible',
            ],
        ],
    ];
@endphp

<section id="outils" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto">
        <div class="flex flex-col items-start gap-8 md:flex-row md:items-center">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                @include('elements.icon.programming')
            </div>
            <h2>Les outils au service de votre réussite</h2>
        </div>
        <ul class="grid grid-cols-1 gap-8 pb-4 md:grid-cols-2 2xl:grid-cols-4">
            @foreach ($tools as $tool)
                <li class="relative flex flex-col gap-5 p-6 card">
                    <div class="flex items-center gap-4">
                        @foreach ($tool['logos'] as $logo => $name)
                            <img src="{{ asset("img/logos/{$logo}.svg") }}" alt="{{ $name }}" class="size-8" width="32" height="32" loading="lazy" />
                        @endforeach
                    </div>
                    <h3 class="text-lg">{{ $tool['title'] }}</h3>
                    <p class="text-left">{{ $tool['text'] }}</p>
                    <ul class="flex flex-col gap-2 pl-5 text-sm text-left list-disc">
                        @foreach ($tool['points'] as $point)
                            <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    @isset($tool['link'])
                        <a href="{{ $tool['link'] }}" title="{{ $tool['title'] }} : masquage des données personnelles pour l’IA" class="remt-auto btn btn-white btn-sm">
                            Découvrir {{ $tool['title'] }}
                        </a>
                    @endisset
                </li>
            @endforeach
        </ul>
    </div>
</section>
