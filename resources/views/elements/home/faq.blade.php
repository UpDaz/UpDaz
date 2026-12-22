@php
    $questions = [
        'Quels services propose UpDaz pour la création de site internet à Bordeaux et dans toute la France ?' =>
            'J’accompagne les entreprises dans la création de sites internet performants, que ce soit via Webflow pour des sites modernes, rapides et clé en main, ou via la stack Laravel / TALL (Tailwind, Alpine, Livewire, Laravel) pour des projets web sur mesure. J’interviens aussi sur l’optimisation SEO, la vitesse de chargement et la conversion pour améliorer vos performances digitales.',
        'Quelle est la différence entre un site développé avec Laravel et un site créé avec Webflow ?' =>
            'Un site Laravel/TALL est entièrement sur mesure, idéal pour des applications web ou des fonctionnalités complexes avec un fort impact métier. Un site Webflow est plus rapide à mettre en ligne et convient parfaitement à une entreprise qui veut une présence sur le web avec un site vitrine moderne, responsive et facile à gérer sans compétences techniques.',
        'Comment utilisez-vous l’IA dans vos développements ?' =>
            'Des agents IA produisent une partie du code, à partir d’un plan que j’ai validé. Chaque modification est testée, contrôlée, puis relue par moi avant livraison. J’en suis le seul responsable.',
        'Le code produit avec l’aide de l’IA est-il sûr ?' =>
            'Il suit le même processus que le reste : revue humaine, tests automatisés, mises à jour de sécurité. L’IA augmente le nombre de vérifications, elle ne les remplace pas.',
        'Que deviennent mes données quand vous utilisez l’IA ?' =>
            'Pendant le développement, les agents IA travaillent sur le code et des données de test, jamais sur votre base de production. Dans vos applications et automatisations, les données personnelles sont masquées avec RGPD Mask avant tout envoi à un fournisseur d’IA. Lors d’un diagnostic, seuls les extraits de logs nécessaires sont analysés.',
        'Est-ce que UpDaz travaille uniquement avec des entreprises à Bordeaux ?' =>
            'Non. Même si je suis basé à Bordeaux, je collabore avec des entreprises dans toute la France grâce aux outils en ligne, ce qui permet une collaboration fluide et de confiance.',
        'Combien de temps faut-il pour créer un site internet professionnel avec Webflow ou Laravel ?' =>
            'Un site vitrine Webflow est prêt en 2 à 6 semaines. Une application métier Laravel demande 1 à 3 mois pour une première version en production, une boutique e-commerce sur mesure 2 à 3 mois. Le délai dépend surtout du périmètre et de la disponibilité des contenus.',
        'Combien coûte un projet ?' =>
            'Un site Webflow démarre à 1 500 € HT, une application métier à 3 000 € HT, une boutique e-commerce sur mesure à 5 000 € HT. Le devis dépend ensuite des fonctionnalités, des connexions à vos outils et du volume de contenu.',
        'Proposez-vous l’optimisation SEO pour améliorer la visibilité d’un site internet ?' =>
            'Oui. Chaque site est conçu avec les bonnes pratiques SEO (structure, performances, responsive design). Je peux aussi accompagner sur le référencement naturel (Google) pour attirer plus de trafic qualifié.',
        'Est-ce que je peux gérer le contenu de mon site moi-même après sa mise en ligne ?' =>
            'Oui. Avec Webflow, vous mettez facilement à jour textes, images et contenus. Avec Laravel, je développe une interface d’administration personnalisée pour que vous gériez votre site internet en toute autonomie, selon vos besoins.',
        'Proposez-vous un suivi et une maintenance après la création du site internet ?' =>
            'Oui. Je propose des forfaits de maintenance et d’accompagnement : mises à jour techniques, sécurité, évolution de fonctionnalités et optimisation continue pour que votre site reste performant.',
    ];
@endphp

<section id="faq" class="pt-24 -mt-24">
    <div class="container mx-auto">
        <div class="flex flex-col w-full max-w-4xl gap-8 mx-auto mb-8 md:gap-16 md:mb-16">
            <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-8">
                <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                    @include('elements.icon.question-mark')
                </div>
                <h2>Questions fréquentes</h2>
            </div>
            <div>
                @foreach ($questions as $question => $answer)
                    <x-accordion.item :title="$question">
                        {{ $answer }}
                    </x-accordion.item>
                @endforeach
            </div>
            <p class="text-center">
                Étapes, contrôles, données&nbsp;:
                <a href="{{ route('method') }}" class="btn btn-white btn-xs">voir ma méthode et ma charte d’usage de l’IA</a>
            </p>
        </div>
    </div>
</section>

@push('structured-data')
    @include('elements.schema.faq', ['questions' => $questions])
@endpush
