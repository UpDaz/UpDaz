<section id="accompagnement" class="pt-24 -mt-24">
    <div class="container flex flex-col gap-8 mx-auto md:gap-16">
        <h2 class="text-3xl md:text-center sm:text-4xl">Mon accompagnement,<br />pour votre <span class="text-yellow">site e-commerce</span></h2>
        <p class="md:text-center">Un seul interlocuteur, du premier échange à la maintenance de votre boutique.<br />Chez UpDaz, je vous aide à&nbsp;:</p>
        <div class="grid grid-cols-1 gap-4 md:gap-x-8 md:gap-y-16 md:grid-cols-2">
            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.view-search')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Cadrer votre catalogue, vos tarifs et vos règles de vente</h3>
                </x-slot:title>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.pencil')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Concevoir un tunnel de commande qui convertit le visiteur en client</h3>
                </x-slot:title>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.hand-tag')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Installer le paiement et les modes de livraison adaptés</h3>
                </x-slot:title>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.database')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Connecter votre logistique, vos transporteurs et votre emailing</h3>
                </x-slot:title>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.view-dot-com')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Optimiser le référencement pour Google et les moteurs IA</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Fiches produits structurées (prix, disponibilité) que Google, ChatGPT ou Perplexity savent lire" />
                    <x-skills.item text="Flux produits automatique pour Google Merchant Center" />
                    <x-skills.item text="Mode IA de Google : protéger le trafic e-commerce" href="{{ route('article', ['categorySlug' => 'intelligence-artificielle', 'slug' => 'mode-ia-google-trafic-ecommerce']) }}" />
                </div>
            </x-skills.box>

            <x-skills.box>
                <x-slot:icon>
                    @include('elements.icon.calendar')
                </x-slot:icon>
                <x-slot:title>
                    <h3>Mettre en ligne, maintenir et faire évoluer votre boutique</h3>
                </x-slot:title>
                <div class="-mb-1 flex flex-col items-start space-y-2.5 text-left">
                    <x-skills.item text="Chaque évolution passe une revue assistée par l’IA, puis une relecture et des tests humains" />
                </div>
            </x-skills.box>
        </div>
    </div>
</section>
