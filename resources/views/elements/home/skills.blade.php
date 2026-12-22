@php
    $skills = [
        [
            'icon' => 'calendar',
            'title' => 'Gestion de projet',
            'items' => [
                ['text' => 'Analyse des besoins'],
                ['text' => 'Rédaction du cahier des charges'],
                ['text' => 'Gestion et accompagnement des intervenants'],
                ['text' => 'Proposition du retro-planning'],
                ['text' => 'Suivis de projet'],
                ['text' => 'L’IA relève les oublis et contradictions du cahier des charges'],
            ],
        ],
        [
            'icon' => 'hand-tag',
            'title' => 'Développement sur mesure',
            'items' => [
                ['text' => 'Digitalisation de vos processus métiers'],
                ['text' => 'Outils adaptés aux utilisateurs'],
                ['text' => 'Plateforme ergonomique et optimisée'],
                ['text' => 'Système évolutif et adaptatif'],
                ['text' => 'Intégration d\'APIs RESTful'],
                ['text' => 'Chaque fonctionnalité passe une revue IA, puis une revue humaine'],
            ],
        ],
        [
            'icon' => 'light',
            'title' => 'IA : challenger et automatiser',
            'items' => [
                ['text' => 'Intégration d\'agents IA dans vos outils métier'],
                ['text' => 'Automatisation des tâches répétitives'],
                ['text' => 'Synthèse et tri de vos documents'],
                ['text' => 'Validation humaine des actions sensibles'],
                ['text' => 'Développement assisté par IA, relu et testé'],
            ],
        ],
        [
            'icon' => 'view-dot-com',
            'title' => 'Création de site Webflow',
            'items' => [
                ['text' => 'Personnalisation de thème'],
                ['text' => 'Gestion du contenu CMS'],
                ['text' => 'Mise en place de système de recherches et filtres'],
                ['text' => 'Optimisations techniques SEO'],
                ['text' => 'Installation d’outils “No-Code”'],
            ],
        ],
        [
            'icon' => 'view-search',
            'title' => 'SEO - Référencement naturel',
            'items' => [
                ['text' => 'Amélioration de la qualité de code'],
                ['text' => 'Optimisation des performances'],
                ['text' => 'Optimisation des assets (photos, vidéos, etc)'],
                ['text' => 'Proposition de contenu'],
                ['text' => 'Conseils sur les bonnes pratiques'],
                ['text' => 'Analyse assistée par IA des contenus et des données structurées'],
            ],
        ],
        [
            'icon' => 'database',
            'title' => 'Hébergement / Maintenance',
            'items' => [
                ['text' => 'Mise en ligne'],
                ['text' => 'Support technique réactif'],
                ['text' => 'Mise à jour des modules et des packages'],
                ['text' => 'Reporting des erreurs'],
                ['text' => 'Logs et correction de bugs'],
                ['text' => 'En cas d’incident, analyse des logs avec l’IA pour corriger plus vite'],
            ],
        ],
    ];
@endphp

<section id="competences" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <h2 class="text-center text-3xl sm:text-4xl">Votre projet de A à Z,<br /><span class="text-yellow">à partir de votre métier</span></h2>
        <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-3 md:gap-y-16">
            @foreach($skills as $skill)
                <x-skills.box>
                    <x-slot:icon>
                        @include("elements.icon.{$skill['icon']}")
                    </x-slot:icon>
                    <x-slot:title>
                        <h3>{{ $skill['title'] }}</h3>
                    </x-slot:title>
                    <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                        @foreach($skill['items'] as $item)
                            <x-skills.item :text="$item['text']" :href="$item['href'] ?? null" />
                        @endforeach
                    </div>
                </x-skills.box>
            @endforeach

            <div class="col-span-full">
                <div class="mx-auto grid grid-cols-1 gap-12 md:w-1/2 md:gap-y-16 lg:w-1/3">
                    <x-skills.box>
                        <x-slot:icon>
                            @include('elements.icon.fingerprint')
                        </x-slot:icon>
                        <x-slot:title>
                            <h3>Data / Analytics</h3>
                        </x-slot:title>
                        <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                            <x-skills.item text="Installation des outils de tracking Google" />
                            <x-skills.item text="Mise en place de tunnels de conversion" />
                            <x-skills.item text="Système de protection ReCaptcha" />
                            <x-skills.item text="Reporting des erreurs" />
                            <x-skills.item text="Outils de gestion et de respect du RGPD" :href="route('rgpdMask')" />
                        </div>
                    </x-skills.box>
                </div>
            </div>
        </div>
    </div>
</section>
