<?php

namespace Tests\Feature\Filament;

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Filament\Resources\Articles\Schemas\ObsoleteUrlTargetSelect;
use App\Models\Article;
use App\Models\Category;
use App\Models\Redirect;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

class ArticleResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());

        $kernel = Mockery::mock(ConsoleKernel::class)->makePartial();
        $kernel->shouldReceive('call')->with('sitemap:generate')->zeroOrMoreTimes();
        Artisan::swap($kernel);
    }

    public function testTableShowsTheAiReviewScoreAndDate(): void
    {
        $reviewedArticle = Article::factory()->create([
            'ai_review' => [
                'score' => 84,
                'blocking_issues' => [],
                'improvements' => [],
                'auto_revised' => false,
                'reviewed_at' => Carbon::parse('2026-12-16 14:30')->toIso8601String(),
            ],
        ]);
        $unreviewedArticle = Article::factory()->create(['ai_review' => null]);

        Livewire::test(ListArticles::class)
            ->assertCanSeeTableRecords([$reviewedArticle, $unreviewedArticle])
            ->assertTableColumnStateSet('ai_review.score', 84, $reviewedArticle)
            ->assertTableColumnFormattedStateSet('ai_review.reviewed_at', '16/12/2026 14:30', $reviewedArticle)
            ->assertTableColumnStateNotSet('ai_review.score', 84, $unreviewedArticle);
    }

    /**
     * @param  array<int, array{problem: string, field: ?string, before: string, after: string}>  $blockingIssues
     * @param  array<int, array{problem: string, field: ?string, before: string, after: string}>  $improvements
     */
    private function reviewedArticle(array $blockingIssues = [], array $improvements = []): Article
    {
        return Article::factory()->create([
            'title' => 'Titre de l\'article',
            'content' => "## Introduction\n\nLaravel 13 est 40 % plus rapide.\n\nSuite de l'article.",
            'ai_review' => [
                'score' => 62,
                'blocking_issues' => $this->withIds($blockingIssues, 'blocking'),
                'improvements' => $this->withIds($improvements, 'improvement'),
                'auto_revised' => true,
                'reviewed_at' => Carbon::parse('2026-12-16 14:30')->toIso8601String(),
            ],
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $issues
     * @return array<int, array<string, mixed>>
     */
    private function withIds(array $issues, string $prefix): array
    {
        return collect($issues)
            ->map(fn (array $issue, int $index): array => ['id' => "{$prefix}-{$index}", 'choices' => [], ...$issue])
            ->all();
    }

    /**
     * @return array{problem: string, field: string, before: string, after: string}
     */
    private function unsourcedFigureIssue(): array
    {
        return [
            'problem' => 'Le chiffre <b>40 %</b> n\'apparaît dans aucune source.',
            'field' => 'content',
            'before' => 'Laravel 13 est 40 % plus rapide.',
            'after' => 'Laravel 13 est plus rapide.',
        ];
    }

    public function testEditPageShowsTheAiReviewIssuesBySeverity(): void
    {
        $article = $this->reviewedArticle(
            blockingIssues: [$this->unsourcedFigureIssue()],
            improvements: [['problem' => 'Ajouter un tableau comparatif.', 'field' => null, 'before' => '', 'after' => '']],
        );

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertSeeText('Relecture IA')
            ->assertSeeText('62/100')
            ->assertSeeText('Relecture IA - Relu le 16/12/2026 à 14:30, après une correction automatique')
            ->assertSeeInOrder(['Le chiffre &lt;b&gt;40 %&lt;/b&gt;', 'Ajouter un tableau comparatif.'], escape: false)
            ->assertDontSeeText('Aucun problème relevé')
            ->assertActionVisible(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-blocking-0'))
            ->assertActionDoesNotExist(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-improvement-0'));
    }

    public function testFixingAnIssueAppliesTheEditedAfterValueAndDropsTheIssue(): void
    {
        $article = $this->reviewedArticle(blockingIssues: [$this->unsourcedFigureIssue()]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->mountAction(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-blocking-0'))
            ->assertSchemaStateSet([
                'before' => 'Laravel 13 est 40 % plus rapide.',
                'after' => 'Laravel 13 est plus rapide.',
            ])
            ->setActionData(['after' => 'Laravel 13 accélère les requêtes.'])
            ->callMountedAction()
            ->assertNotified('Correction appliquée');

        $article->refresh();

        $this->assertSame("## Introduction\n\nLaravel 13 accélère les requêtes.\n\nSuite de l'article.", $article->getRawOriginal('content'));
        $this->assertSame([], $article->ai_review['blocking_issues']);
    }

    public function testEachProposedActionGetsItsOwnButtonThatRunsInTheBackground(): void
    {
        Process::fake();

        $article = $this->reviewedArticle(improvements: [[
            'problem' => 'Section vague.',
            'field' => null,
            'before' => '',
            'after' => '',
            'choices' => [
                ['label' => 'Réécrire la section', 'instruction' => 'Réécrire la section X.'],
                ['label' => 'Supprimer la section', 'instruction' => 'Supprimer la section X.'],
            ],
        ]]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertActionDoesNotExist(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-improvement-0'))
            ->assertActionVisible(TestAction::make('applyAiChoice0')->schemaComponent('ai-issue-improvement-0'))
            ->callAction(TestAction::make('applyAiChoice1')->schemaComponent('ai-issue-improvement-0'))
            ->assertNotified('Correction lancée');

        Process::assertRan(fn ($process): bool => str_contains($process->command, "'articles:apply-ai-choice' '{$article->id}' 'improvement-0' '1' '--notify=" . auth()->id() . "'"));
    }

    public function testAnAiCorrectionLocksThePageUntilItIsDone(): void
    {
        Process::fake();

        $article = $this->reviewedArticle(improvements: [[
            'problem' => 'Section vague.',
            'field' => null,
            'before' => '',
            'after' => '',
            'choices' => [['label' => 'Supprimer la section', 'instruction' => 'Supprimer la section X.']],
        ]]);

        $component = Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->callAction(TestAction::make('applyAiChoice0')->schemaComponent('ai-issue-improvement-0'))
            ->assertSeeText('Correction IA en cours')
            ->assertFormFieldIsDisabled('title')
            ->assertActionDisabled(TestAction::make('save')->schemaComponent('form-actions', schema: 'content'))
            ->assertActionDisabled('reviewWithAi')
            ->assertActionDisabled(TestAction::make('applyAiChoice0')->schemaComponent('ai-issue-improvement-0'));

        $article->update(['title' => 'Titre corrigé par l\'IA']);
        $article->unlockAiCorrection();

        $component
            ->call('reloadAfterAiCorrection')
            ->assertSchemaStateSet(['title' => 'Titre corrigé par l\'IA'])
            ->assertFormFieldIsEnabled('title')
            ->assertDontSeeText('Correction IA en cours');
    }

    public function testNanoBananaActionGivesThePromptAndOpensGeminiImage(): void
    {
        $article = Article::factory()->create(['image_prompt' => 'Un développeur pilote des agents robotisés.']);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->mountAction('nanoBananaImage')
            ->assertSchemaStateSet(['prompt' => $article->nanoBananaPrompt()], 'mountedActionSchema0')
            ->assertMountedActionModalSee('Copier le prompt')
            ->assertMountedActionModalSeeHtml('href="https://gemini.google.com/image"');
    }

    public function testUploadedCoverIsStoredAsJpegAndWebpAndReplacesThePreviousOne(): void
    {
        Storage::disk('public')->put('articles/covers/old.jpg', 'ancienne');
        Storage::disk('public')->put('articles/covers/old.webp', 'ancienne');
        $article = Article::factory()->create(['cover_image' => 'articles/covers/old.jpg']);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm(['cover_image' => [UploadedFile::fake()->image('illustration.png', 1200, 630)]])
            ->call('save')
            ->assertHasNoFormErrors();

        $article->refresh();

        $this->assertMatchesRegularExpression('#^articles/covers/\w+\.jpg$#', $article->cover_image);
        Storage::disk('public')->assertExists([$article->cover_image, Str::replaceLast('.jpg', '.webp', $article->cover_image)]);
        Storage::disk('public')->assertMissing(['articles/covers/old.jpg', 'articles/covers/old.webp']);
    }

    public function testFixingAShortFieldRewritesItsWholeValueEvenWhenEmpty(): void
    {
        $article = $this->reviewedArticle(improvements: [
            ['problem' => 'Meta description absente.', 'field' => 'meta_description', 'before' => '', 'after' => 'Une meta description proposée.'],
        ]);
        $article->update(['meta_description' => null]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->callAction(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-improvement-0'), ['after' => 'Une meta description relue.'])
            ->assertNotified('Correction appliquée');

        $this->assertSame('Une meta description relue.', $article->refresh()->getRawOriginal('meta_description'));
    }

    public function testFixingAShortFieldIsRefusedWhenItChangedSinceTheReview(): void
    {
        $article = $this->reviewedArticle(improvements: [
            ['problem' => 'Titre trop long.', 'field' => 'title', 'before' => 'Titre de l\'article', 'after' => 'Titre court'],
        ]);

        $component = Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()]);

        $article->update(['title' => 'Titre changé à la main']);

        $component
            ->callAction(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-improvement-0'))
            ->assertNotified('Correction impossible');

        $this->assertSame('Titre changé à la main', $article->refresh()->title);
    }

    public function testFixingAShortFieldRequiresANewValue(): void
    {
        $article = $this->reviewedArticle(improvements: [
            ['problem' => 'Titre trop long.', 'field' => 'title', 'before' => 'Titre de l\'article', 'after' => 'Titre court'],
        ]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->callAction(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-improvement-0'), ['after' => ''])
            ->assertHasActionErrors(['after' => 'required']);

        $this->assertSame('Titre de l\'article', $article->refresh()->title);
    }

    public function testFixingAnIssueIsRefusedWhenThePassageChangedSinceTheReview(): void
    {
        $article = $this->reviewedArticle(blockingIssues: [$this->unsourcedFigureIssue()]);

        $component = Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()]);

        $article->update(['content' => 'Article réécrit à la main.']);

        $component
            ->callAction(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-blocking-0'))
            ->assertNotified('Correction impossible');

        $article->refresh();

        $this->assertSame('Article réécrit à la main.', $article->getRawOriginal('content'));
        $this->assertCount(1, $article->ai_review['blocking_issues']);
    }

    public function testEditPageSaysWhenTheAiReviewFoundNothing(): void
    {
        $article = Article::factory()->create([
            'ai_review' => [
                'score' => 95,
                'blocking_issues' => [],
                'improvements' => [],
                'auto_revised' => false,
                'reviewed_at' => now()->toIso8601String(),
            ],
        ]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertSeeText('Aucun problème relevé')
            ->assertDontSeeText('Problèmes bloquants');
    }

    public function testSearchConsoleSuggestionsApplyOnAnArticleNeverReviewed(): void
    {
        $article = Article::factory()->create([
            'meta_description' => 'Ancienne meta description.',
            'ai_review' => [
                'seo_suggestions' => [[
                    'id' => 'seo-0',
                    'problem' => 'CTR de 0,4 % en position 6 sur « migration laravel 13 » : meta description à cibler.',
                    'field' => 'meta_description',
                    'before' => 'Ancienne meta description.',
                    'after' => 'Migrer vers Laravel 13 sans casse : étapes et pièges.',
                    'choices' => [],
                ]],
                'seo_suggested_at' => now()->toIso8601String(),
            ],
        ]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertSeeText('Suggestions IA')
            ->assertSeeText('Suggestion Search Console')
            ->assertDontSeeText('/100')
            ->callAction(TestAction::make('fixAiIssue')->schemaComponent('ai-issue-seo-0'), ['after' => 'Migrer vers Laravel 13 sans casse : étapes et pièges.'])
            ->assertNotified('Correction appliquée');

        $article->refresh();

        $this->assertSame('Migrer vers Laravel 13 sans casse : étapes et pièges.', $article->getRawOriginal('meta_description'));
        $this->assertSame([], $article->ai_review['seo_suggestions']);
    }

    public function testEditPageHidesTheAiReviewWhenThereIsNone(): void
    {
        $article = Article::factory()->create(['ai_review' => null]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertDontSeeText('Relecture IA');
    }

    public function testCreatePageHasNoAiReview(): void
    {
        Livewire::test(CreateArticle::class)
            ->assertOk()
            ->assertDontSeeText('Relecture IA');
    }

    public function testEditPageStartsTheAiReviewInTheBackground(): void
    {
        Process::fake();

        $article = Article::factory()->create();

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->callAction('reviewWithAi')
            ->assertNotified('Relecture IA lancée');

        $this->assertReviewStartedInTheBackground($article);
    }

    public function testTableShowsTheMainCategoryAndWhetherTheArticleHasACover(): void
    {
        $mainCategory = Category::factory()->create(['name' => 'Laravel']);
        $otherCategory = Category::factory()->create(['name' => 'Webflow']);
        $article = Article::factory()->create(['category_id' => $mainCategory->id, 'cover_image' => 'articles/covers/a.jpg']);
        $article->categories()->syncWithoutDetaching([$mainCategory->id, $otherCategory->id]);
        $articleWithoutCover = Article::factory()->create(['cover_image' => null]);

        Livewire::test(ListArticles::class)
            ->assertTableColumnStateSet('category.name', 'Laravel', $article)
            ->assertTableColumnStateNotSet('category.name', 'Webflow', $article)
            ->assertTableColumnStateSet('has_cover', true, $article)
            ->assertTableColumnStateSet('has_cover', false, $articleWithoutCover);
    }

    public function testTableFiltersOnEachColumn(): void
    {
        $category = Category::factory()->create();
        $recentReviewedWithCover = Article::factory()->create([
            'title' => 'Laravel Boost en pratique',
            'category_id' => $category->id,
            'cover_image' => 'articles/covers/a.jpg',
            'is_published' => true,
            'published_at' => '2026-12-10 09:00:00',
            'ai_review' => [
                'score' => 90,
                'blocking_issues' => [],
                'improvements' => [],
                'auto_revised' => false,
                'reviewed_at' => '2026-12-15T10:00:00+01:00',
            ],
        ]);
        $oldDraftWithLowScore = Article::factory()->create([
            'title' => 'Webflow et le CMS',
            'cover_image' => null,
            'is_published' => false,
            'published_at' => '2026-01-10 09:00:00',
            'ai_review' => [
                'score' => 40,
                'blocking_issues' => [],
                'improvements' => [],
                'auto_revised' => false,
                'reviewed_at' => '2026-02-01T10:00:00+01:00',
            ],
        ]);
        $unreviewed = Article::factory()->create(['ai_review' => null, 'published_at' => '2025-06-01 09:00:00']);

        $table = fn () => Livewire::test(ListArticles::class);

        $table()->searchTable('Boost')
            ->assertCanSeeTableRecords([$recentReviewedWithCover])
            ->assertCanNotSeeTableRecords([$oldDraftWithLowScore, $unreviewed]);
        $table()->filterTable('category_id', $category->id)
            ->assertCanSeeTableRecords([$recentReviewedWithCover])
            ->assertCanNotSeeTableRecords([$oldDraftWithLowScore, $unreviewed]);
        $table()->filterTable('cover_image', false)
            ->assertCanSeeTableRecords([$oldDraftWithLowScore, $unreviewed])
            ->assertCanNotSeeTableRecords([$recentReviewedWithCover]);
        $table()->filterTable('is_published', false)
            ->assertCanSeeTableRecords([$oldDraftWithLowScore])
            ->assertCanNotSeeTableRecords([$recentReviewedWithCover]);
        $table()->filterTable('ai_review_score', 'failed')
            ->assertCanSeeTableRecords([$oldDraftWithLowScore])
            ->assertCanNotSeeTableRecords([$recentReviewedWithCover, $unreviewed]);
        $table()->filterTable('ai_review_score', 'unreviewed')
            ->assertCanSeeTableRecords([$unreviewed])
            ->assertCanNotSeeTableRecords([$recentReviewedWithCover, $oldDraftWithLowScore]);
    }

    public function testTableStartsTheAiReviewInTheBackground(): void
    {
        Process::fake();

        $article = Article::factory()->create();

        Livewire::test(ListArticles::class)
            ->callAction(TestAction::make('reviewWithAi')->table($article))
            ->assertNotified('Relecture IA lancée');

        $this->assertReviewStartedInTheBackground($article);
    }

    private function assertReviewStartedInTheBackground(Article $article): void
    {
        Process::assertRan(fn ($process): bool => str_starts_with($process->command, 'nohup ')
            && str_contains($process->command, "'artisan' 'articles:review' '{$article->id}' '--notify=" . auth()->id() . "'"));
    }

    public function testCanAssignSeveralCategoriesAndKeepTheMainOne(): void
    {
        $mainCategory = Category::factory()->create();
        $firstCategory = Category::factory()->create();
        $secondCategory = Category::factory()->create();

        $article = Article::factory()->create(['category_id' => $mainCategory->id]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm([
                'categories' => [$firstCategory->id, $secondCategory->id],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEqualsCanonicalizing(
            [$mainCategory->id, $firstCategory->id, $secondCategory->id],
            $article->categories()->pluck('categories.id')->all()
        );
    }

    public function testUnpublishingAReadableArticleRequiresDecidingWhatHappensToItsUrl(): void
    {
        $article = $this->readableArticle();

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm(['is_published' => false])
            ->call('save')
            ->assertHasFormErrors(['obsolete_url_target' => 'required']);

        $this->assertTrue($article->fresh()->is_published);
    }

    public function testUnpublishingAReadableArticleRedirectsItsUrlToTheChosenTarget(): void
    {
        $article = $this->readableArticle();

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm([
                'is_published' => false,
                'obsolete_url_target' => '/application-web-bordeaux',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('/application-web-bordeaux', Redirect::findForPath('/articles/laravel/mon-article')->to_path);
    }

    public function testSchedulingAReadableArticleLaterAlsoAsksForATarget(): void
    {
        $article = $this->readableArticle();

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm(['published_at' => now()->addWeek()->format('Y-m-d')])
            ->call('save')
            ->assertHasFormErrors(['obsolete_url_target' => 'required']);
    }

    public function testEditingADraftDoesNotAskForATarget(): void
    {
        $article = Article::factory()->create([
            'category_id' => Category::factory()->create()->id,
            'is_published' => false,
        ]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertFormFieldHidden('obsolete_url_target')
            ->fillForm(['title' => 'Nouveau titre'])
            ->call('save')
            ->assertHasNoFormErrors();
    }

    public function testDeletingAReadableArticleCanDeclareItsUrlGone(): void
    {
        $article = $this->readableArticle();

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->callAction(DeleteAction::class, ['obsolete_url_target' => ObsoleteUrlTargetSelect::GONE]);

        $this->assertModelMissing($article);
        $this->assertTrue(Redirect::findForPath('/articles/laravel/mon-article')->isGone());
    }

    public function testLabelCategoriesCannotBeTheMainCategory(): void
    {
        $label = Category::factory()->create(['slug' => Category::WATCH_SLUG]);
        $article = Article::factory()->create(['category_id' => Category::factory()->create()->id]);

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->fillForm(['category_id' => $label->id])
            ->call('save')
            ->assertHasFormErrors(['category_id']);
    }

    private function readableArticle(): Article
    {
        return Article::factory()->create([
            'slug' => 'mon-article',
            'category_id' => Category::factory()->create(['slug' => 'laravel'])->id,
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }
}
