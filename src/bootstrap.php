<?php

declare(strict_types=1);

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
