<section>
    <div class="relative flex items-center justify-center py-16 pb-8 lg:min-h-[80vh] lg:pt-8">
        <div class="container mx-auto flex flex-col items-center gap-20 md:flex-row">
            <div class="flex flex-col gap-12 md:w-1/2 md:items-start md:text-left lg:grow">
                <h1 class="font-title text-4xl font-bold text-white xl:text-5xl">
                    Masquer les données personnelles avant de les envoyer à l’IA
                </h1>
                <p class="font-text">
                    J’ai conçu <span class="text-yellow">RGPD Mask</span> pour masquer les noms, e-mails ou IBAN de
                    vos automatisations IA (Make, n8n, Zapier, Airtable ou code maison) avant qu’ils ne partent chez
                    OpenAI, Anthropic ou Mistral. Les données sont restaurées dans la réponse.
                </p>
                <div class="grid w-full gap-4 *:w-full lg:grid-cols-2">
                    <x-button.secondary href="#fonctionnement"
                        title="Fonctionnement de RGPD Mask">
                        Comment ça marche
                    </x-button.secondary>
                    <x-button.secondary href="#tarifs"
                        title="Tarifs de RGPD Mask">
                        Tarifs
                    </x-button.secondary>
                    <div class="lg:col-span-2">
                        <x-button.primary
                            href="https://www.rgpd-mask.fr/?utm_source=updaz&utm_medium=page&utm_campaign=rgpd-mask"
                            target="_blank" rel="noopener" title="Découvrir RGPD Mask (nouvel onglet)">
                            Découvrir RGPD Mask
                        </x-button.primary>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2">
                @include('elements.rgpd-mask.masking-demo')
            </div>
        </div>
    </div>
</section>
