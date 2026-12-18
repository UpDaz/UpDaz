<section id="offres" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 !px-0 md:gap-16">
        <h2 class="mx-auto w-full text-left md:text-center text-3xl sm:text-4xl pl-8 md:pl-0">Une offre pour <span class="text-yellow">chaque projet</span></h2>
        <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
            <x-price>
                <x-slot:title>
                    <h3 class="text-md font-text font-light text-white">Site web</h3>
                    <h4 class="text-yellow mb-4 pb-4 text-4xl leading-none">
                        <span>CMS</span>
                    </h4>
                    <p class="mb-4 text-sm font-bold text-white">À partir de 1&nbsp;500&nbsp;€&nbsp;HT · 2 à 6 semaines</p>
                </x-slot:title>
                <div class="flex flex-col gap-2">
                    <x-skills.item text="Design personnalisable" />
                    <x-skills.item text="Édition du contenu (CMS)" />
                    <x-skills.item text="Site moderne et performant" />
                    <x-skills.item text="Hébergement intégré sécurisé" />
                    <x-skills.item text="SEO et contenu structuré pour les moteurs IA" />
                </div>
                <div class="mt-8">
                    <x-button.secondary href="{{ route('webflow') }}" title="Lien page Webflow">
                        En savoir plus<span class="sr-only"> sur les sites CMS Webflow</span>
                    </x-button.secondary>
                </div>
            </x-price>

            <div class="px-8 md:p-0 mb-2 md:order-3 md:col-span-2 lg:order-2 lg:col-span-1">
                <div class="card relative">
                    <x-price>
                        <x-slot:title>
                            <h3 class="text-md font-text font-light text-white">Application web</h3>
                            <h4 class="text-yellow mb-4 pb-4 text-4xl leading-none">
                                <span>sur mesure</span>
                            </h4>
                            <p class="mb-4 text-sm font-bold text-white">À partir de 3&nbsp;000&nbsp;€&nbsp;HT · 1 à 3 mois</p>
                        </x-slot:title>
                        <div class="flex flex-col gap-2">
                            <x-skills.item text="Digitalisation de vos processus métier" />
                            <x-skills.item text="Architecture robuste et sécurisée" />
                            <x-skills.item text="Performances accrues" />
                            <x-skills.item text="Scalable - Montée en puissance" />
                            <x-skills.item text="Écosystème poussé" />
                            <x-skills.item text="Mises à jour régulières de la technologie" />
                            <x-skills.item text="Code challengé par l’IA, relu et testé" />
                            <x-skills.item text="Agents IA intégrables" />
                        </div>
                        <div class="mt-8">
                            <x-button.primary href="{{ route('laravel') }}" title="Développement d’application Laravel à Bordeaux">
                                Découvrir<span class="sr-only"> le développement d’applications web sur mesure</span>
                            </x-button.primary>
                        </div>
                    </x-price>
                </div>
            </div>

            <div class="md:order-2 lg:order-3">
                <x-price>
                    <x-slot:title>
                        <h3 class="font-text font-light text-white">Site</h3>
                        <h4 class="text-yellow mb-4 pb-4 text-4xl leading-none">
                            <span>e-commerce</span>
                        </h4>
                        <p class="mb-4 text-sm font-bold text-white">À partir de 5&nbsp;000&nbsp;€&nbsp;HT · 2 à 3 mois</p>
                    </x-slot:title>
                    <div class="flex flex-col gap-2">
                        <x-skills.item text="Tout ce qu'intègre une application web sur mesure" />
                        <x-skills.item text="Application sur mesure e-commerce grâce à l'extension LunarPHP" />
                        <x-skills.item text="Gestion des produits et des commandes via un panneau d'administration" />
                        <x-skills.item text="Tunnel de commande optimisé pour convertir le visiteur en client" />
                        <x-skills.item text="Aucun frais de transaction sur les ventes" />
                        <x-skills.item text="Interface d'administration personnalisable" />
                        <x-skills.item text="Pensée pour être visible dans les réponses des moteurs IA" />
                    </div>
                    <div class="mt-8">
                        <x-button.secondary href="{{ route('ecommerce') }}" title="Création de site e-commerce sur mesure">
                            En savoir plus<span class="sr-only"> sur les sites e-commerce sur mesure</span>
                        </x-button.secondary>
                    </div>
                </x-price>
            </div>
        </div>
    </div>
</section>
