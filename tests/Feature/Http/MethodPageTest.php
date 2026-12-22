<?php

namespace Tests\Feature\Http;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MethodPageTest extends TestCase
{
    use RefreshDatabase;

    public function testMethodPagePresentsTheProcessAndItsLimits(): void
    {
        $this->assertSame(url('/methode'), route('method'));

        $response = $this->get(route('method'));

        $response->assertOk();
        $response->assertSeeInOrder(['id="outils"', 'href="https://www.rgpd-mask.fr/"', 'id="responsabilite"'], false);
        $response->assertSeeInOrder(['1. Cadrer', '6. Valider', '8. Déployer et surveiller']);
        $response->assertSeeInOrder(['id="limites"', 'id="protection-donnees"', 'id="outils"', 'id="responsabilite"'], false);
    }

    public function testMethodPageIsLinkedFromTheFooterAndTheAiAnswers(): void
    {
        $methodLink = 'href="' . route('method') . '"';

        $this->get(route('webflow'))->assertSee($methodLink, false);
        $this->get(route('home'))->assertSeeInOrder(['la responsabilité restent les miennes', $methodLink, 'id="faq"'], false);
        $this->get(route('home'))->assertSeeInOrder(['id="faq"', $methodLink, '<footer'], false);
        $this->get(route('laravel'))->assertSeeInOrder(['id="integration-ia"', $methodLink, 'id="faq"'], false);
    }

    public function testAiAnswersMatchTheMethodPage(): void
    {
        foreach (['home', 'laravel'] as $routeName) {
            $this->get(route($routeName))
                ->assertSee('Des agents IA produisent une partie du code')
                ->assertDontSee('sous contrat excluant')
                ->assertDontSee('Je reste l’auteur');
        }
    }
}
