@php
    $supports = [
        [
            'icon' => 'view-dot-com',
            'title' => 'Définir une structure claire et cohérente',
            'items' => [],
        ],
        [
            'icon' => 'view-search',
            'title' => 'Optimiser le référencement (SEO) et les performances',
            'items' => [],
        ],
        [
            'icon' => 'light',
            'title' => 'Préparer votre site pour les moteurs IA',
            'items' => [
                ['text' => 'Données structurées'],
                ['text' => 'Réponses claires aux questions de vos clients'],
                ['text' => 'Informations cohérentes avec votre fiche Google'],
            ],
        ],
        [
            'icon' => 'pencil',
            'title' => 'Concevoir une interface fluide et engageante',
            'items' => [],
        ],
        [
            'icon' => 'hand-tag',
            'title' => 'Vous former à la prise en main du CMS',
            'items' => [],
        ],
    ];
@endphp

<section id="accompagnement" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="text-3xl text-center sm:text-4xl">Mon accompagnement,<br/>de la conception à la mise en ligne</h2>
        <p class="text-center">Webflow rend la création de sites plus accessible, mais obtenir un résultat professionnel demande méthode et expertise.<br/>Chez UpDaz, je vous aide à&nbsp;:</p>
        <div class="grid grid-cols-1 md:gap-x-8 md:gap-y-16 md:grid-cols-3">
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
