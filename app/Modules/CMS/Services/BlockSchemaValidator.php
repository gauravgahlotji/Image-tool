<?php

namespace App\Modules\CMS\Services;

use App\Models\User;
use InvalidArgumentException;

class BlockSchemaValidator
{
    public const SUPPORTED_BLOCKS = [
        'hero',
        'heading',
        'text',
        'image',
        'button',
        'cards',
        'tool_listing',
        'exam_listing',
        'blog_listing',
        'faq',
        'tables',
        'advertisement',
        'custom_html',
    ];

    public function __construct(private readonly HtmlSanitizerService $sanitizer)
    {
    }

    /**
     * Validate and normalize block JSON payload according to strict block-type schema.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public function validateAndNormalize(string $blockType, array $data, ?User $actor = null): array
    {
        if (!in_array($blockType, self::SUPPORTED_BLOCKS, true)) {
            throw new InvalidArgumentException("Unsupported Page Builder block type [{$blockType}].");
        }

        if ($blockType === 'custom_html') {
            if (!$actor || !$actor->hasRole('super_admin')) {
                throw new InvalidArgumentException('Custom HTML blocks may only be created or edited by a Super Admin.');
            }
            return [
                'html' => $this->sanitizer->sanitizeCustomHtml((string) ($data['html'] ?? '')),
            ];
        }

        return match ($blockType) {
            'hero' => [
                'heading' => strip_tags((string) ($data['heading'] ?? '')),
                'subheading' => strip_tags((string) ($data['subheading'] ?? '')),
                'cta_label' => strip_tags((string) ($data['cta_label'] ?? '')),
                'cta_url' => $this->safeUrl((string) ($data['cta_url'] ?? '/exams')),
                'media_id' => isset($data['media_id']) ? (int) $data['media_id'] : null,
            ],
            'heading' => [
                'text' => strip_tags((string) ($data['text'] ?? '')),
                'level' => in_array($data['level'] ?? 'h2', ['h1', 'h2', 'h3', 'h4'], true) ? $data['level'] : 'h2',
                'align' => in_array($data['align'] ?? 'left', ['left', 'center', 'right'], true) ? $data['align'] : 'left',
            ],
            'text' => [
                'html' => $this->sanitizer->sanitizeRichText((string) ($data['html'] ?? '')),
            ],
            'image' => [
                'media_id' => isset($data['media_id']) ? (int) $data['media_id'] : null,
                'src' => $this->safeUrl((string) ($data['src'] ?? '')),
                'alt' => strip_tags((string) ($data['alt'] ?? '')),
                'caption' => strip_tags((string) ($data['caption'] ?? '')),
            ],
            'button' => [
                'label' => strip_tags((string) ($data['label'] ?? 'Continue')),
                'url' => $this->safeUrl((string) ($data['url'] ?? '/')),
                'variant' => in_array($data['variant'] ?? 'primary', ['primary', 'secondary', 'outline'], true) ? $data['variant'] : 'primary',
                'new_tab' => (bool) ($data['new_tab'] ?? false),
            ],
            'cards' => [
                'columns' => max(1, min(4, (int) ($data['columns'] ?? 3))),
                'items' => array_values(array_map(fn ($card) => [
                    'title' => strip_tags((string) ($card['title'] ?? '')),
                    'body' => strip_tags((string) ($card['body'] ?? '')),
                    'url' => $this->safeUrl((string) ($card['url'] ?? '')),
                ], is_array($data['items'] ?? null) ? $data['items'] : [])),
            ],
            'tool_listing' => [
                'category_slug' => strip_tags((string) ($data['category_slug'] ?? '')),
                'limit' => max(1, min(25, (int) ($data['limit'] ?? 8))),
            ],
            'exam_listing' => [
                'category_slug' => strip_tags((string) ($data['category_slug'] ?? '')),
                'limit' => max(1, min(20, (int) ($data['limit'] ?? 6))),
            ],
            'blog_listing' => [
                'category_slug' => strip_tags((string) ($data['category_slug'] ?? '')),
                'limit' => max(1, min(12, (int) ($data['limit'] ?? 4))),
            ],
            'faq' => [
                'items' => array_values(array_map(fn ($row) => [
                    'question' => strip_tags((string) ($row['question'] ?? '')),
                    'answer' => $this->sanitizer->sanitizeRichText((string) ($row['answer'] ?? '')),
                ], is_array($data['items'] ?? null) ? $data['items'] : [])),
            ],
            'tables' => [
                'headers' => array_values(array_map('strip_tags', is_array($data['headers'] ?? null) ? $data['headers'] : [])),
                'rows' => array_values(array_map(
                    fn ($row) => is_array($row) ? array_values(array_map('strip_tags', $row)) : [],
                    is_array($data['rows'] ?? null) ? $data['rows'] : []
                )),
            ],
            'advertisement' => [
                'slot_key' => strip_tags((string) ($data['slot_key'] ?? 'tool_editorial_mid')),
                'context' => 'cms_page_editorial',
            ],
        };
    }

    private function safeUrl(string $url): string
    {
        $trimmed = trim($url);
        if ($trimmed === '') {
            return '';
        }
        if (preg_match('/^\s*(?:javascript|vbscript|data):/i', $trimmed)) {
            return '#';
        }
        return $trimmed;
    }
}
