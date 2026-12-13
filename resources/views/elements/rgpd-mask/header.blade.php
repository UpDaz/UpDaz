<section>
    <div class="relative flex items-center justify-center py-16 pb-8 lg:min-h-[80vh] lg:pt-8">
        <div class="container mx-auto flex flex-col items-center gap-20 md:flex-row">
            <div class="flex flex-col gap-12 md:w-1/2 md:items-start md:text-left lg:grow">
                <div class="flex flex-col gap-4 items-start">
                    <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                        <img src="{{ asset('img/logos/rgpd-mask-symbol.svg') }}" alt="Logo RGPD Mask" />
                    </div>
                    <h1 class="font-title text-4xl font-bold text-white xl:text-5xl">
                        Masquer les données personnelles avant de les envoyer à l’IA
                    </h1>
                </div>
                <p class="font-text">
                    J’ai conçu <span class="text-yellow">RGPD Mask</span> pour masquer les noms, e-mails ou IBAN de
                    vos automatisations IA (Make, n8n, Zapier, Airtable ou code maison) avant qu’ils ne partent chez
                    OpenAI, Anthropic ou Mistral. Les données sont restaurées dans la réponse.
                </p>
                <div class="grid w-full gap-4 *:w-full lg:grid-cols-2">
                    <x-button.secondary href="#fonctionnement" title="Fonctionnement de RGPD Mask">
                        Comment ça marche ?
                    </x-button.secondary>
                    <x-button.secondary href="#tarifs" title="Tarifs de RGPD Mask">
                        Tarifs
                    </x-button.secondary>
                    <div class="lg:col-span-2">
                        <x-button.primary href="https://www.rgpd-mask.fr/?utm_source=updaz&utm_medium=page&utm_campaign=rgpd-mask" target="_blank" rel="noopener" title="Découvrir RGPD Mask (nouvel onglet)">
                            Découvrir RGPD Mask
                        </x-button.primary>
                    </div>
                </div>
            </div>
            <figure class="flex w-full flex-col gap-3 md:w-1/2">
                <div x-data="{ playing: false }" class="relative w-full overflow-hidden rounded-lg">
                    <template x-if="playing">
                        <video src="{{ asset('videos/rgpd-mask-en-action.mp4') }}" autoplay controls playsinline controlslist="nodownload noplaybackrate noremoteplayback" disablepictureinpicture disableremoteplayback @contextmenu.prevent class="size-full"></video>
                    </template>
                    <button type="button" x-show="!playing" @click="playing = true" class="bg-dark group absolute inset-0 cursor-pointer" aria-label="Lire la vidéo : RGPD Mask en action">
                        <img src="{{ asset('img/rgpd-mask/hero.png') }}" width="1152" height="836" alt="Illustration RGPD Mask en action" fetchpriority="high" class="size-full opacity-35">
                        <span class="btn btn-primary absolute inset-0 m-auto flex size-20 items-center justify-center transition-transform duration-300 group-hover:scale-110 motion-reduce:transition-none" aria-hidden="true">
                            <svg class="ml-1 size-8" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </span>
                    </button>
                </div>
                <figcaption class="font-text text-gray text-sm">
                    RGPD Mask en action : les données personnelles sont masquées avant l’envoi à l’IA, puis
                    restaurées dans la réponse.
                </figcaption>
            </figure>
        </div>
    </div>
</section>
