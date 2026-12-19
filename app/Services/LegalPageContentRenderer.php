<?php

namespace App\Services;

use App\Models\LegalPage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use JsonException;

class LegalPageContentRenderer
{
    private const MARKDOWN_OPTIONS = [
        'html_input' => 'strip',
        'allow_unsafe_links' => false,
    ];

    private const FONT_SIZES = ['14px', '16px', '18px', '20px', '24px'];

    public function render(LegalPage $page): string
    {
        return match ($page->format) {
            'markdown' => Str::markdown($page->content, self::MARKDOWN_OPTIONS),
            'rich_text' => $this->renderRichText($page->content),
            default => throw new InvalidArgumentException('Unsupported legal page content format.'),
        };
    }

    /**
     * @throws JsonException
     */
    public function renderRichText(string $json): string
    {
        $document = json_decode($json, true, 64, JSON_THROW_ON_ERROR);

        if (! is_array($document) || ($document['type'] ?? null) !== 'doc') {
            throw new InvalidArgumentException('The rich-text document is invalid.');
        }

        return $this->renderNode($document);
    }

    private function renderNode(array $node): string
    {
        $type = $node['type'] ?? null;
        $content = $this->renderChildren($node);

        return match ($type) {
            'doc' => $content,
            'paragraph' => '<p'.$this->indentAttributes($node).'>'.$content.'</p>',
            'heading' => $this->renderHeading($node, $content),
            'bulletList' => '<ul>'.$content.'</ul>',
            'orderedList' => '<ol>'.$content.'</ol>',
            'listItem' => '<li>'.$content.'</li>',
            'hardBreak' => '<br>',
            default => throw new InvalidArgumentException('Unsupported rich-text node.'),
        };
    }

    private function renderChildren(array $node): string
    {
        $children = $node['content'] ?? [];

        if (! is_array($children)) {
            throw new InvalidArgumentException('The rich-text node content is invalid.');
        }

        $html = '';

        foreach ($children as $child) {
            if (! is_array($child)) {
                throw new InvalidArgumentException('The rich-text node is invalid.');
            }

            if (($child['type'] ?? null) === 'text') {
                $html .= $this->renderText($child);
            } else {
                $html .= $this->renderNode($child);
            }
        }

        return $html;
    }

    private function renderText(array $node): string
    {
        if (! is_string($node['text'] ?? null)) {
            throw new InvalidArgumentException('The rich-text text node is invalid.');
        }

        $text = e($node['text']);
        $openingTags = '';
        $closingTags = '';
        $marks = $node['marks'] ?? [];

        if (! is_array($marks)) {
            throw new InvalidArgumentException('The rich-text text marks are invalid.');
        }

        foreach ($marks as $mark) {
            if (! is_array($mark)) {
                throw new InvalidArgumentException('The rich-text mark is invalid.');
            }

            [$openingTag, $closingTag] = $this->renderMark($mark);
            $openingTags .= $openingTag;
            $closingTags = $closingTag.$closingTags;
        }

        return $openingTags.$text.$closingTags;
    }

    /**
     * @return array{string, string}
     */
    private function renderMark(array $mark): array
    {
        return match ($mark['type'] ?? null) {
            'bold' => ['<strong>', '</strong>'],
            'italic' => ['<em>', '</em>'],
            'underline' => ['<u>', '</u>'],
            'link' => $this->renderLink($mark),
            'textStyle' => $this->renderTextStyle($mark),
            default => throw new InvalidArgumentException('Unsupported rich-text mark.'),
        };
    }

    private function renderHeading(array $node, string $content): string
    {
        $level = $node['attrs']['level'] ?? null;

        if (! in_array($level, [2, 3], true)) {
            throw new InvalidArgumentException('Unsupported rich-text heading level.');
        }

        return '<h'.$level.$this->indentAttributes($node).'>'.$content.'</h'.$level.'>';
    }

    /**
     * @return array{string, string}
     */
    private function renderLink(array $mark): array
    {
        $href = $mark['attrs']['href'] ?? null;

        if (! is_string($href) || ! $this->isSafeLink($href)) {
            return ['', ''];
        }

        return ['<a href="'.e($href).'">', '</a>'];
    }

    /**
     * @return array{string, string}
     */
    private function renderTextStyle(array $mark): array
    {
        $fontSize = $mark['attrs']['fontSize'] ?? null;

        if ($fontSize === null || ! in_array($fontSize, self::FONT_SIZES, true)) {
            return ['', ''];
        }

        return ['<span style="font-size: '.$fontSize.'">', '</span>'];
    }

    private function indentAttributes(array $node): string
    {
        $indent = $node['attrs']['indent'] ?? 0;

        if (! is_int($indent) || $indent < 0 || $indent > 4) {
            throw new InvalidArgumentException('Unsupported rich-text indentation.');
        }

        return $indent === 0
            ? ''
            : ' class="legal-indent-'.$indent.'" data-indent="'.$indent.'"';
    }

    private function isSafeLink(string $href): bool
    {
        $scheme = strtolower((string) parse_url($href, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)
            || (str_starts_with($href, '/') && ! str_starts_with($href, '//'))
            || str_starts_with($href, '#');
    }
}
