<section id="accompagnement" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="text-3xl md:text-center sm:text-4xl">Mon accompagnement,<br/>pour votre <span class="text-yellow">application Laravel</span></h2>
        <p class="md:text-center">Laravel est un outil puissant mais obtenir un résultat professionnel demande méthode et expertise.<br/>En tant que développeur Laravel à Bordeaux, <span class="text-nowrap">je vous aide à&nbsp;:</span></p>
        <div class="grid grid-cols-1 gap-4 md:gap-x-8 md:gap-y-16 md:grid-cols-3">

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.view-search')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Comprendre votre métier</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Échanges sur vos processus réels avant toute ligne de code" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.calendar')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Piloter le projet</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Points d’avancement réguliers" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.hand-tag')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Modéliser vos processus</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Transformer tableurs et échanges de mails en écrans et règles métier" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.view-dot-com')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Structurer vos données</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Un modèle de données challengé avant d’être figé" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.database')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Connecter vos outils</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="API, ERP, CRM, paiement, fournisseurs d’IA" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.view-search')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Performance et SEO</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Pages publiques optimisées pour la vitesse" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.hand-tag')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Convertir vos visiteurs</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Formulaires et parcours mesurés" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.pencil')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Des écrans pensés pour vos équipes</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Écrans validés avec vos équipes avant la mise en ligne" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.database')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Livrer et maintenir</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Revue IA et humaine, tests, mises à jour de sécurité" />
                </div>
            </x-skills.box>
        </div>
    </div>
</section>
