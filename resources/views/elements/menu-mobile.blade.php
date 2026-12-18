<div class="lg:hidden" @keydown.escape.window="openMobileMenu && closeMobileMenu()">
    <button x-ref="mobileMenuOpenButton" @click.prevent="toggleMobileMenu()" aria-label="Ouvrir le menu" type="button" class="-m-2.5 inline-flex items-center p-2.5 text-sm text-white" aria-controls="mobile-menu" :aria-expanded="openMobileMenu.toString()">
        <span class="btn btn-secondary btn-xs *:w-full">
            @include('elements.icon.plus')
        </span>
    </button>
    <div x-bind:class="openMobileMenu ? 'translate-x-0! opacity-100!' : ''" class="ease-out-expo bg-linear-to-br from-blue to-blue-dark fixed left-0 top-0 z-50 h-dvh w-screen translate-x-full overflow-y-scroll overscroll-contain transition-transform duration-300 motion-reduce:translate-x-0 motion-reduce:opacity-0 motion-reduce:transition-opacity motion-reduce:duration-200 lg:bg-none" id="mobile-menu" @keydown.tab="trapMobileMenuFocus($event)" :inert="!openMobileMenu" role="dialog" aria-modal="true" aria-label="Menu">
        <div class="relative flex flex-col gap-8 pb-8">
            <div class="border-gray container mx-auto py-4">
                <div class="flex flex-wrap items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center" title="UpDaz">
                        <img src="{{ asset('img/logo.svg') }}" class="h-8 w-auto" width="100" height="32" alt="UpDaz Logo" title="UpDaz" />
                    </a>
                    <button x-ref="mobileMenuCloseButton" @click.prevent="closeMobileMenu()" type="button" aria-label="Fermer le menu" class="-m-2.5 p-2.5 text-sm text-white" aria-controls="mobile-menu">
                        <span class="btn btn-secondary btn-xs *:w-full">
                            @include('elements.icon.close')
                        </span>
                    </button>
                </div>
            </div>
            <ul class="flex flex-wrap items-stretch justify-stretch px-7 gap-4 md:gap-8 md:px-16 text-center text-lg">
                <li>
                    <x-button.secondary href="{{ route('home') }}#presentation" @click.prevent="scrollToTarget('#presentation')" title="Présentation">
                        À propos
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('home') }}#competences" @click.prevent="scrollToTarget('#competences')" title="Mes compétences">
                        Compétences
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('home') }}#references" @click.prevent="scrollToTarget('#references')" title="Mes Références">
                        Références
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('laravel') }}" title="Applications métier sur mesure avec Laravel">
                        Applications métier
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('ecommerce') }}" title="E-commerce">
                        E-commerce
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('webflow') }}" title="Sites vitrines Webflow">
                        Sites Webflow
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('rgpdMask') }}" title="RGPD Mask : masquage des données personnelles pour l’IA">
                        RGPD Mask
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.secondary href="{{ route('articles') }}" title="Blog">
                        Blog
                    </x-button.secondary>
                </li>
                <li>
                    <x-button.primary href="{{ route('home') }}#contact" @click.prevent="scrollToTarget('#contact')" title="Me contacter">
                        J'ai un projet
                    </x-button.primary>
                </li>
            </ul>
            <div class="background absolute left-0 top-0 h-full w-2 md:w-4"></div>
            <div class="background absolute right-0 top-0 h-full w-2 md:w-4"></div>
        </div>
    </div>
</div>
