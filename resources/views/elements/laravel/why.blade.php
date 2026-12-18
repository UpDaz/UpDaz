<section id="quelle-utilisation" class="-mt-24 pt-24">
    <div class="container mx-auto">
        <div class="flex flex-col-reverse gap-16 sm:flex-row sm:gap-0">
            <div class="border-gray flex flex-col items-start justify-start gap-8 py-8 sm:w-3/4 sm:border-r-4 sm:border-t-0 sm:pr-8 sm:text-left md:py-16 md:pr-16">
                <div class="flex flex-col items-start md:flex-row md:items-center gap-8">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        @include('elements.icon.check-list')
                    </div>
                    <h2>
                        Quelles applications développer avec Laravel&nbsp;?
                    </h2>
                </div>
                <p class="text-md leading-relaxed">
                    Contrairement à des outils comme <a href="{{ route('webflow') }}" class="btn btn-white btn-xs">Webflow</a>,
                    Prestashop ou WordPress, qui imposent une base standardisée, un framework permet de modeler votre
                    application selon vos besoins, avec plus de <b>flexibilité</b>, de <b>performance</b> et de
                    <b>sécurité</b>. Quelques exemples de projets&nbsp;:
                </p>
                <ul class="text-md flex list-disc flex-col gap-2 pl-6 leading-relaxed">
                    <li><b>CRM et outils de gestion sur mesure</b> : suivi des clients, devis, facturation, planning.</li>
                    <li><b>Outils internes et back-offices</b> : digitalisation de processus métier, tableaux de bord,
                        gestion des stocks ou des commandes.</li>
                    <li><b>Extranets et portails clients</b> : espaces sécurisés pour vos clients, partenaires ou
                        équipes.</li>
                    <li><b>API et connecteurs</b> : échanges avec votre ERP, votre CRM, une application mobile ou des
                        services tiers (paiement, logistique, emailing).</li>
                    <li><b>Plateformes SaaS et gestion d’abonnements</b> : comptes utilisateurs, rôles, paiement
                        récurrent. Pour choisir entre un SaaS du marché et un outil à vous, voir
                        <a href="{{ route('article', ['categorySlug' => 'developpement', 'slug' => 'saas-proprietaire-sur-mesure-laravel']) }}" class="btn btn-white btn-xs">SaaS
                            propriétaire ou sur-mesure Laravel</a>.</li>
                    <li><b>Intégration d’intelligence artificielle</b> : agents et assistants branchés sur vos
                        données, voir <a href="#integration-ia" class="btn btn-white btn-xs">l’IA dans votre application</a>.</li>
                    <li><b>E-commerce sur mesure</b> : une boutique en ligne sans abonnement ni commission, comme
                        celle de PadelReference, voir la
                        <a href="{{ route('ecommerce') }}" class="btn btn-white btn-xs">création de site e-commerce sur mesure
                            à Bordeaux</a>.
                    </li>
                </ul>
            </div>
            <div class="max-w-full pt-8 sm:pl-8 md:w-1/4 md:pt-16 lg:px-12">
                <div class="sticky sm:top-24">
                    <div class="relative mx-8 md:mx-0">
                        <div class="overflow-hidden rounded-md border-2 border-dark">
                            <img src="{{ asset('img/logos/laravel.svg') }}" class="w-full bg-white p-5" alt="Logo Laravel" width="50" height="52">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
