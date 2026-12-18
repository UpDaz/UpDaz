<section id="etude-de-cas" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <div class="flex flex-col gap-4 md:text-center">
            <h2>Étude de cas&nbsp;:<br />maison de ventes aux enchères <span class="text-yellow">Solart</span></h2>
            <p>
                Une maison de ventes aux enchères bordelaise, dirigée par David, commissaire-priseur, nécessitait un site et une présence en ligne pour organiser ses ventes aux enchères. Deux ventes se sont tenues depuis la mise en ligne.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-8 text-center sm:grid-cols-3 lg:grid-cols-5">
            <x-reference style="flex items-center">
                <dl class="box box-secondary w-full flex-col gap-2 self-stretch font-text">
                    <dt class="order-2">de la première réunion à la mise en ligne</dt>
                    <dd class="font-title text-yellow order-1 text-3xl font-bold">2 mois</dd>
                </dl>
            </x-reference>
            <x-reference style="flex items-center">
                <dl class="box box-secondary w-full flex-col gap-2 self-stretch font-text">
                    <dt class="order-2">des lots vendus lors de la dernière vente</dt>
                    <dd class="font-title text-yellow order-1 text-3xl font-bold">87&nbsp;%</dd>
                </dl>
            </x-reference>
            <x-reference style="flex items-center">
                <dl class="box box-secondary w-full flex-col gap-2 self-stretch font-text">
                    <dt class="order-2">visiteurs uniques en ligne pour la dernière vente, dont 40&nbsp;% depuis l’étranger</dt>
                    <dd class="font-title text-yellow order-1 text-3xl font-bold">+ de 4&nbsp;000</dd>
                </dl>
            </x-reference>
            @if($caseStudyReview)
                <div class="sm:col-span-3 lg:col-span-2">
                    <x-review :name="$caseStudyReview->name" :source="$caseStudyReview->platform->value" :date="$caseStudyReview->formattedDate()" :rating="$caseStudyReview->rating">
                        {!! nl2br(e($caseStudyReview->content)) !!}
                    </x-review>
                </div>
            @endif
        </div>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="flex flex-col gap-4">
                <h3 class="text-lg text-yellow">Le besoin</h3>
                <ul class="flex list-disc flex-col gap-2 pl-5">
                    <li>Être visible sur internet pour préparer la vente aux enchères</li>
                    <li>Un site capable d'évoluer avec l'activité</li>
                    <li>Une interface moderne et épurée, à l'image des biens proposés</li>
                    <li>Une administration simple, utilisable sans être développeur</li>
                </ul>
            </div>
            <div class="flex flex-col gap-4">
                <h3 class="text-lg text-yellow">La solution</h3>
                <ul class="flex list-disc flex-col gap-2 pl-5">
                    <li>Un site sur mesure en stack TALL&nbsp;: Tailwind CSS, Alpine.js, Laravel et Livewire</li>
                    <li>La gestion des ventes aux enchères (lieu, horaires, informations pratiques) et des lots présentés</li>
                    <li>L'inscription en ligne des enchérisseurs et des acheteurs</li>
                    <li>Un back-office Filament limité à l'essentiel&nbsp;: pas d'usine à gaz, une prise en main immédiate</li>
                    <li>L’IA m’a accompagné tout au long du projet&nbsp;: pour challenger le besoin, développer, écrire les tests et optimiser le référencement pour Google et les moteurs IA. Chaque étape a été relue et validée par moi.</li>
                </ul>
            </div>
            <div class="flex flex-col gap-4">
                <h3 class="text-lg text-yellow">Le suivi</h3>
                <ul class="flex list-disc flex-col gap-2 pl-5">
                    <li>Maintenance et hébergement assurés depuis la mise en ligne</li>
                    <li>Ajout du suivi interne des lots réellement vendus</li>
                    <li>Ajout de la vidéo de présentation de la vente aux enchères</li>
                    <li>Plus de 100 personnes en salle lors de la dernière vente, en plus du public en ligne</li>
                </ul>
            </div>
        </div>

        <div class="mx-auto flex w-full justify-center gap-8">

            <div class="flex justify-center">
                <x-button.primary href="#contact" title="Discuter de votre projet d'application Laravel">
                    Un projet similaire&nbsp;?<br />Parlons-en
                </x-button.primary>
            </div>
        </div>
    </div>
</section>
