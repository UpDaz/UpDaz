<footer class="py-8 border-t border-gray">
    <div class="container flex flex-col items-center gap-4 mx-auto sm:flex-row">
        <a href="{{ route('home') }}" class="w-32 shrink-0">
            <img src="{{ asset('img/logo.svg') }}" class="w-auto h-auto" width="225" height="72" alt="UpDaz Logo"
                title="UpDaz" loading="lazy">
        </a>
        <div class="hidden w-0.5 self-stretch rounded-full bg-gray sm:block"></div>
        <p class="text-sm text-white">
            © {{ date('Y') }} UpDaz -
            <a href="{{ route('legal-notices') }}" title="Mentions légales UpDaz" class="-my-3 inline-block py-3">
                Mentions légales
            </a>
            -
            <a href="{{ route('rgpdMask') }}" title="RGPD Mask : masquage des données personnelles pour l’IA" class="-my-3 inline-block py-3">
                RGPD Mask, masquage des données personnelles pour l’IA
            </a>
        </p>
        <span class="inline-flex justify-center mt-4 sm:ml-auto sm:mt-0 sm:justify-start gap-4">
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
