<?php

declare(strict_types=1);

// Global helpers for templates and classes; autoloaded by Composer ("files").
/** Escape a value for HTML output. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Translate a key for the current request locale (translations/messages.<locale>.json).
 *
 * @param array<string, string> $params placeholders such as ['%name%' => 'Kari']
 */
function t(string $id, array $params = []): string
{
    return Kari\ContactForm\Translation::trans($id, $params);
}
