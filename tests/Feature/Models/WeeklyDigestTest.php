<?php

namespace Tests\Feature\Models;

use App\Models\Article;
use App\Models\Category;
use App\Models\RawArticle;
use App\Models\Source;
use App\Models\WeeklyDigest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeeklyDigestTest extends TestCase
{
    use RefreshDatabase;

    public function testWriterBriefContainsTheSynthesisAndEverySourceWithItsSummaryAndText(): void
    {
        $source = Source::factory()->create(['name' => 'Laravel News']);

        $rawArticle = RawArticle::factory()->analyzed()->create([
            'source_id' => $source->id,
            'title' => 'Laravel 13 est disponible',
            'url' => 'https://example.com/laravel-13',
            'summary' => 'Laravel 13 introduit un nouveau système de queues.',
            'content' => '  Laravel 13 ships with a new queue system. ' . str_repeat('Detail. ', 1000),
        ]);

        $digest = WeeklyDigest::factory()->create([
            'summary' => 'Synthèse de la semaine sur Laravel.',
            'raw_article_ids' => [$rawArticle->id],
        ]);

        $brief = $digest->writerBrief();

        $this->assertStringContainsString("<recapitulatif>\nSynthèse de la semaine sur Laravel.\n</recapitulatif>", $brief);
        $this->assertStringContainsString('Titre : Laravel 13 est disponible', $brief);
        $this->assertStringContainsString('Média : Laravel News', $brief);
        $this->assertStringContainsString('URL : https://example.com/laravel-13', $brief);
        $this->assertStringContainsString("Résumé : Laravel 13 introduit un nouveau système de queues.\nTexte : Laravel 13 ships with a new queue system.", $brief);
        $this->assertStringNotContainsString(str_repeat('Detail. ', 1000), $brief);
    }

    public function testWriterBriefListsOtherOnlineArticlesToLinkTo(): void
    {
        $category = Category::factory()->create(['slug' => 'laravel']);
        $online = Article::factory()->create([
            'slug' => 'reprise-laravel',
            'title' => 'Reprendre une application Laravel',
            'catch_phrase' => 'Les étapes clés.',
            'category_id' => $category->id,
            'is_published' => true,
            'published_at' => now()->subWeek(),
        ]);
        $draft = Article::factory()->create(['slug' => 'brouillon', 'category_id' => $category->id, 'is_published' => false]);
        $articleBeingWritten = Article::factory()->create(['slug' => 'en-cours', 'category_id' => $category->id, 'is_published' => true, 'published_at' => now()->subDay()]);

        $digest = WeeklyDigest::factory()->create(['raw_article_ids' => [], 'post_id' => $articleBeingWritten->id]);

        $brief = $digest->writerBrief();

        $this->assertStringContainsString("<articles_publies>\n- {$online->frontendUrl()} : Reprendre une application Laravel. Les étapes clés.\n</articles_publies>", $brief);
        $this->assertStringNotContainsString($draft->slug, $brief);
        $this->assertStringNotContainsString($articleBeingWritten->slug, $brief);
    }

    public function testSourcesMarkdownStripsHtmlTagsFromTitleAndSourceName(): void
    {
        $source = Source::factory()->create(['name' => '<b>Korben</b>']);

        $rawArticle = RawArticle::factory()->create([
            'source_id' => $source->id,
            'title' => 'Comment utiliser <code>Laravel</code> & Filament',
            'url' => 'https://example.com/article',
        ]);

        $digest = WeeklyDigest::factory()->create([
            'raw_article_ids' => [$rawArticle->id],
        ]);

        $markdown = $digest->sourcesMarkdown();

        $this->assertStringContainsString('>Comment utiliser Laravel &amp; Filament</a>', $markdown);
        $this->assertStringContainsString('— Korben', $markdown);
        $this->assertStringNotContainsString('<code>', $markdown);
        $this->assertStringNotContainsString('<b>Korben</b>', $markdown);
    }

    public function testSourcesMarkdownCollapsesWhitespaceAndBoundsTheLengthOfMessyTitles(): void
    {
        // Reproduces a real scraper bug: the anchor's textContent picked up
        // a whole listing "card" (heading, author, tags, date...) instead
        // of just the headline, yielding a huge whitespace-heavy blob.
        $messyTitle = "Help make Filament faster!\n            \n        \n\n        "
            . str_repeat("\n            \n    \n\n        \n    ", 20)
            . 'Author: Alex Six';

        $rawArticle = RawArticle::factory()->create([
            'title' => $messyTitle,
            'url' => 'https://example.com/article',
        ]);

        $digest = WeeklyDigest::factory()->create([
            'raw_article_ids' => [$rawArticle->id],
        ]);

        $markdown = $digest->sourcesMarkdown();

        preg_match('/<a[^>]*>([^<]*)<\/a>/', $markdown, $matches);
        $linkText = $matches[1] ?? null;

        $this->assertNotNull($linkText);
        $this->assertStringNotContainsString("\n", $linkText);
        $this->assertLessThanOrEqual(153, mb_strlen($linkText));
        $this->assertStringStartsWith('Help make Filament faster!', $linkText);
    }

    public function testSourcesMarkdownIsEmptyWhenNoRawArticles(): void
    {
        $digest = WeeklyDigest::factory()->create(['raw_article_ids' => []]);

        $this->assertSame('', $digest->sourcesMarkdown());
    }

    public function testInjectSourceImagesInsertsOneImagePerHeadingUntilImagesRunOut(): void
    {
        Http::fake(['*' => Http::response('', 200, ['Content-Type' => 'image/jpeg', 'Content-Length' => 80 * 1024])]);

        $rawArticles = RawArticle::factory()->count(3)->sequence(
            ['image_url' => 'https://example.com/one.jpg'],
            ['image_url' => null],
            ['image_url' => 'https://example.com/two.jpg'],
        )->create();

        $digest = WeeklyDigest::factory()->create([
            'raw_article_ids' => $rawArticles->pluck('id')->all(),
        ]);

        $markdown = <<<'MARKDOWN'
        Intro sans titre.

        ## Premier titre

        Texte.

        ## Deuxième titre

        Texte.

        ## Troisième titre

        Texte.
        MARKDOWN;

        $result = $digest->injectSourceImages($markdown);

        $this->assertStringContainsString(
            "<img src=\"https://example.com/one.jpg\" alt=\"\" loading=\"lazy\" onerror=\"this.remove()\">\n\n## Premier titre",
            $result
        );
        $this->assertStringContainsString(
            "<img src=\"https://example.com/two.jpg\" alt=\"\" loading=\"lazy\" onerror=\"this.remove()\">\n\n## Deuxième titre",
            $result
        );
        $this->assertStringNotContainsString('onerror="this.remove()">' . "\n\n" . '## Troisième titre', $result);
    }

    public function testInjectSourceImagesLeavesMarkdownUnchangedWhenNoImageAvailable(): void
    {
        $rawArticle = RawArticle::factory()->create(['image_url' => null]);

        $digest = WeeklyDigest::factory()->create([
            'raw_article_ids' => [$rawArticle->id],
        ]);

        $markdown = "## Un titre\n\nTexte.";

        $this->assertSame($markdown, $digest->injectSourceImages($markdown));
    }
}
