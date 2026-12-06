@php
    $plans = [
        'Gratuit' => [
            'audience' => 'Pour tester sur vos propres scénarios',
            'details' => ['Sans carte bancaire', 'Une clé RGPD Mask'],
        ],
        'Essentiel' => [
            'audience' => 'Pour vos premières automatisations en production',
            'details' => ['Dès 9 € HT par mois', 'Plus d’appels et des prompts plus longs'],
        ],
        'Pro et Entreprise' => [
            'audience' => 'Pour les usages intensifs et les équipes',
            'details' => ['Plusieurs clés, historique plus long', 'Minification et consigne personnalisée'],
        ],
        'Sur mesure' => [
            'audience' => 'Pour les gros volumes',
            'details' => ['Une offre construite selon vos besoins'],
        ],
    ];
@endphp

<section id="tarifs" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <div class="flex flex-col items-center gap-8 text-center">
            <div class="flex items-center justify-center gap-8">
                <div class="*:h-auto *:w-12">
                    @include('elements.icon.hand-tag')
                </div>
                <h2>Une offre adaptée à chaque degré d’utilisation</h2>
            </div>
            <p class="text-md max-w-3xl leading-relaxed">
                Commencez gratuitement, puis changez d’offre à mesure que vos automatisations prennent de l’ampleur.
                Seuls les appels réussis sont décomptés.
            </p>
        </div>
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($plans as $name => $plan)
                <div class="flex flex-col gap-2">
                    <h3 class="text-lg text-yellow">{{ $name }}</h3>
                    <div data-element="line-horizontal" class="-translate-x-1/12 bg-linear-to-r via-gray h-px w-[75%] from-transparent to-transparent"></div>
                    <p class="font-bold">{{ $plan['audience'] }}</p>
                    @foreach ($plan['details'] as $detail)
                        <x-skills.item :text="$detail" />
                    @endforeach
                </div>
            @endforeach
        </div>
        <div class="text-center *:inline-block *:!w-auto">
            <x-button.primary
                href="https://www.rgpd-mask.fr/?utm_source=updaz&utm_medium=page&utm_campaign=rgpd-mask#tarifs"
                target="_blank" rel="noopener" title="Voir les tarifs de RGPD Mask (nouvel onglet)">
                Comparer les offres sur rgpd-mask.fr
            </x-button.primary>
        </div>
    </div>
</section>
