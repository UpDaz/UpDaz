<?php

namespace Tests\Feature\Http;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RgpdMaskPageTest extends TestCase
{
    use RefreshDatabase;

    public function testRgpdMaskPageIsServedAtTheMaskingUrl(): void
    {
        $this->assertSame(url('/masquage-donnees-personnelles-ia'), route('rgpdMask'));

        $response = $this->get(route('rgpdMask'));

        $response->assertOk();
        $response->assertSee('Masquer les données personnelles avant de les envoyer à l’IA');
        $response->assertSee('https://www.rgpd-mask.fr/?utm_source=updaz&utm_medium=page&utm_campaign=rgpd-mask', false);
    }

    public function testRgpdMaskPageDeclaresASoftwareApplicationPublishedByUpdaz(): void
    {
        $response = $this->get(route('rgpdMask'));

        $response->assertSeeInOrder([
            '"@type": "SoftwareApplication"',
            '"name": "RGPD Mask"',
            '"publisher": {',
            '"@id": "' . route('home') . '#organization"',
        ], false);
        $response->assertDontSee('aggregateRating', false);
    }

    public function testRgpdMaskPageSharesItsOwnOpenGraphImage(): void
    {
        $response = $this->get(route('rgpdMask'));

        $response->assertSee('<meta property="og:image" content="' . asset('img/og/rgpd-mask.png') . '" />', false);
    }

    public function testOtherPagesShareTheDefaultOpenGraphTags(): void
    {
        $response = $this->get(route('webflow'));

        $response->assertSee('<meta property="og:title" content="Création de site Webflow à Bordeaux – UpDaz" />', false);
        $response->assertSee('<meta property="og:image" content="' . asset('img/og/updaz.png') . '" />', false);
        $response->assertSee('<meta property="og:type" content="website" />', false);
        $response->assertSee('<meta name="twitter:card" content="summary_large_image" />', false);
    }

    public function testRgpdMaskPageIsLinkedFromTheMenuFooterHomeAndLaravelPages(): void
    {
        $rgpdMaskLink = 'href="' . route('rgpdMask') . '"';

        $this->get(route('webflow'))->assertSee($rgpdMaskLink, false);
        $this->get(route('home'))->assertSee('id="rgpd-mask"', false);
        $this->get(route('laravel'))->assertSeeInOrder(['id="integration-ia"', $rgpdMaskLink], false);
    }
}
