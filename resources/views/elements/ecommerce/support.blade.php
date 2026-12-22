@php
    $supports = [
        [
            'icon' => 'view-search',
            'title' => 'Cadrer votre catalogue, vos tarifs et vos règles de vente',
            'items' => [],
        ],
        [
            'icon' => 'pencil',
            'title' => 'Concevoir un tunnel de commande qui convertit le visiteur en client',
            'items' => [],
        ],
        [
            'icon' => 'hand-tag',
            'title' => 'Installer le paiement et les modes de livraison adaptés',
            'items' => [],
        ],
        [
            'icon' => 'database',
            'title' => 'Connecter votre logistique, vos transporteurs et votre emailing',
            'items' => [],
        ],
        [
            'icon' => 'view-dot-com',
            'title' => 'Optimiser le référencement pour Google et les moteurs IA',
            'items' => [
                ['text' => 'Fiches produits structurées (prix, disponibilité) que Google, ChatGPT ou Perplexity savent lire'],
                ['text' => 'Flux produits automatique pour Google Merchant Center'],
                ['text' => 'Mode IA de Google : protéger le trafic e-commerce', 'href' => route('article', ['categorySlug' => 'intelligence-artificielle', 'slug' => 'mode-ia-google-trafic-ecommerce'])],
            ],
        ],
        [
            'icon' => 'calendar',
            'title' => 'Mettre en ligne, maintenir et faire évoluer votre boutique',
            'items' => [
                ['text' => 'Chaque évolution passe une revue assistée par l’IA, puis une relecture et des tests humains'],
            ],
        ],
    ];
@endphp

<section id="accompagnement" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="text-3xl md:text-center sm:text-4xl">Mon accompagnement,<br />pour votre <span class="text-yellow">site e-commerce</span></h2>
        <p class="md:text-center">Un seul interlocuteur, du premier échange à la maintenance de votre boutique.<br />Chez UpDaz, je vous aide à&nbsp;:</p>
        <div class="grid grid-cols-1 gap-4 md:gap-x-8 md:gap-y-16 md:grid-cols-2">
            @foreach($supports as $support)
                <x-skills.box>
                    <x-slot:icon>
                        @include("elements.icon.{$support['icon']}")
                    </x-slot:icon>
                    <x-slot:title>
                        <h3>{{ $support['title'] }}</h3>
                    </x-slot:title>
                    @if($support['items'])
                    <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                        @foreach($support['items'] as $item)
                            <x-skills.item :text="$item['text']" :href="$item['href'] ?? null" />
                        @endforeach
                    </div>
                    @endif
                </x-skills.box>
            @endforeach
        </div>
    </div>
</section>
