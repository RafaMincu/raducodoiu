<?php

namespace App\Http\Controllers;

use App\Models\LegalPage;
use App\Services\LegalPageContentRenderer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use InvalidArgumentException;
use JsonException;

class LegalPageController extends Controller
{
    private const PAGES = [
        'terms' => [
            'title' => 'Termeni de utilizare',
            'public_route' => 'legal.terms',
        ],
        'cookies' => [
            'title' => 'Politica de cookies',
            'public_route' => 'legal.cookies',
        ],
        'privacy' => [
            'title' => 'Politica de confidențialitate',
            'public_route' => 'legal.privacy',
        ],
    ];

    public function __construct(private readonly LegalPageContentRenderer $contentRenderer) {}

    public function terms(): View
    {
        return $this->showPage('terms');
    }

    public function cookies(): View
    {
        return $this->showPage('cookies');
    }

    public function privacy(): View
    {
        return $this->showPage('privacy');
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        $definition = $this->pageDefinition($page);
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:100000'],
            'format' => ['required', 'in:rich_text'],
        ]);

        try {
            $this->contentRenderer->renderRichText($validated['content']);
        } catch (JsonException|InvalidArgumentException) {
            throw ValidationException::withMessages([
                'content' => 'Conținutul editat nu are un format valid.',
            ]);
        }

        $this->findPage($page)->update($validated);

        return to_route($definition['public_route'])->with('status', 'Pagina legală a fost salvată.');
    }

    private function showPage(string $page): View
    {
        $legalPage = $this->findPage($page);

        return view("legal.{$page}", [
            'pageSlug' => $page,
            'pageTitle' => self::PAGES[$page]['title'],
            'updatedAt' => $legalPage->updated_at,
            'contentHtml' => $this->contentRenderer->render($legalPage),
        ]);
    }

    private function findPage(string $page): LegalPage
    {
        $this->pageDefinition($page);

        return LegalPage::query()->where('slug', $page)->firstOrFail();
    }

    /**
     * @return array{title: string, public_route: string}
     */
    private function pageDefinition(string $page): array
    {
        abort_unless(isset(self::PAGES[$page]), 404);

        return self::PAGES[$page];
    }
}
