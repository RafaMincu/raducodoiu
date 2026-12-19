<?php

namespace Tests\Feature;

use App\Models\LegalPage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLegalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['quiz.admin_email' => 'owner@example.test']);
    }

    public function test_public_legal_pages_render_safe_markdown_and_hide_editor_from_visitors(): void
    {
        LegalPage::query()->where('slug', 'terms')->update([
            'content' => "## Termeni actualizați\n\n**Conținut formatat.**\n\n<script>alert(1)</script>\n\n[Link nesigur](javascript:alert(1))",
            'format' => 'markdown',
        ]);
        LegalPage::query()->where('slug', 'cookies')->update([
            'content' => "## Cookie-uri actualizate\n\nConținutul politicii.",
            'format' => 'markdown',
        ]);
        LegalPage::query()->where('slug', 'privacy')->update([
            'content' => "## Confidențialitate actualizată\n\nConținutul politicii.",
            'format' => 'markdown',
        ]);

        $this->get(route('legal.terms'))
            ->assertOk()
            ->assertSee('<h2>Termeni actualizați</h2>', false)
            ->assertSee('<strong>Conținut formatat.</strong>', false)
            ->assertDontSee('<script>', false)
            ->assertDontSee('href="javascript:', false)
            ->assertDontSee('data-legal-page-form');

        $this->get(route('legal.cookies'))
            ->assertOk()
            ->assertSee('<h2>Cookie-uri actualizate</h2>', false)
            ->assertDontSee('data-legal-page-form');

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('<h2>Confidențialitate actualizată</h2>', false)
            ->assertDontSee('data-legal-page-form');
    }

    public function test_existing_privacy_policy_is_preserved_in_database_content(): void
    {
        $privacy = LegalPage::query()->where('slug', 'privacy')->firstOrFail();

        $this->assertSame('markdown', $privacy->format);
        $this->assertStringContainsString('Datele evaluării sunt păstrate în baza de date a site-ului', $privacy->content);
        $this->assertStringContainsString('Această pagină descrie funcționarea actuală a site-ului', $privacy->content);

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('<h2>Cine prelucrează datele</h2>', false)
            ->assertSee('Politica de confidențialitate');
    }

    public function test_only_admin_sees_the_inline_editor_on_all_public_legal_pages(): void
    {
        $admin = User::factory()->create(['email' => 'owner@example.test']);

        $this->actingAs($admin)
            ->get(route('legal.terms'))
            ->assertOk()
            ->assertSee(route('admin.legal-pages.update', ['page' => 'terms']))
            ->assertSee('aria-label="Editează termenii"', false)
            ->assertSee('data-legal-page-form', false)
            ->assertSee('data-legal-editor-actions', false)
            ->assertSee('data-legal-editor-cancel', false)
            ->assertSee('form="legal-page-editor-terms"', false)
            ->assertSee('data-legal-bubble-menu', false)
            ->assertSee('data-editor-action="bold"', false)
            ->assertSee('data-editor-action="indent"', false)
            ->assertSee('aria-label="Mărime font"', false);

        $this->get(route('legal.cookies'))
            ->assertOk()
            ->assertSee(route('admin.legal-pages.update', ['page' => 'cookies']))
            ->assertSee('aria-label="Editează politica de cookies"', false)
            ->assertSee('data-legal-page-form', false);

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee(route('admin.legal-pages.update', ['page' => 'privacy']))
            ->assertSee('aria-label="Editează politica de confidențialitate"', false)
            ->assertSee('data-legal-page-form', false);

        $otherUser = User::factory()->create(['email' => 'other@example.test']);

        $this->actingAs($otherUser)
            ->get(route('legal.terms'))
            ->assertOk()
            ->assertDontSee('data-legal-page-form');
    }

    public function test_only_the_configured_admin_can_save_legal_pages(): void
    {
        $initialTerms = LegalPage::query()->where('slug', 'terms')->value('content');
        $initialCookies = LegalPage::query()->where('slug', 'cookies')->value('content');
        $initialPrivacy = LegalPage::query()->where('slug', 'privacy')->value('content');
        $document = json_encode(['type' => 'doc', 'content' => []], JSON_THROW_ON_ERROR);

        foreach (['terms', 'cookies', 'privacy'] as $page) {
            $this->put(route('admin.legal-pages.update', ['page' => $page]), [
                'content' => $document,
                'format' => 'rich_text',
            ])->assertRedirect(route('login'));
        }

        $otherUser = User::factory()->create(['email' => 'other@example.test']);

        foreach (['terms', 'cookies', 'privacy'] as $page) {
            $this->actingAs($otherUser)
                ->put(route('admin.legal-pages.update', ['page' => $page]), [
                    'content' => $document,
                    'format' => 'rich_text',
                ])->assertForbidden();
        }

        $this->assertSame($initialTerms, LegalPage::query()->where('slug', 'terms')->value('content'));
        $this->assertSame($initialCookies, LegalPage::query()->where('slug', 'cookies')->value('content'));
        $this->assertSame($initialPrivacy, LegalPage::query()->where('slug', 'privacy')->value('content'));
    }

    public function test_admin_can_save_rich_text_inline_and_public_page_renders_safe_formatting(): void
    {
        $this->actingAs(User::factory()->create(['email' => 'owner@example.test']));

        foreach ([
            'terms' => ['public' => 'legal.terms', 'heading' => 'Termeni modificați'],
            'cookies' => ['public' => 'legal.cookies', 'heading' => 'Cookies modificate'],
            'privacy' => ['public' => 'legal.privacy', 'heading' => 'Confidențialitate modificată'],
        ] as $page => $details) {
            $document = [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'heading',
                        'attrs' => ['level' => 2],
                        'content' => [['type' => 'text', 'text' => $details['heading']]],
                    ],
                    [
                        'type' => 'paragraph',
                        'attrs' => ['indent' => 1],
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => 'Actualizat în pagină.',
                                'marks' => [
                                    ['type' => 'bold'],
                                    ['type' => 'underline'],
                                    ['type' => 'textStyle', 'attrs' => ['fontSize' => '24px']],
                                ],
                            ],
                        ],
                    ],
                    [
                        'type' => 'paragraph',
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => '<script>alert(1)</script>',
                                'marks' => [
                                    ['type' => 'link', 'attrs' => ['href' => 'javascript:alert(1)']],
                                ],
                            ],
                        ],
                    ],
                ],
            ];
            $content = json_encode($document, JSON_THROW_ON_ERROR);

            $this->put(route('admin.legal-pages.update', ['page' => $page]), [
                'content' => $content,
                'format' => 'rich_text',
            ])
                ->assertRedirect(route($details['public']))
                ->assertSessionHas('status', 'Pagina legală a fost salvată.');

            $this->assertDatabaseHas('legal_pages', [
                'slug' => $page,
                'content' => $content,
                'format' => 'rich_text',
            ]);

            $this->get(route($details['public']))
                ->assertOk()
                ->assertSee("<h2>{$details['heading']}</h2>", false)
                ->assertSee('<strong><u><span style="font-size: 24px">Actualizat în pagină.</span></u></strong>', false)
                ->assertSee('<p class="legal-indent-1" data-indent="1">', false)
                ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
                ->assertDontSee('href="javascript:', false)
                ->assertDontSee('<script>alert(1)</script>', false);
        }
    }
}
