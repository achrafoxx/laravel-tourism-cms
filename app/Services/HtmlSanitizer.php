<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowed HTML tags.
     *
     * @var array<string, bool>
     */
    private const ALLOWED_TAGS = [
        'p' => true,
        'br' => true,
        'h1' => true,
        'h2' => true,
        'h3' => true,
        'h4' => true,
        'h5' => true,
        'h6' => true,
        'strong' => true,
        'b' => true,
        'em' => true,
        'i' => true,
        'u' => true,
        's' => true,
        'strike' => true,
        'del' => true,
        'ul' => true,
        'ol' => true,
        'li' => true,
        'a' => true,
        'blockquote' => true,
        'span' => true,
        'div' => true,
        'table' => true,
        'thead' => true,
        'tbody' => true,
        'tr' => true,
        'th' => true,
        'td' => true,
        'hr' => true,
        'code' => true,
        'pre' => true,
        'img' => true,
        'figure' => true,
        'figcaption' => true,
    ];

    /**
     * Allowed attributes per tag or globally.
     *
     * @var array<string, bool>
     */
    private const ALLOWED_ATTRIBUTES = [
        'class' => true,
        'id' => true,
        'title' => true,
        'alt' => true,
        'src' => true,
        'href' => true,
        'target' => true,
        'rel' => true,
        'width' => true,
        'height' => true,
        'loading' => true,
    ];

    /**
     * Clean untrusted HTML string to prevent XSS.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Fast check: if no html tags, return sanitized text
        if (! str_contains($html, '<')) {
            return htmlspecialchars($html, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }

        // Pre-strip script, iframe, style, object, embed blocks completely (including contents)
        $clean = preg_replace('#<(script|iframe|style|object|embed)[^>]*>.*?</\1>#is', '', $html);
        $clean = preg_replace('#<(script|iframe|style|object|embed)[^>]*/*>#is', '', (string) $clean);

        $prevLibxml = libxml_use_internal_errors(true);
        $dom = new DOMDocument();

        // Wrap in UTF-8 html fragment
        $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__sanitize_root">' . $clean . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($prevLibxml);

        $root = $dom->getElementById('__sanitize_root');
        if (! $root) {
            return strip_tags((string) $clean, '<p><br><h1><h2><h3><h4><h5><h6><strong><b><em><i><u><ul><ol><li><a><blockquote><span><div><table><thead><tbody><tr><th><td><hr><code><pre><img>');
        }

        self::cleanNode($root);

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $dom->saveHTML($child);
        }

        return $result;
    }

    private static function cleanNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tagName = strtolower($child->tagName);

                // If tag is not allowed, remove it
                if (! isset(self::ALLOWED_TAGS[$tagName])) {
                    $node->removeChild($child);
                    continue;
                }

                // Clean attributes
                $attrsToRemove = [];
                if ($child->hasAttributes()) {
                    foreach ($child->attributes as $attr) {
                        $name = strtolower($attr->name);
                        $value = $attr->value;

                        // Remove inline javascript handlers (on*, onclick, onload, etc.)
                        if (str_starts_with($name, 'on') || ! isset(self::ALLOWED_ATTRIBUTES[$name])) {
                            $attrsToRemove[] = $name;
                            continue;
                        }

                        // Check URL schemes on href and src
                        if ($name === 'href' || $name === 'src') {
                            $trimmedValue = strtolower(trim($value));
                            if (
                                str_starts_with($trimmedValue, 'javascript:') ||
                                str_starts_with($trimmedValue, 'vbscript:') ||
                                str_starts_with($trimmedValue, 'data:')
                            ) {
                                $attrsToRemove[] = $name;
                                continue;
                            }
                        }
                    }

                    foreach ($attrsToRemove as $attrName) {
                        $child->removeAttribute($attrName);
                    }

                    // Enforce safe rel for target="_blank"
                    if ($tagName === 'a' && $child->getAttribute('target') === '_blank') {
                        $child->setAttribute('rel', 'noopener noreferrer');
                    }
                }

                self::cleanNode($child);
            }
        }
    }
}
