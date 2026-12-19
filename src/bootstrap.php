<?php

declare(strict_types=1);

// First file run by each public/*.php; afterwards $_SESSION, e() and t() are ready.
// Shared start-up for every page in public/: autoload, .env, security headers, session.

require __DIR__ . '/../vendor/autoload.php';

// .env is optional; variables exported in the shell win over it.
Dotenv\Dotenv::createUnsafeImmutable(dirname(__DIR__))->safeLoad();

// No inline scripts or styles: only own files, Bootstrap from jsDelivr, and Google Fonts.
header("Content-Security-Policy: default-src 'none'; script-src 'self'; "
    . "style-src 'self' https://cdn.jsdelivr.net https://fonts.googleapis.com; "
    . "font-src 'self' https://fonts.gstatic.com; img-src data:; "
    . "form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
    'use_strict_mode' => true,
]);

// Language: explicit ?lang (remembered in the session), else the browser's Accept-Language, else English.
$lang = $_GET['lang'] ?? null;
if (is_string($lang) && in_array($lang, Kari\ContactForm\Translation::SUPPORTED, true)) {
    $_SESSION['locale'] = $lang;
}
$acceptLanguage = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '';
Kari\ContactForm\Translation::init(Kari\ContactForm\Translation::resolve(
    $lang,
    $_SESSION['locale'] ?? null,
    is_string($acceptLanguage) ? $acceptLanguage : '',
));
header('Content-Language: ' . Kari\ContactForm\Translation::locale());
header('Vary: Accept-Language');
