<section>
    <div class="relative flex items-center justify-center py-16 pb-8 lg:min-h-[80vh] lg:pt-8">
        <div class="container flex flex-col items-center gap-16 mx-auto md:flex-row">
            <div class="flex flex-col items-start gap-8 md:gap-12 lg:w-1/2 lg:grow">
                <div class="flex flex-col items-start gap-4">
                    <h1 class="text-4xl font-bold text-white font-title">
                        L'IA au travail, <span class="text-yellow">un développeur aux commandes</span>
                    </h1>
                </div>
                <p class="max-w-3xl font-text">
                    J’utilise l’IA au quotidien pour développer vos <span class="text-yellow">applications métier</span>,
                    dans un cadre que je contrôle&nbsp;: chaque livraison est <span class="text-yellow">relue et testée</span>.
                    Voici quand elle intervient, ce qu’elle voit et ce qu’elle ne fait jamais.
                </p>
                <div class="flex flex-wrap gap-4">
                    <x-button.secondary href="#outils" title="Protection de vos données">
                        Outils
                    </x-button.secondary>
                    <x-button.secondary href="#protection-donnees" title="Protection de vos données">
                        Protection des données
                    </x-button.secondary>
                    <x-button.secondary href="#responsabilite" title="Protection de vos données">
                        Responsabilité
                    </x-button.secondary>
                    <x-button.primary href="{{ route('home') }}#contact" title="UpDaz : formulaire de contact">
                        Parler de votre projet
                    </x-button.primary>
                </div>
            </div>
            <div class="w-full justify-center *:h-auto *:w-full md:w-1/2 lg:flex *:lg:h-[65vh] *:lg:w-auto">
                <img src="{{ asset('img/illustrations/method.svg') }}" alt="" width="809" height="853" fetchpriority="high" />
            </div>
        </div>
    </div>
</section>
