<section id="rgpd-mask" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-12">
        <div class="flex flex-col items-start md:items-center gap-8">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                <img src="{{ asset('img/logos/rgpd-mask-symbol.svg') }}" alt="Logo RGPD Mask" />
            </div>
            <h2><span class="text-yellow">RGPD Mask</span>, l’outil que j’ai créé pour utiliser l’IA dans vos automatisations en respectant le RGPD</h2>
        </div>
        <div class="flex flex-col items-center gap-12 lg:flex-row lg:gap-16">
            <div class="flex flex-col gap-8 lg:w-1/2">
                <p class="text-md leading-relaxed">
                    Vos automatisations Make, n8n ou Zapier envoient des données clients à ChatGPT ou Claude&nbsp;? RGPD Mask
                    masque les données personnelles avant l’envoi au fournisseur d’IA, puis les restaure dans la réponse.
                </p>
                <div class="flex flex-col gap-2 items-start">
                    <x-skills.item text="Un module à installer ou remplacer dans votre scénario" href="https://www.rgpd-mask.fr/integrations" target="_blank" />
                    <x-skills.item text="16 fournisseurs d’IA pris en charge dont OpenAI, Anthropic, Mistral, etc" />
                    <x-skills.item text="Hébergé à Bordeaux, offre gratuite sans carte bancaire" />
                </div>
                <div class="*:inline-block *:!w-auto flex flex-col md:flex-row gap-4">
                    <x-button.secondary href="{{ route('rgpdMask') }}" title="En savoir plus sur RGPD Mask">
                        En savoir plus
                    </x-button.secondary>
                    <x-button.primary href="https://www.rgpd-mask.fr/" target="_blank" title="Découvrir RGPD Mask">
                        Découvrir RGPD Mask
                    </x-button.primary>
                </div>
            </div>
            <div class="w-full lg:w-1/2">
                @include('elements.rgpd-mask.example')
            </div>
        </div>
    </div>
</section>
