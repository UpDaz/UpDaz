<section>
    <div class="flex items-center justify-center relative py-16 pb-8 lg:pt-8 lg:min-h-[80vh]">
        <div class="container flex flex-col items-center gap-20 mx-auto md:flex-row">
            <div class="flex flex-col gap-12 lg:grow md:w-1/2 md:items-start md:text-left">
                <h1 class="font-title text-4xl font-bold text-white">
                    Création de site Webflow à Bordeaux
                </h1>
                <p class="font-text">
                    Je conçois votre site Webflow à partir de votre métier et de vos clients&nbsp;: <span class="text-yellow">rapide,
                        facile à mettre à jour</span>, et structuré pour être compris par Google comme par les moteurs IA.
                </p>
                <div class="grid *:w-full gap-4 lg:grid-cols-2 w-full">
                    <x-button.secondary href="#presentation" @click.prevent="scrollToTarget('#presentation')"
                        title="Présentation Webflow">
                        À propos de Webflow
                    </x-button.secondary>
                    <x-button.secondary href="#accompagnement" @click.prevent="scrollToTarget('#accompagnement')"
                        title="Accompagnement Webflow">
                        Mon accompagnement
                    </x-button.secondary>
                    <div class="xl:col-span-3">
                        <x-button.primary href="#contact" title="Webflow : formulaire de contact"
                            @click.prevent="scrollToTarget('#contact')" classes="lg:col-span-2 xl:col-span-3">
                            J'ai un projet de site web
                            </x-button-primary>
                    </div>
                </div>
            </div>
            <div class="hidden lg:flex justify-center w-full *:w-full *:h-auto md:w-1/2 *:lg:w-auto *:lg:h-[65vh]">
                <img src="{{ asset('img/illustrations/webflow.svg') }}" alt="" width="355" height="364" fetchpriority="high" />
            </div>
        </div>
    </div>
    @include('elements.reassurance')
</section>
