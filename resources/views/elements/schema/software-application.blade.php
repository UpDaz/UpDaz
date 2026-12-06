@php
    $result = json_encode(
        [
            '@context' => 'https://schema.org/',
            '@type' => 'SoftwareApplication',
            'name' => 'RGPD Mask',
            'description' => 'Service qui masque les données personnelles des prompts avant leur envoi à un fournisseur d’IA, puis les restaure dans la réponse. Modules Make, n8n, Zapier, Airtable et API.',
            'url' => 'https://www.rgpd-mask.fr/',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'inLanguage' => 'fr-FR',
            'offers' => [
                '@type' => 'AggregateOffer',
                'lowPrice' => 0,
                'highPrice' => 99,
                'priceCurrency' => 'EUR',
            ],
            'publisher' => ['@id' => route('home') . '#organization'],
            'mainEntityOfPage' => route('rgpdMask'),
        ],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT,
    );
@endphp
<script type="application/ld+json">
{!! $result !!}
</script>
