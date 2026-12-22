<section id="responsabilite" class="pt-24 -mt-24">
    <div class="container mx-auto mb-8 md:mb-16">
        <div class="flex flex-col items-center gap-8 md:flex-row md:items-start md:gap-16">
            <div class="relative overflow-hidden border-2 rounded-md shrink-0 border-dark">
                @include('elements.html.webp-image', [
                    'source' => asset('img/profile.jpg'),
                    'alt' => 'Photo de profil de Matthieu DAZORD, développeur à Bordeaux',
                    'width' => '180',
                    'height' => '180',
                    'class' => 'object-cover object-center',
                    'title' => 'Matthieu DAZORD',
                ])
            </div>
            <div class="flex flex-col gap-8">
                <h2>Votre projet, <span class="text-yellow">ma responsabilité</span></h2>
                <p class="max-w-3xl leading-relaxed text-md">
                    Je suis <b class="text-yellow">Matthieu</b>, développeur d’applications métier à Bordeaux. L’IA produit
                    une partie du code, mais c’est moi qui le relis, le valide et <b>m’en porte garant</b>.
                    <br /><br />
                    Du premier échange à la maintenance, vous avez le même interlocuteur. Une question, une évolution ou un
                    incident&nbsp;? Vous m’appelez, et je vous réponds.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <x-button.primary href="{{ route('home') }}#contact" title="UpDaz : formulaire de contact">
                        Parler de votre projet
                    </x-button.primary>
                    <x-button.secondary href="{{ route('laravel') }}" title="Applications métier sur mesure avec Laravel">
                        Applications métier
                    </x-button.secondary>
                    <x-button.secondary href="{{ route('rgpdMask') }}" title="RGPD Mask : masquage des données personnelles pour l’IA">
                        RGPD Mask
                    </x-button.secondary>
                </div>
                <p class="text-sm">Charte mise à jour en décembre 2026.</p>
            </div>
        </div>
    </div>
</section>
