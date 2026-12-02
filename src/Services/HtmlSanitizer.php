<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'small', 'sub', 'sup',
        'span', 'div', 'blockquote', 'code', 'pre', 'hr',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'ul', 'ol', 'li', 'a', 'img', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
    ];

    private const ALLOWED_ATTRS = [
        'href', 'target', 'rel', 'title', 'alt', 'src', 'width', 'height', 'class', 'style',
    ];

    public static function sanitizeUrl(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return $fallback;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return $url;
        }

        $lower = strtolower(preg_replace('/\s+/', '', $url) ?? '');
        foreach (['javascript:', 'vbscript:', 'data:text/html', 'data:application/'] as $blocked) {
            if (str_starts_with($lower, $blocked)) {
                return $fallback;
            }
        }

        if (preg_match('/^(https?:|mailto:|tel:)/i', $url)) {
            return $url;
        }

        // Relative path without scheme
        if (!str_contains($url, ':')) {
            return $url;
        }

        return $fallback;
    }

    public static function resolveMediaUrl(?string $url, string $fallback = ''): string
    {
        $safe = self::sanitizeUrl($url, $fallback);
        if ($safe === '' || $safe === $fallback) {
            return $safe;
        }

        if (str_contains($safe, '/storage/media/uploads/') && !str_contains($safe, '..')) {
            $parsedHost = parse_url($safe, PHP_URL_HOST);
            $appHost = function_exists('url') ? parse_url(url('/'), PHP_URL_HOST) : null;
            if ($parsedHost === null || $appHost === null || strcasecmp($parsedHost, $appHost) === 0) {
                $parts = explode('/storage/media/uploads/', $safe, 2);
                $rel = ltrim((string) strtok($parts[1] ?? '', '?#'), '/');
                if ($rel !== '' && !str_contains($rel, '..')) {
                    $segments = array_filter(explode('/', $rel), static fn (string $s): bool => $s !== '');
                    $encoded = implode('/', array_map('rawurlencode', $segments));

                    return function_exists('url')
                        ? url('rossinipaolo/visualbuilder/media/'.$encoded)
                        : '/rossinipaolo/visualbuilder/media/'.$encoded;
                }
            }
        }

        return $safe;
    }

    public static function sanitizeId(?string $id): string
    {
        $id = trim((string) $id);
        $clean = preg_replace('/[^A-Za-z0-9_-]/', '', $id) ?? '';
        if ($clean === '' || preg_match('/^[0-9-]/', $clean)) {
            return '';
        }

        return $clean;
    }

    public static function sanitizeClassList(?string $classes): string
    {
        $classes = trim((string) $classes);
        if ($classes === '') {
            return '';
        }

        return trim(preg_replace('/[^A-Za-z0-9_\-:\[\]\/\s]/', '', $classes) ?? '');
    }

    public static function sanitizeCssValue(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (preg_match('/[{}<>]|expression\s*\(|javascript:|@import/i', $value)) {
            return '';
        }

        return str_replace(';', '', $value);
    }

    public static function sanitizeCustomCss(?string $css): string
    {
        $css = trim((string) $css);
        if ($css === '') {
            return '';
        }

        $css = str_ireplace(['</style', '<script', 'expression(', 'javascript:', '-moz-binding'], '', $css);
        $css = preg_replace('/@import\s+[^;]+;?/i', '', $css) ?? $css;

        return trim($css);
    }

    public static function sanitizeRichHtml(?string $html, bool $allowIframe = false): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        if (!class_exists(DOMDocument::class)) {
            return strip_tags($html, '<p><br><strong><b><em><i><u><a><ul><ol><li><h1><h2><h3><h4><h5><h6><span><div>');
        }

        $allowedTags = self::ALLOWED_TAGS;
        if ($allowIframe) {
            $allowedTags[] = 'iframe';
        }

        $prev = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<?xml encoding="utf-8" ?><div id="__vb_root">'.$html.'</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $dom->getElementById('__vb_root');
        if (!$root) {
            return '';
        }

        self::cleanNode($root, $allowedTags, $allowIframe);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    private static function cleanNode(DOMNode $node, array $allowedTags, bool $allowIframe): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);
            if (!in_array($tag, $allowedTags, true)) {
                if (in_array($tag, ['script', 'style', 'object', 'embed', 'form', 'input'], true)) {
                    $node->removeChild($child);
                    continue;
                }

                // Unwrap unknown non-dangerous tag keeping inner content
                self::cleanNode($child, $allowedTags, $allowIframe);
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            $allowedForTag = self::ALLOWED_ATTRS;
            if ($allowIframe && $tag === 'iframe') {
                $allowedForTag = array_merge($allowedForTag, ['allow', 'allowfullscreen', 'loading', 'referrerpolicy', 'frameborder']);
            }

            $attrsToRemove = [];
            foreach ($child->attributes as $attr) {
                $attrName = strtolower($attr->name);
                if (str_starts_with($attrName, 'on') || !in_array($attrName, $allowedForTag, true)) {
                    $attrsToRemove[] = $attr->name;
                    continue;
                }

                if ($attrName === 'href' || $attrName === 'src') {
                    $safe = self::sanitizeUrl($attr->value, $attrName === 'src' ? '' : '#');
                    if ($safe === '') {
                        $attrsToRemove[] = $attr->name;
                    } else {
                        $child->setAttribute($attr->name, $safe);
                    }
                } elseif ($attrName === 'style') {
                    $cleanStyle = self::sanitizeCustomCss($attr->value);
                    if ($cleanStyle === '') {
                        $attrsToRemove[] = $attr->name;
                    } else {
                        $child->setAttribute('style', $cleanStyle);
                    }
                }
            }

            foreach ($attrsToRemove as $removeName) {
                $child->removeAttribute($removeName);
            }

            self::cleanNode($child, $allowedTags, $allowIframe);
        }
    }
}
