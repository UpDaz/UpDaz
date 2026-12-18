@php
    $questions = [
        'Pourquoi choisir Webflow plutôt qu’un autre outil comme WordPress ou Wix ?' =>
            'Webflow offre un excellent équilibre entre flexibilité, performance et simplicité. Contrairement à WordPress, il n’y a pas de plugins à gérer ni de mises à jour techniques à faire. Et à la différence de Wix, le design et le code généré sont propres, rapides et optimisés SEO. C’est la solution idéale pour les entreprises qui veulent un site élégant, stable et facile à administrer.',
        'Puis-je modifier moi-même le contenu de mon site ?' =>
            'Oui, c’est l’un des grands avantages de Webflow. Grâce à son éditeur visuel intégré, vous pouvez modifier textes, images, liens ou articles directement sur le site, sans compétences techniques.',
        'Mon site sera-t-il bien référencé sur Google ?' =>
            'Oui. Webflow intègre des fonctionnalités SEO natives (balises, méta-descriptions, structure du code propre, rapidité d’affichage). Je vous accompagne également pour optimiser les contenus et améliorer votre visibilité sur Google dès la mise en ligne.',
        'Mon site sera-t-il visible dans les réponses de ChatGPT ou du mode IA de Google ?' =>
            'Le site est structuré pour être lu par Google et les moteurs IA : données structurées, réponses claires aux questions de vos clients, informations cohérentes avec votre fiche Google. Personne ne peut garantir d’être cité, mais un site bien structuré part avec un net avantage.',
        'Webflow est-il sécurisé ?' =>
            'Absolument. Les sites Webflow sont hébergés sur Amazon Web Services (AWS), avec certificat SSL automatique, sauvegardes régulières et infrastructure hautement sécurisée. Aucune maintenance technique n’est requise de votre part.',
        'Puis-je connecter Webflow à d’autres outils (CRM, formulaires, newsletter, etc.) ?' =>
            'Oui. Webflow peut être relié à de nombreux outils via Zapier, Make (Integromat) ou des intégrations API (ex. : HubSpot, Airtable, Mailchimp…). Cela permet d’automatiser les envois de formulaires, la gestion de leads ou les campagnes e-mail. Les demandes peuvent aussi passer par un traitement IA (tri, résumé, réponse préparée), avec les données personnelles masquées par RGPD Mask.',
        'Quels sont les coûts liés à Webflow ?' =>
            'Création du site : à partir de 1 500 € HT. Abonnement Webflow : en plus, payé directement à Webflow, mensuel ou annuel selon le type de site (vitrine, CMS, e-commerce). Je vous aide à choisir la formule la plus adaptée selon vos besoins, afin de maîtriser vos dépenses tout en profitant d’un hébergement fiable et performant.',
        'Combien de temps faut-il pour créer un site Webflow ?' =>
            'En moyenne, entre 2 et 6 semaines, selon la complexité du projet et le volume de contenu. Chaque site est conçu sur mesure, avec une phase de design, d’intégration et de test avant la mise en ligne.',
    ];
@endphp

<section id="faq" class="pt-24 -mt-24">
    <div class="container mx-auto">
        <div class="flex flex-col w-full max-w-4xl gap-8 mx-auto mb-8 md:gap-16 md:mb-16">
            <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-8">
                <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                    @include('elements.icon.question-mark')
                </div>
                <h2>Questions fréquentes sur la création de site Webflow</h2>
            </div>
            <div>
                @foreach ($questions as $question => $answer)
                    <x-accordion.item :title="$question">
                        {{ $answer }}
                    </x-accordion.item>
                @endforeach
            </div>
        </div>
    </div>
</section>

@push('structured-data')
    @include('elements.schema.faq', ['questions' => $questions])
@endpush
