<section id="probleme" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col">
        <div class="mt-10 flex flex-col items-center gap-8 sm:flex-row sm:items-start md:gap-16">
            <div class="border-b-4 border-gray sm:mt-0 sm:border-l sm:pb-8 sm:pl-8 sm:text-left md:pb-16 md:pl-16">
                <div class="flex flex-col items-start md:flex-row md:items-center gap-8">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        @include('elements.icon.warning')
                    </div>
                    <h2>Vos automatisations IA envoient-elles des <span class="text-yellow">données
                            personnelles</span> ?</h2>
                </div>
                <p class="text-md my-4 leading-relaxed">
                    Un scénario Make qui résume les e-mails clients, un workflow n8n qui trie des CV, un Zap qui
                    qualifie des fiches contact&nbsp;: chaque fois, le prompt transmis à ChatGPT, Claude ou Mistral contient
                    des noms, des adresses, des numéros de téléphone, parfois des IBAN.
                </p>
                <p class="text-md my-4 leading-relaxed">
                    Ces données quittent alors votre entreprise pour un fournisseur d’IA, souvent situé hors de
                    l’Union européenne. Or le RGPD impose de ne traiter que les données <b>strictement nécessaires</b> à
                    la finalité poursuivie (principe de minimisation). Pour résumer un e-mail ou rédiger une réponse,
                    l’IA n’a pas besoin de savoir qui est votre client.
                </p>
                <p class="text-md my-4 leading-relaxed">
                    Retirer ces données à la main dans chaque scénario est fastidieux et fragile. RGPD Mask le fait
                    automatiquement, au moment de l’appel à l’IA.
                </p>
            </div>
        </div>
    </div>
</section>
