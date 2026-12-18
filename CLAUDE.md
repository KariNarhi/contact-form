# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Overview

Small PHP contact form, based on a Traversy Media tutorial. Requires PHP >= 8.4 (Pest 5 / PHPUnit 13) and ext-mbstring. No framework.

## Commands

```
composer install
CONTACT_TO_EMAIL=you@example.com composer serve   # php -S localhost:8000 -t public
composer check     # validate + lint + cs + analyse + test (run before finishing a change)
composer test      # Pest; single test: vendor/bin/pest --filter "part of test name"
composer analyse   # PHPStan level 8
composer cs        # PHP-CS-Fixer (PER-CS) dry run; composer cs:fix applies
composer lint      # php -l on all PHP files
```

- `CONTACT_TO_EMAIL` (required): recipient. If unset, the form shows "Mail is not configured".
- `CONTACT_FROM_EMAIL` (optional): `From:` address; defaults to the recipient.
- `mail()` needs a working local MTA/sendmail, otherwise the form shows "Your email was not sent". For local testing without sending: `php -d sendmail_path=/usr/bin/true -S localhost:8000 -t public`.
- `.php-cs-fixer.dist.php` allows unsupported PHP versions because php-cs-fixer lags the newest PHP.

## Architecture

Only `public/` is the web docroot; `src/`, `templates/`, `vendor/` are outside it.

- `public/index.php`: entry point. Sets security headers (CSP allows only jsDelivr CSS, Google Fonts and `data:` images, which Bootswatch Cosmo needs), starts the session, handles POST, renders `templates/layout.php`. Success uses Post/Redirect/Get with a one-time `$_SESSION['flash']`, so a refresh cannot re-send mail.
- `src/` (namespace `Kari\ContactForm`, PSR-4): `ContactMessage` (readonly value object: `fromInput()` trims, `validate()` checks required/length/email), `Mailer` (builds subject/body/headers; transport closure defaults to `mail()`, tests inject a fake), `Csrf` (session token), `RateLimiter` (5 sends/hour per IP, file store in `sys_get_temp_dir()/contact-form-rl`, single server only).
- `src/functions.php`: global `e()` HTML escaper, autoloaded via `files`. Escape at output with `e()`, never on input.
- `templates/layout.php` (page shell) includes `templates/form.php` (alert + form). Templates use `$form` (`ContactMessage`), `$msg`, `$msgClass` from `public/index.php`.
- `tests/`: Pest. `tests/Unit/` has one file per `src/` class (closures with `it()`/`expect()`, datasets via `->with()`), `tests/ArchTest.php` holds architecture rules (final classes, strict types, banned functions). `tests/Pest.php` is the bootstrap. PHPStan reads Pest's extension from `phpstan.neon.dist`.

Request checks in `public/index.php` run in this order (`match(true)`): CSRF token, honeypot `website` field (bots get a fake success), validation, recipient configured, rate limit, send.

Mail safety: name goes into the Subject (CR/LF stripped, `mb_encode_mimeheader`); the visitor email is validated with `FILTER_VALIDATE_EMAIL` (rejects CR/LF) before use in `Reply-To`; `From` is a fixed address.

Styling: Bootswatch Cosmo 5.3.8 from jsDelivr, with an SRI hash in `templates/layout.php`. Update the hash when changing the version.
