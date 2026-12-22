<?php

namespace Tests\Feature\Console;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateSitemapTest extends TestCase
{
    use RefreshDatabase;

    public function testGeneratesASitemapWithStaticAndDynamicUrls(): void
    {
        $category = Category::factory()->create(['slug' => 'e-commerce', 'is_active' => true]);
        $inactiveCategory = Category::factory()->create(['slug' => 'inactif', 'is_active' => false]);

        $publishedArticle = Article::factory()->create([
            'slug' => 'mon-article',
            'is_published' => true,
            'category_id' => $category->id,
        ]);

        $draftArticle = Article::factory()->create([
            'slug' => 'brouillon',
            'is_published' => false,
            'category_id' => $category->id,
        ]);

        $this->artisan('sitemap:generate')->assertExitCode(0);

        $sitemap = file_get_contents(public_path('sitemap.xml'));

        $this->assertStringContainsString(route('home'), $sitemap);
        $this->assertStringContainsString(route('legal-notices'), $sitemap);
        $this->assertStringContainsString(route('method'), $sitemap);
        $this->assertStringContainsString(
            route('article', ['categorySlug' => $category->slug, 'slug' => $publishedArticle->slug]),
            $sitemap
        );
        $this->assertStringContainsString(route('category', ['slug' => $category->slug]), $sitemap);

        $this->assertStringNotContainsString(
            route('article', ['categorySlug' => $category->slug, 'slug' => $draftArticle->slug]),
            $sitemap
        );
        $this->assertStringNotContainsString(route('category', ['slug' => $inactiveCategory->slug]), $sitemap);

        unlink(public_path('sitemap.xml'));
    }

    public function testExcludesScheduledArticlesAndFallsBackToPublicationDateForLastmod(): void
    {
        $category = Category::factory()->create(['is_active' => true]);

        $scheduledArticle = Article::factory()->create([
            'slug' => 'article-programme',
            'is_published' => true,
            'published_at' => now()->addDays(2),
            'category_id' => $category->id,
        ]);

        $articleWithoutTimestamps = Article::factory()->create([
            'slug' => 'article-sans-timestamps',
            'is_published' => true,
            'published_at' => '2024-03-15 08:00:00',
            'category_id' => $category->id,
        ]);
        Article::query()->whereKey($articleWithoutTimestamps->id)->update(['created_at' => null, 'updated_at' => null]);

        $this->artisan('sitemap:generate')->assertExitCode(0);

        $sitemap = file_get_contents(public_path('sitemap.xml'));

        $this->assertStringNotContainsString($scheduledArticle->slug, $sitemap);
        $this->assertMatchesRegularExpression(
            '#article-sans-timestamps</loc>\s*<lastmod>2024-03-15#',
            $sitemap
        );

        unlink(public_path('sitemap.xml'));
    }

    public function testRgpdMaskPageTracksTheLatestArtificialIntelligenceArticle(): void
    {
        $artificialIntelligence = Category::factory()->create(['id' => 6, 'is_active' => true]);

        Article::factory()->create([
            'is_published' => true,
            'published_at' => '2026-11-01 08:00:00',
            'category_id' => $artificialIntelligence->id,
        ]);

        Article::query()->update(['content_updated_at' => '2026-11-02 08:00:00']);

        $this->artisan('sitemap:generate')->assertExitCode(0);

        $sitemap = file_get_contents(public_path('sitemap.xml'));

        $this->assertMatchesRegularExpression(
            '#masquage-donnees-personnelles-ia</loc>\s*<lastmod>2026-11-02#',
            $sitemap
        );

        unlink(public_path('sitemap.xml'));
    }

    public function testWatchCategoryHasALowerPriority(): void
    {
        Category::factory()->create(['slug' => Category::WATCH_SLUG, 'is_active' => true]);

        $this->artisan('sitemap:generate')->assertExitCode(0);

        $sitemap = file_get_contents(public_path('sitemap.xml'));

        $this->assertMatchesRegularExpression('#/articles/veille</loc>.*?<priority>0\.3</priority>#s', $sitemap);

        unlink(public_path('sitemap.xml'));
    }
}
