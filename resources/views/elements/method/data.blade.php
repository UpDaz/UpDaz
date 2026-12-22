<section id="protection-donnees" class="pt-24 -mt-24">
    <div class="container mx-auto">
        <div class="flex flex-col gap-8 sm:border-b-4 border-gray sm:border-l sm:pb-8 sm:pl-8 sm:text-left md:py-16 md:pl-16">
            <div class="flex flex-col items-start gap-8 md:flex-row md:items-center">
                <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                    @include('elements.icon.fingerprint')
                </div>
                <h2>Vos données</h2>
            </div>
            <ul class="flex flex-col gap-2 pl-6 leading-relaxed list-disc text-md">
                <li>
                    <b>Pendant le développement</b>, les agents travaillent sur le code et des données de test.
                </li>
                <li>
                    <b>Dans vos applications et automatisations</b>, les données personnelles sont masquées avec
                    <a href="{{ route('rgpdMask') }}" class="btn btn-white btn-xs">RGPD Mask</a> avant l’envoi au
                    fournisseur d’IA, puis restaurées dans la réponse.
                </li>
                <li>
                    <b>Lors d’un diagnostic d’incident</b>, seuls les extraits de logs nécessaires sont analysés. Ils
                    peuvent contenir des données personnelles, c’est pourquoi je les limite au strict nécessaire.
                </li>
            </ul>
        </div>
    </div>
</section>
