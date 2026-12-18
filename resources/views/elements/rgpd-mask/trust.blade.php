<section id="confiance" class="-mt-24 pt-24">
    <div class="container mx-auto">
        <div class="flex flex-col gap-8 border-gray sm:border-r-4 sm:py-8 sm:pr-8 sm:text-left md:py-16 md:pr-16">
            <div class="flex flex-col items-start md:flex-row md:items-center gap-8">
                <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                    @include('elements.icon.fingerprint')
                </div>
                <h2>Vos données restent maîtrisées</h2>
            </div>
            <ul class="text-md flex list-disc flex-col gap-2 pl-6 leading-relaxed">
                <li>
                    <b>Hébergé en France</b> : serveurs dans un datacenter à Pessac, en Gironde.
                </li>
                <li>
                    <b>Rien n’est conservé pour restaurer vos données</b> : ni la table de correspondance, ni votre
                    clé d’API du fournisseur d’IA.
                </li>
                <li>
                    <b>Testez avant de brancher</b> : le banc d’essai montre le masquage d’un texte sans rien envoyer
                    à l’IA.
                </li>
                <li>
                    <b>Ajustez la détection</b> : types de données à masquer, types personnalisés (numéros de
                    dossier, de contrat…), exceptions et valeurs protégées.
                </li>
            </ul>
            <p class="text-md leading-relaxed">
                RGPD Mask réduit fortement les données personnelles transmises, mais aucune détection automatique
                n’est infaillible&nbsp;: c’est une obligation de moyens. Le banc d’essai et les exceptions servent justement
                à vérifier et corriger la détection sur vos propres textes.
            </p>
            <p class="text-md leading-relaxed">
                RGPD Mask est édité par UpDaz&nbsp;: je l’ai conçu et je le développe avec la même rigueur que les
                <a href="{{ route('laravel') }}" class="btn btn-white btn-xs">applications métier</a> de mes clients.
            </p>
        </div>
    </div>
</section>
