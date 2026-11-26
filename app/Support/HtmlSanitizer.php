<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowed HTML tags for rich text news content.
     *
     * @var list<string>
     */
    private const ALLOWED_TAGS = [
        'p',
        'br',
        'strong',
        'b',
        'em',
        'i',
        'u',
        's',
        'blockquote',
        'ul',
        'ol',
        'li',
        'h1',
        'h2',
        'h3',
        'h4',
        'a',
        'hr',
        'pre',
        'code',
    ];

    /**
     * Sanitize rich text HTML safely, stripping scripts, event handlers, and unsafe URLs.
     */
    public static function sanitize(?string $html): string
    {
        $content = trim((string) $html);
        if ($content === '') {
            return '';
        }

        // Convert legacy plain-text content (no HTML tags) into clean paragraphs.
        if (strip_tags($content) === $content) {
            $paragraphs = preg_split('/\R{2,}|\R/', $content) ?: [$content];
            $escaped = array_filter(array_map(function (string $line): string {
                $trimmed = trim($line);

                return $trimmed !== '' ? '<p>'.e($trimmed).'</p>' : '';
            }, $paragraphs));

            return implode("\n", $escaped);
        }

        $previousErrors = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><body><div id="__sanitizer_root__">'.$content.'</div></body></html>';
        $dom->loadHTML(mb_convert_encoding($wrapped, 'HTML-ENTITIES', 'UTF-8'), LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousErrors);

        $root = $dom->getElementById('__sanitizer_root__');
        if (! $root) {
            return e(strip_tags($content));
        }

        self::cleanNode($root);

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $dom->saveHTML($child);
        }

        return trim($result);
    }

    /**
     * Extract clean plain text from HTML content (useful for excerpt & empty checks).
     */
    public static function toPlainText(?string $html): string
    {
        $plain = html_entity_decode(strip_tags((string) $html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/\s+/u', ' ', $plain) ?? $plain;

        return trim($plain);
    }

    /**
     * Recursively sanitize DOM child nodes in place.
     */
    private static function cleanNode(DOMNode $parent): void
    {
        $children = [];
        foreach ($parent->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($node->tagName);

            // Drop dangerous container elements and their inner content completely.
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'textarea', 'button', 'select', 'meta', 'link'], true)) {
                $parent->removeChild($node);

                continue;
            }

            self::cleanNode($node);

            if (! in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unwrap disallowed formatting tags while keeping safe text/children.
                while ($node->firstChild) {
                    $parent->insertBefore($node->firstChild, $node);
                }
                $parent->removeChild($node);

                continue;
            }

            self::cleanAttributes($node, $tag);
        }
    }

    /**
     * Remove unsafe attributes and validate link protocols.
     */
    private static function cleanAttributes(DOMElement $element, string $tag): void
    {
        $attributesToRemove = [];
        foreach ($element->attributes as $attribute) {
            $attrName = strtolower($attribute->nodeName);
            if ($tag === 'a' && in_array($attrName, ['href', 'target', 'rel', 'title'], true)) {
                continue;
            }
            $attributesToRemove[] = $attribute->nodeName;
        }

        foreach ($attributesToRemove as $attrName) {
            $element->removeAttribute($attrName);
        }

        if ($tag === 'a') {
            $href = trim($element->getAttribute('href'));
            if (! self::isSafeUrl($href)) {
                $element->removeAttribute('href');
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            } else {
                $element->setAttribute('rel', 'noopener noreferrer');
                if ($element->getAttribute('target') !== '_blank') {
                    $element->removeAttribute('target');
                }
            }
        }
    }

    /**
     * Check whether a URL uses an allowed safe scheme or relative path.
     */
    private static function isSafeUrl(string $url): bool
    {
        if ($url === '') {
            return false;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https', 'mailto'], true);
    }
}
