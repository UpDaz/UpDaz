<section class="-mb-18">
    <div class="relative flex items-center justify-center py-16 pb-8 lg:pt-8">
        <div class="container mx-auto flex flex-col items-center gap-16 lg:flex-row">
            <div class="flex flex-col gap-8 md:items-start md:text-left lg:grow xl:w-1/2">
                <h1 class="font-title text-4xl font-bold text-white">
                    Développeur Laravel et Webflow à Bordeaux
                </h1>
                <p class="font-text text-lg font-light"><b>UpDaz</b> développe et maintient votre <b>application
                        web métier</b>, votre <b>site e-commerce</b> et votre <b>site web CMS</b> à Bordeaux depuis plus de 10 ans.
                </p>
                <div class="flex flex-col items-start gap-2">
                    <x-skills.item text="Développement d'applications web avec Laravel" href="{{ route('laravel') }}"/>
                    <x-skills.item text="Création de sites web avec Webflow" href="{{ route('webflow') }}"/>
                    <x-skills.item text="Conseils, gestion de projet, développement web" href="#competences"/>
                </div>
                <div class="grid items-start gap-4">
                    <x-button.primary href="#contact" title="UpDaz : formulaire de contact" @click.prevent="scrollToTarget('#contact')" classes="xl:col-span-2">
                        Je souhaite créer une application web
                        </x-button-primary>
                </div>
            </div>
            <div class="hidden w-full justify-center *:h-auto *:w-full md:w-1/2 lg:flex *:lg:h-[65vh] *:lg:w-auto">
                <img src="{{ asset('img/illustrations/home.svg') }}" alt="" width="263" height="213" fetchpriority="high" />
            </div>
        </div>
    </div>
    @include('elements.reassurance')
</section>
