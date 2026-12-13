<div class="hidden lg:block">
    <ul
        class="flex flex-col justify-around items-center mt-24 text-lg text-center md:mt-0 h-2/3 md:flex-row md:space-x-4 lg:space-x-4 md:text-sm md:font-medium md:text-left">
        <li>
            <a href="{{ route('home') }}#presentation"
                title="Présentation"
                class="btn btn-white btn-xs">
                À propos
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#competences"
                title="Mes competences"
                class="btn btn-white btn-xs">
                Compétences
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('laravel') }}" title="Développeur Laravel à Bordeaux"
                class="btn btn-white btn-xs"
                @if(request()->routeIs('laravel')) aria-current="page" @endif>
                Application Laravel
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('ecommerce') }}" title="E-commerce"
                class="btn btn-white btn-xs"
                @if(request()->routeIs('ecommerce')) aria-current="page" @endif>
                E-commerce
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('webflow') }}" title="CMS"
                class="btn btn-white btn-xs"
                @if(request()->routeIs('webflow')) aria-current="page" @endif>
                CMS
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('rgpdMask') }}" title="RGPD Mask : masquage des données personnelles pour l’IA"
                class="btn btn-white btn-xs"
                @if(request()->routeIs('rgpdMask')) aria-current="page" @endif>
                RGPD Mask
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('articles') }}" title="Actualités"
                class="btn btn-white btn-xs"
                @if(request()->routeIs('articles')) aria-current="page" @endif>
                Blog
            </a>
        </li>
        <li>
            <x-button.primary href="{{ route('home') }}#contact" :small="true" title="Me Contacter">
                J'ai un projet
            </x-button.primary>
        </li>
    </ul>
</div>
