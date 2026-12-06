<section id="rgpd-mask" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col items-center gap-12 md:flex-row md:gap-16">
        <div class="flex flex-col gap-8 md:w-1/2">
            <div class="flex items-center gap-8">
                <div class="*:h-auto *:w-12">
                    @include('elements.icon.fingerprint')
                </div>
                <h2>Mon produit : <span class="text-yellow">RGPD Mask</span></h2>
            </div>
            <p class="text-md leading-relaxed">
                Vos automatisations Make, n8n ou Zapier envoient des données clients à ChatGPT ou Claude ? RGPD Mask
                masque les données personnelles avant l’envoi au fournisseur d’IA, puis les restaure dans la réponse.
            </p>
            <div class="flex flex-col gap-2">
                <x-skills.item text="Un module à remplacer dans votre scénario" />
                <x-skills.item text="16 fournisseurs d’IA pris en charge" />
                <x-skills.item text="Hébergé à Bordeaux, offre gratuite sans carte bancaire" />
            </div>
            <div class="*:inline-block *:!w-auto">
                <x-button.primary href="{{ route('rgpdMask') }}" :small="true" title="Découvrir RGPD Mask">
                    Découvrir RGPD Mask
                </x-button.primary>
            </div>
        </div>
        <div class="w-full md:w-1/2">
            @include('elements.rgpd-mask.example')
        </div>
    </div>
</section>
