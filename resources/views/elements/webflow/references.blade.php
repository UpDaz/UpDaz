<section id="references" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-16 mx-auto">
        <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-4 sm:gap-8">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                @include('elements.icon.users-check')
            </div>
            <h2>Mes références utilisant Webflow</h2>
        </div>
        <div class="grid items-start gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            <x-reference title="B.Records">
                <a href="https://www.b-records.fr/" target="_blank" title="B.Records" class="btn btn-white w-full">
                    <img src="{{ asset('img/references/b-records.png') }}" width="138" height="30"
                        alt="B-Records logo" title="B.Records logo" loading="lazy" class="mx-auto max-h-16 w-auto" />
                </a>
                <p class="mt-3 text-sm">Refonte du site&nbsp;: catalogue des artistes et des albums, accès aux playlists, actualités.</p>
            </x-reference>
            <x-reference title="F.ABM">
                <a href="https://www.fabm-menuiseries.fr/" target="_blank" title="F.ABM" class="btn btn-white w-full">
                    <img src="{{ asset('img/references/fabm.png') }}" width="138" height="30" alt="F.ABM logo"
                        title="F.ABM logo" loading="lazy" class="mx-auto max-h-16 w-auto" />
                </a>
                <p class="mt-3 text-sm">Refonte du site&nbsp;: fort positionnement local et mise en avant de l’expertise métier.</p>
            </x-reference>
            <x-reference title="Asphodèle Créations">
                <a href="https://www.asphodele-creations.fr/" target="_blank" title="Asphodèle Créations" class="btn btn-secondary w-full">
                    <img src="{{ asset('img/references/asphodele-creations.svg') }}" width="138" height="30"
                        alt="Asphodèle Créations logo" title="Asphodèle Créations" loading="lazy"
                        class="mx-auto max-h-16 w-auto" />
                </a>
                <p class="mt-3 text-sm">Présence en ligne&nbsp;: savoir-faire, produits et actualités. Voir le <a href="{{ route('article', ['categorySlug' => 'webflow', 'slug' => 'asphodele-creation-webflow']) }}" class="underline">retour d’expérience</a>.</p>
            </x-reference>
            <x-reference title="Le Petit Paumé">
                <a href="https://www.petitpaume.com/" target="_blank" title="Le Petit Paumé" class="btn btn-white w-full">
                    <img src="{{ asset('img/references/le-petit-paume.webp') }}" width="138" height="30"
                        alt="Le petit paumé logo" title="Le Petit Paumé" loading="lazy" class="mx-auto max-h-16 w-auto" />
                </a>
            </x-reference>
        </div>
    </div>
</section>
