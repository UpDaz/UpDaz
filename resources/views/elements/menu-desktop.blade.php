<div class="hidden lg:block">
    <ul
        class="flex flex-col justify-around items-center mt-24 text-lg text-center md:mt-0 h-2/3 md:flex-row md:space-x-4 lg:space-x-8 md:text-sm md:font-medium md:text-left">
        <li>
            <a href="{{ route('home') }}#presentation"
                title="Présentation"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline">
                À propos
            </a>
        </li>
        <li>
            <a href="{{ route('home') }}#competences"
                title="Mes competences"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline">
                Compétences
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('laravel') }}" title="Développeur Laravel à Bordeaux"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline"
                @if(request()->routeIs('laravel')) aria-current="page" @endif>
                Application Laravel
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('ecommerce') }}" title="E-commerce"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline"
                @if(request()->routeIs('ecommerce')) aria-current="page" @endif>
                E-commerce
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('webflow') }}" title="CMS"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline"
                @if(request()->routeIs('webflow')) aria-current="page" @endif>
                CMS
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('rgpdMask') }}" title="RGPD Mask : masquage des données personnelles pour l’IA"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline"
                @if(request()->routeIs('rgpdMask')) aria-current="page" @endif>
                RGPD Mask
            </a>
        </li>
        <li class="relative">
            <a href="{{ route('articles') }}" title="Actualités"
                class="block py-4 pl-3 pr-4 text-white md:py-2 md:bg-transparent md:p-0 hover:underline"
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
