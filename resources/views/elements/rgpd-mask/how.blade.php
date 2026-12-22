<section id="fonctionnement" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="text-3xl text-center sm:text-4xl"><span class="text-yellow">RGPD
                Mask</span><br />comment ça fonctionne&nbsp;?</h2>
        <div class="flex flex-col items-center gap-12 lg:flex-row lg:gap-16">
            <div class="flex flex-col gap-12 lg:w-3/5">
                <x-skills.box>
                    <x-slot:icon>
                        @include('elements.icon.view-search')
                    </x-slot:icon>
                    <x-slot:title>
                        <h3>1. Détection et masquage</h3>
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
                        <h3>2. Envoi au fournisseur d’IA</h3>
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
                        <h3>3. Restauration</h3>
                    </x-slot:title>
                    <p class="text-left">
                        Les vraies valeurs sont réinjectées dans la réponse. Votre scénario reçoit un résultat complet,
                        comme avant.
                    </p>
                </x-skills.box>
            </div>
            <figure class="flex flex-col w-full gap-3 lg:w-2/5">
                <div x-data="{ playing: false }" class="relative w-full overflow-hidden card aspect-1152/836">
                    <template x-if="playing">
                        <video src="{{ asset('videos/rgpd-mask-en-action.mp4') }}" autoplay controls playsinline controlslist="nodownload noplaybackrate noremoteplayback" disablepictureinpicture disableremoteplayback @contextmenu.prevent class="size-full"></video>
                    </template>
                    <button type="button" x-show="!playing" @click="playing = true" class="absolute inset-0 cursor-pointer bg-dark group" aria-label="Lire la vidéo : RGPD Mask en action">
                        <img src="{{ asset('img/rgpd-mask/hero.png') }}" width="1152" height="836" alt="Illustration RGPD Mask en action" loading="lazy" class="size-full opacity-35">
                        <span class="absolute inset-0 flex items-center justify-center m-auto transition-transform duration-300 btn btn-primary size-20 group-hover:scale-90 motion-reduce:transition-none" aria-hidden="true">
                            <svg class="ml-1 size-8" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </span>
                    </button>
                </div>
                <figcaption class="text-sm font-text text-gray">
                    RGPD Mask en action&nbsp;: les données personnelles sont masquées avant l’envoi à l’IA, puis
                    restaurées dans la réponse.
                </figcaption>
            </figure>
        </div>
        <p class="max-w-3xl mx-auto text-center">
            La table de correspondance entre balises et données n’existe que le temps de la requête&nbsp;: elle n’est
            jamais conservée.
        </p>
    </div>
</section>
