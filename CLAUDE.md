# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Small PHP contact form, based on a Traversy Media tutorial. Requires PHP >= 8.5 (Respect\Validation 3, Pest 5 / PHPUnit 13) and ext-mbstring. No framework.

## Commands

```
composer install && cp .env.example .env   # then set CONTACT_TO_EMAIL
composer serve       # php -S localhost:8000 -t public
composer serve:mail  # same, but mail goes to Mailpit (brew services start mailpit; UI http://localhost:8025)
composer check     # validate + lint + cs + analyse + test (run before finishing a change)
composer test      # Pest; single test: vendor/bin/pest --filter "part of test name"
composer analyse   # PHPStan level 8
composer cs        # PHP-CS-Fixer (PER-CS) dry run; composer cs:fix applies
composer lint      # php -l on all PHP files
```

- Config comes from `.env` (phpdotenv, loaded in `public/index.php`; `.env` is git-ignored, `.env.example` is committed). Variables exported in the shell win over `.env`.
- `CONTACT_TO_EMAIL` (required): recipient. If unset, the form shows "Mail is not configured".
- `CONTACT_FROM_EMAIL` (optional): `From:` address; defaults to the recipient.
- `mail()` needs a working MTA/sendmail; locally use `composer serve:mail` (Mailpit). Without one the form shows "Your email was not sent".
- `.php-cs-fixer.dist.php` allows unsupported PHP versions because php-cs-fixer lags the newest PHP.

## Architecture

Only `public/` is the web docroot; `src/`, `templates/`, `vendor/` are outside it.

- `src/bootstrap.php`: shared start-up required by both pages: autoload, phpdotenv, security headers, `session_start`. CSP is strict: `script-src 'self'`, `style-src 'self'` + jsDelivr + Google Fonts, `font-src 'self'` + gstatic, `img-src data:`. **No inline `<script>` and no `style=""` attributes anywhere**: use classes in `public/styles/app.css` and files in `public/js/`.
- `public/index.php`: the form page. Handles POST, renders `templates/layout.php` with `$view = templates/form.php`. On success it sets `$_SESSION['sent']` and redirects (303) to `/sent.php`; a GET of the form clears the flag.
- `public/sent.php`: "Message sent" page (`templates/sent.php`). Redirects to `/` unless `$_SESSION['sent']` is set, so it can't be opened directly. A refresh keeps showing it and sends nothing.
- `src/` (namespace `Kari\ContactForm`, PSR-4): `ContactMessage` (readonly value object: `fromInput()` trims, `validate()` uses Respect\Validation rules `blank`, `lengthLessThanOrEqual`, `email`), `Mailer` (builds subject/body/headers; transport closure defaults to `mail()`, tests inject a fake), `Csrf` (session token), `RateLimiter` (5 sends/hour per IP, file store in `sys_get_temp_dir()/contact-form-rl`, single server only).
- `src/functions.php`: global `e()` HTML escaper, autoloaded via `files`. Escape at output with `e()`, never on input.
- `public/js/theme.js`: dark/light toggle. Loaded **blocking in `<head>`** so `data-bs-theme` is set before first paint (saved choice in `localStorage`, else system preference). `public/js/alert.js` (deferred): close button on alerts. These are the page's only JS.
- `templates/layout.php` (page shell, navbar with the theme toggle) includes the inner template given in `$view`. Templates use `$form` (`ContactMessage`) and `$msg` from `public/index.php`.
- `tests/`: Pest. `tests/Unit/` has one file per `src/` class (closures with `it()`/`expect()`, datasets via `->with()`), `tests/ArchTest.php` holds architecture rules (final classes, strict types, banned functions). `tests/Pest.php` is the bootstrap. PHPStan reads Pest's extension from `phpstan.neon.dist`.

Request checks in `public/index.php` run in this order (`match(true)`): CSRF token, honeypot `website` field (bots get a fake success), validation, recipient configured, rate limit, send.

Mail safety: name goes into the Subject (CR/LF stripped, `mb_encode_mimeheader`); the visitor email is validated with Respect's `email` rule (rejects CR/LF, covered by a test) before use in `Reply-To`; `From` is a fixed address.

Styling: plain Bootstrap 5.3.9 from jsDelivr (SRI hash in `templates/layout.php`; update the hash when changing the version) plus the GTA VI-inspired Vice City theme. Load order matters: Bootstrap, `public/styles/fonts.css`, `public/styles/gta-vi-theme.css`, `public/styles/app.css`. The theme file is portable and not edited; app-specific rules, light mode (`[data-bs-theme="light"]`), animations and the font variables are overridden in `app.css`. Fonts: Google Fonts first (`Bebas Neue`, `Poppins`), self-hosted woff2 copies in `public/fonts/` under distinct family names (`... Local`) as fallback (OFL, see `public/fonts/LICENSE.md`). Animations must stay inside the `prefers-reduced-motion` handling at the end of `app.css` (the success check mark is shown, not hidden, when motion is reduced).
