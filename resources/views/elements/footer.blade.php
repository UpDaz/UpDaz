<footer class="py-8 border-t border-gray">
    <div class="container flex flex-col gap-4 mx-auto sm:items-center sm:flex-row">
        <a href="{{ route('home') }}" class="w-32 shrink-0">
            <img src="{{ asset('img/logo.svg') }}" class="w-auto h-auto" width="225" height="72" alt="UpDaz Logo"
                title="UpDaz" loading="lazy">
        </a>
        <div class="hidden w-0.5 self-stretch rounded-full bg-gray sm:block"></div>
        <div class="flex flex-col gap-2 text-sm text-white">
            <p>UpDaz, développeur d’applications métier sur mesure à Bordeaux</p>
            <ul class="flex flex-wrap gap-x-4" aria-label="Offres UpDaz">
                <li><a href="{{ route('laravel') }}" title="Applications métier sur mesure avec Laravel" class="inline-block py-3 -my-3">Applications métier</a></li>
                <li><a href="{{ route('ecommerce') }}" title="Création de site e-commerce sur mesure" class="inline-block py-3 -my-3">E-commerce</a></li>
                <li><a href="{{ route('webflow') }}" title="Sites vitrines Webflow" class="inline-block py-3 -my-3">Sites Webflow</a></li>
                <li><a href="{{ route('rgpdMask') }}" title="RGPD Mask&nbsp;: masquage des données personnelles pour l’IA" class="inline-block py-3 -my-3">RGPD Mask</a></li>
                <li><a href="{{ route('method') }}" title="Méthode et charte d’usage de l’IA" class="inline-block py-3 -my-3">Méthode et IA</a></li>
            </ul>
            <p>
                © {{ date('Y') }} UpDaz -
                <a href="{{ route('legal-notices') }}" title="Mentions légales UpDaz" class="inline-block py-3 -my-3">
                    Mentions légales
                </a>
            </p>
        </div>
        <span class="inline-flex justify-center gap-4 mt-4 sm:ml-auto sm:mt-0 sm:justify-start">
            <a href="https://fr.linkedin.com/in/matthieu-dazord" target="_blank" title="Linkedin"
                class="btn btn-secondary btn-sm px-2!">
                <img src="{{ asset('img/logos/white/linkedin.svg') }}" width="20" height="20" alt="Logo Linkedin"
                    title="Linkedin" class="mx-auto" loading="lazy">
            </a>
            <a href="https://github.com/UpDaz" target="_blank" title="Github" class="btn btn-secondary btn-sm px-2!">
                <img src="{{ asset('img/logos/white/github.svg') }}" width="20" height="20" alt="Logo Github"
                    title="Github" class="mx-auto">
            </a>
        </span>
    </div>
</footer>
