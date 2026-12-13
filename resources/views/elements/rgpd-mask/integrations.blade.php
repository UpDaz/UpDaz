<section id="integrations" class="-mt-24 pt-24">
    <div class="container mx-auto flex flex-col gap-8 md:gap-16">
        <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-8">
            <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                @include('elements.icon.programming')
            </div>
            <h2>Un module à remplacer, c’est tout</h2>
        </div>
        <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
            <div class="flex flex-col gap-4">
                <h3 class="text-yellow text-lg">Fournisseurs d’IA</h3>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-2">
                    <x-skills.item text="OpenAI" icon="openai" />
                    <x-skills.item text="Anthropic" icon="anthropic" />
                    <x-skills.item text="Mistral" icon="mistral" />
                    <x-skills.item text="Gemini" icon="gemini" />
                    <x-skills.item text="DeepSeek" icon="deepseek" />
                    <x-skills.item text="Groq" icon="groq" />
                </div>
                <p>+ 10 autres fournisseurs compatibles</p>
            </div>
            <div class="flex flex-col gap-4">
                <h3 class="text-yellow text-lg">Outils d’automatisation</h3>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-2">
                    <x-skills.item text="Make" icon="make" />
                    <x-skills.item text="n8n" icon="n8n" />
                    <div class="flex h-6 items-center">
                        @include('elements.icon.brands.zapier', ['class' => 'h-5 w-auto'])
                        <span class="sr-only">Zapier</span>
                    </div>
                    <x-skills.item text="Airtable" icon="airtable" />
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <h3 class="text-yellow text-lg">Développeurs</h3>
                <x-skills.item text="Changez l’URL de base de votre client d’API" />
                <x-skills.item text="Ajoutez l’en-tête X-RGPD-Key" />
                <x-skills.item text="Gardez votre code et vos SDK habituels" />
            </div>

        </div>
        <p class="mx-auto max-w-3xl text-center">
            Dans Make, n8n, Zapier ou Airtable, vous remplacez le module IA de votre scénario par celui de RGPD
            Mask. Le reste du scénario ne change pas.
            <br />
        </p>
        <div class="flex justify-center">
            <a href="https://www.rgpd-mask.fr/integrations" target="_blank" class="btn btn-primary">Découvrir comment installer RGPD Mask</a>
        </div>
    </div>
</section>
