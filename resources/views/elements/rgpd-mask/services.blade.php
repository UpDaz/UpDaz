<section id="aller-plus-loin" class="-mt-24 pt-24">
    <div class="container mx-auto">
        <div class="flex flex-col items-center gap-8 md:flex-row md:items-start md:gap-16">
            <div class="relative shrink-0 overflow-hidden rounded-md border-2 border-dark">
                @include('elements.html.webp-image', [
                    'source' => asset('img/profile.jpg'),
                    'alt' => 'Photo de profil de Matthieu DAZORD, créateur de RGPD Mask',
                    'width' => '180',
                    'height' => '180',
                    'class' => 'object-cover object-center',
                    'title' => 'Matthieu DAZORD',
                ])
            </div>
            <div class="flex flex-col gap-8">
                <h2>Besoin d’aller plus loin qu’un module&nbsp;?</h2>
                <p class="text-md leading-relaxed">
                    Je suis <b class="text-yellow">Matthieu</b>, développeur d’applications métier à Bordeaux et créateur de RGPD Mask.
                    J’intègre RGPD Mask dans vos automatisations ou directement dans votre application Laravel, et je
                    construis les agents IA qui l’utilisent.
                </p>
                <div class="flex flex-wrap items-center gap-4">
                    <x-button.primary href="{{ route('home') }}#contact" title="UpDaz : formulaire de contact">
                        Parlons de votre projet
                    </x-button.primary>
                    <x-button.secondary href="{{ route('laravel') }}" title="Applications métier sur mesure avec Laravel">
                        Applications Laravel
                    </x-button.secondary>
                    <a href="https://fr.linkedin.com/in/matthieu-dazord" target="_blank" rel="me noopener" class="btn btn-secondary btn-sm" title="Profil LinkedIn de Matthieu DAZORD">
                        <img src="{{ asset('img/logos/white/linkedin.svg') }}" width="24" height="24" alt="LinkedIn" loading="lazy">
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
