<?php

declare(strict_types=1);

namespace Kari\ContactForm;

/** Session-based CSRF token. The session must be started by the caller. */
final class Csrf
{
    /** Put into the form's hidden field; created once per session. */
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    /** Compares the POSTed token with the session's one in constant time. */
    public static function isValid(string $token): bool
    {
        $expected = $_SESSION['csrf'] ?? '';

        // An empty expected token (no session yet) must never match an empty submitted one.
        return is_string($expected) && $expected !== '' && hash_equals($expected, $token);
    }
}
