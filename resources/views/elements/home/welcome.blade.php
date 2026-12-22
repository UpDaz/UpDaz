<section class="-mb-18">
    <div class="relative flex items-center justify-center py-8">
        <div class="container flex flex-col items-center gap-16 mx-auto lg:flex-row">
            <div class="flex flex-col gap-12 md:gap-4 md:items-start md:text-left lg:grow xl:w-1/2">
                <h1 class="text-4xl font-bold text-white font-title">
                    Développeur d’applications métier sur mesure à Bordeaux
                </h1>
                <p class="font-text">
                    Sur la base de votre expertise métier, de vos enjeux et de vos contraintes, je développe des <b>outils et des automatisations</b> adaptés, performants et sécurisés.
                    J’utilise l’IA pour challenger mon travail, dans un cadre que je contrôle&nbsp;: chaque livraison est <b>relue et testée</b>, pour un résultat au plus proche de vos ambitions.
                </p>
                <div class="flex flex-wrap items-start gap-2">
                    <x-skills.item text="Applications métier sur mesure avec Laravel" href="{{ route('laravel') }}"/>
                    <x-skills.item text="Boutiques e-commerce sans commission" href="{{ route('ecommerce') }}"/>
                    <x-skills.item text="Sites vitrines Webflow" href="{{ route('webflow') }}"/>
                </div>
                <div class="grid items-start gap-4">
                    <x-button.primary href="#contact" title="UpDaz : formulaire de contact" @click.prevent="scrollToTarget('#contact')" classes="xl:col-span-2">
                        Parlons de votre projet
                    </x-button.primary>
                </div>
            </div>
            <div class="w-full justify-center *:h-auto *:w-full md:w-1/2 lg:flex *:lg:h-[65vh] *:lg:w-auto">
                <img src="{{ asset('img/illustrations/home.svg') }}" alt="" width="263" height="213" fetchpriority="high" />
            </div>
        </div>
    </div>
    @include('elements.reassurance')
</section>
