<?php

namespace App\Modules\CMS\Services;

class HtmlSanitizerService
{
    private const ALLOWED_TAGS = '<p><br><strong><em><u><s><h1><h2><h3><h4><h5><h6><ul><ol><li><blockquote><a><table><thead><tbody><tr><th><td><div><span><hr>';

    public function sanitizeRichText(?string $html): string
    {
        $raw = (string) $html;
        if (trim($raw) === '') {
            return '';
        }

        // Remove dangerous executable containers and their inner content completely
        $cleaned = preg_replace('/<\s*(script|style|iframe|object|embed|form|input|button|svg|math)[^>]*>.*?<\s*\/\s*\1\s*>/is', '', $raw) ?? '';
        $cleaned = preg_replace('/<\s*(script|style|iframe|object|embed|form|input|button|svg|math)[^>]*\/?\s*>/is', '', $cleaned) ?? '';

        $cleaned = strip_tags($cleaned, self::ALLOWED_TAGS);

        // Strip inline JS event handlers (onload, onclick, onerror, etc.)
        $cleaned = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $cleaned) ?? '';

        // Neutralize javascript: and data: URIs in href/src attributes
        $cleaned = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):[^"\']*\2/is', '$1="#"', $cleaned) ?? '';

        return trim($cleaned);
    }

    public function sanitizeCustomHtml(?string $html): string
    {
        // Even for Super Admin, strip <script>, PHP tags, and inline on* event handlers to prevent arbitrary execution.
        $raw = str_replace(['<?php', '<?=', '?>'], '', (string) $html);
        $cleaned = preg_replace('/<\s*script[^>]*>.*?<\s*\/\s*script\s*>/is', '', $raw) ?? '';
        $cleaned = preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/is', '', $cleaned) ?? '';
        $cleaned = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript):[^"\']*\2/is', '$1="#"', $cleaned) ?? '';

        return trim($cleaned);
    }
}
