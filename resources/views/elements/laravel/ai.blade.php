<section id="integration-ia" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col">
        <div class="flex flex-col items-center gap-8 sm:flex-row sm:items-start md:gap-16">
            <div class="border-gray border-t-4 sm:border-r-4 pt-8 sm:pr-8 sm:text-left md:pt-16 md:pr-16">
                <div class="flex flex-col items-start md:flex-row md:items-center gap-8">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        @include('elements.icon.light')
                    </div>
                    <h2>Intégrer l’<span class="text-yellow">intelligence artificielle</span> à votre application</h2>
                </div>
                <p class="text-md my-4 leading-relaxed">
                    Une application métier est le bon endroit pour mettre l’IA au travail&nbsp;: elle connaît vos
                    données, vos règles et vos utilisateurs. J’intègre des agents IA là où ils font gagner du
                    temps, en gardant un humain aux commandes&nbsp;:
                </p>
                <ul class="text-md my-4 flex list-disc flex-col gap-2 pl-6 leading-relaxed">
                    <li>
                        <b>Automatiser les tâches répétitives</b> : tri de demandes, saisie, rédaction de
                        brouillons, relances.
                    </li>
                    <li>
                        <b>Exploiter vos documents</b> : synthèse, extraction d’informations et recherche dans
                        vos contenus internes.
                    </li>
                    <li>
                        <b>Assister vos équipes</b> : un assistant intégré à votre outil, qui répond à partir de
                        vos propres données.
                    </li>
                    <li>
                        <b>Garder la main</b> : validation humaine avant toute action sensible, choix du
                        fournisseur de modèle et suivi des coûts à l’usage.
                    </li>
                </ul>
                <p class="text-md my-4 leading-relaxed">
                    Je l’applique d’abord à mon propre outil&nbsp;: le blog de ce site s’appuie sur des agents IA
                    développés avec Laravel, qui assurent la veille des sources, proposent des sujets et rédigent
                    des brouillons, que je valide avant publication. Retrouvez mes retours dans les
                    <a href="{{ route('category', ['slug' => 'intelligence-artificielle']) }}" class="btn btn-white btn-xs">articles
                        sur l’intelligence artificielle</a>, dont
                    <a href="{{ route('article', ['categorySlug' => 'laravel', 'slug' => 'laravel-ia-agents-garde-fous']) }}" class="btn btn-white btn-xs">Laravel
                        IA&nbsp;: intégrer des agents sans perdre le contrôle</a>.
                </p>
                <p class="text-md my-4 leading-relaxed">
                    Vos prompts contiennent des données personnelles&nbsp;? J’ai développé
                    <a href="{{ route('rgpdMask') }}" class="btn btn-white btn-xs">RGPD Mask pour les masquer avant l’envoi au
                        fournisseur d’IA</a>, puis les restaurer dans la réponse.
                </p>
                <p class="text-md my-4 leading-relaxed">
                    J’utilise aussi l’IA pour développer&nbsp;: elle accélère l’écriture du code et des tests, et
                    chaque ligne livrée reste relue, testée et assumée par un développeur expérimenté.
                    <a href="{{ route('method') }}" class="btn btn-white btn-xs">Voir ma méthode</a>
                </p>
            </div>
        </div>
    </div>
</section>
