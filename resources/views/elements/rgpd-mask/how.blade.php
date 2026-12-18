<section id="fonctionnement" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <h2 class="text-center text-3xl sm:text-4xl">Comment fonctionne<br /><span class="text-yellow">RGPD
                Mask</span> ?</h2>
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3 md:gap-x-8 md:gap-y-16">
            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.view-search')
                </x-slot:icon>
                <x-slot:title>
                    <h3 class="text-lg">1. Détection et masquage</h3>
                </x-slot:title>
                <p class="text-left">
                    Noms, e-mails, téléphones, adresses, IBAN, numéros de carte… sont repérés dans le prompt et
                    remplacés par des balises comme <code>[NAME_1]</code> ou <code>[EMAIL_1]</code>.
                </p>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.window-cloud')
                </x-slot:icon>
                <x-slot:title>
                    <h3 class="text-lg">2. Envoi au fournisseur d’IA</h3>
                </x-slot:title>
                <p class="text-left">
                    Seul le prompt masqué part chez OpenAI, Anthropic, Mistral ou un autre fournisseur, avec votre
                    propre clé d’API.
                </p>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.check-square')
                </x-slot:icon>
                <x-slot:title>
                    <h3 class="text-lg">3. Restauration</h3>
                </x-slot:title>
                <p class="text-left">
                    Les vraies valeurs sont réinjectées dans la réponse. Votre scénario reçoit un résultat complet,
                    comme avant.
                </p>
            </x-skills.box>
        </div>
        <p class="mx-auto max-w-3xl text-center">
            La table de correspondance entre balises et données n’existe que le temps de la requête&nbsp;: elle n’est
            jamais conservée.
        </p>
    </div>
</section>
