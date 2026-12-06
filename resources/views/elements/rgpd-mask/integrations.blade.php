<section id="integrations" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <div class="flex items-center justify-center gap-8">
            <div class="*:h-auto *:w-12">
                @include('elements.icon.programming')
            </div>
            <h2>Un module à remplacer, c’est tout</h2>
        </div>
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="flex flex-col gap-2">
                <h3 class="text-lg text-yellow">Outils d’automatisation</h3>
                <div data-element="line-horizontal" class="-translate-x-1/12 bg-linear-to-r via-gray h-px w-[75%] from-transparent to-transparent"></div>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 sm:grid-cols-3 md:grid-cols-1 md:gap-y-2">
                    <x-skills.item text="Make" icon="make" />
                    <x-skills.item text="n8n" icon="n8n" />
                    <div class="flex h-6 items-center">
                        @include('elements.icon.brands.zapier', ['class' => 'h-5 w-auto'])
                        <span class="sr-only">Zapier</span>
                    </div>
                    <x-skills.item text="Airtable" icon="airtable" />
                </div>
            </div>
            <div class="flex flex-col gap-2">
                <h3 class="text-lg text-yellow">Développeurs</h3>
                <div data-element="line-horizontal" class="-translate-x-1/12 bg-linear-to-r via-gray h-px w-[75%] from-transparent to-transparent"></div>
                <x-skills.item text="Changez l’URL de base de votre client d’API" />
                <x-skills.item text="Ajoutez l’en-tête X-RGPD-Key" />
                <x-skills.item text="Gardez votre code et vos SDK habituels" />
            </div>
            <div class="flex flex-col gap-2">
                <h3 class="text-lg text-yellow">Fournisseurs d’IA</h3>
                <div data-element="line-horizontal" class="-translate-x-1/12 bg-linear-to-r via-gray h-px w-[75%] from-transparent to-transparent"></div>
                <div class="grid grid-cols-2 gap-x-4 gap-y-3 sm:grid-cols-3 md:grid-cols-1 md:gap-y-2">
                    <x-skills.item text="OpenAI" icon="openai" />
                    <x-skills.item text="Anthropic" icon="anthropic" />
                    <x-skills.item text="Mistral" icon="mistral" />
                    <x-skills.item text="Gemini" icon="gemini" />
                    <x-skills.item text="DeepSeek" icon="deepseek" />
                    <x-skills.item text="Groq" icon="groq" />
                </div>
                <x-skills.item text="Et 10 autres, 16 fournisseurs en tout" />
            </div>
        </div>
        <p class="mx-auto max-w-3xl text-center">
            Dans Make, n8n, Zapier ou Airtable, vous remplacez le module IA de votre scénario par celui de RGPD
            Mask. Le reste du scénario ne change pas.
        </p>
    </div>
</section>
