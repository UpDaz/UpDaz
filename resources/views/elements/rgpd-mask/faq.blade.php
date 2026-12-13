@php
    $questions = [
        'Est-ce que RGPD Mask anonymise les données ?' =>
            'Non, et la nuance compte. Au sens du RGPD, l’anonymisation est irréversible. RGPD Mask fait de la pseudonymisation : les données sont remplacées par des balises puis restaurées dans la réponse. Le fournisseur d’IA ne reçoit que la version masquée, mais le traitement reste un traitement de données personnelles, à documenter comme tel.',
        'Est-ce que RGPD Mask rend mes automatisations conformes au RGPD ?' =>
            'RGPD Mask est conçu pour vous aider à respecter le principe de minimisation, en limitant les données personnelles envoyées aux fournisseurs d’IA. La conformité dépend aussi de vos autres obligations (information des personnes, registre des traitements, contrats avec vos prestataires). Aucun outil ne peut la garantir seul.',
        'Quels outils et fournisseurs d’IA sont compatibles ?' =>
            'Des modules sont disponibles pour Make, n8n, Zapier et Airtable. Côté code, il suffit de changer l’URL de base de votre client d’API et d’ajouter un en-tête. RGPD Mask prend en charge 16 fournisseurs, dont OpenAI, Anthropic, Mistral, Gemini, DeepSeek et Groq.',
        'Mes données sont-elles conservées ?' =>
            'La table de correspondance entre balises et données n’existe que le temps de la requête et n’est jamais conservée, pas plus que votre clé d’API du fournisseur d’IA. Sur les offres payantes, un historique des prompts déjà masqués peut être activé, chiffré.',
        'Toutes les données personnelles sont-elles détectées ?' =>
            'La détection couvre les types courants (noms, e-mails, téléphones, adresses, IBAN, cartes…) et des types personnalisés que vous définissez. Aucune détection automatique n’est infaillible : le banc d’essai vous permet de vérifier le résultat sur vos textes, et les exceptions de l’ajuster.',
        'Puis-je envoyer des images ou des documents ?' =>
            'Par défaut, les images, documents et fichiers audio sont refusés, car leur contenu ne peut pas être masqué comme du texte. Les réponses ne sont pas renvoyées en streaming.',
        'Où est hébergé RGPD Mask et qui l’édite ?' =>
            'Le service est hébergé à Bordeaux, sur des serveurs situés dans un datacenter à Pessac. Il est édité par UpDaz.',
    ];
@endphp

<section id="faq" class="-mt-24 pt-24">
    <div class="container mx-auto">
        <div class="mx-auto mb-8 flex w-full max-w-4xl flex-col gap-8 md:mb-16 md:gap-16">
            <div class="flex flex-col items-start md:flex-row md:items-center justify-center gap-8">
                <div class="box box-secondary box-sm shrink-0 *:h-auto *:w-12">
                    @include('elements.icon.question-mark')
                </div>
                <h2>Questions fréquentes sur RGPD Mask</h2>
            </div>
            <div>
                @foreach ($questions as $question => $answer)
                    <x-accordion.item :title="$question">
                        {{ $answer }}
                    </x-accordion.item>
                @endforeach
            </div>
        </div>
    </div>
</section>

@push('structured-data')
    @include('elements.schema.faq', ['questions' => $questions])
@endpush
