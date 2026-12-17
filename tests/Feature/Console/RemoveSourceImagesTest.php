<?php

namespace Tests\Feature\Console;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RemoveSourceImagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://www.updaz.fr']);
    }

    private function articleWithImages(): Article
    {
        return Article::factory()->create([
            'is_published' => true,
            'published_at' => now()->subMonth(),
            'content' => implode("\n\n", [
                '<img src="https://laravelnews.test/a.png" alt="" loading="lazy" onerror="this.remove()">',
                '## Titre',
                '![Schéma](https://dev.test/b.webp)',
                '![Locale](https://www.updaz.fr/img/d.png)',
                '![Relative](/img/articles/e.png)',
                'Fin.',
            ]),
        ]);
    }

    public function testRemovesEveryThirdPartyImageWithoutDatingAnUpdate(): void
    {
        $article = $this->articleWithImages();

        $this->artisan('articles:remove-source-images')
            ->expectsOutputToContain('2 image(s) retirées.')
            ->assertExitCode(0);

        $article->refresh();
        $content = $article->getRawOriginal('content');

        $this->assertStringNotContainsString('laravelnews.test', $content);
        $this->assertStringNotContainsString('dev.test', $content);
        $this->assertStringContainsString('https://www.updaz.fr/img/d.png', $content);
        $this->assertStringContainsString('/img/articles/e.png', $content);
        $this->assertStringStartsWith('## Titre', $content);
        $this->assertNull($article->content_updated_at);
    }

    public function testDryRunLeavesArticlesUntouched(): void
    {
        $article = $this->articleWithImages();
        $originalContent = $article->getRawOriginal('content');

        $this->artisan('articles:remove-source-images', ['--dry-run' => true])
            ->expectsOutputToContain('2 image(s) seraient retirées')
            ->assertExitCode(0);

        $this->assertSame($originalContent, $article->fresh()->getRawOriginal('content'));
    }
}
