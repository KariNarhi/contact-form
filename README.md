# contact-form

Simple contact form made with PHP. A visitor fills in name, email and message, and the app emails it to a configured recipient.

Based on the [PHP Front To Back [Part 15] - PHP Contact Form](https://www.youtube.com/watch?v=tJ5eUgOxITE&list=PLillGF-Rfqbap2IB6ZS4BBBcYPagAjpjn&index=15) by Traversy Media.

## Features

- Sends the message as an HTML email with PHP's `mail()`. The visitor's address is set as `Reply-To`, and `From` is a fixed address.
- Finnish and English. The language follows the browser (Finnish for Finnish browsers, English for everything else); the FI | EN switch in the navbar overrides it and is remembered for the session. The email you receive is always in Finnish.
- Validation: all fields required, length limits (name 100, email 254, message 5000 characters), valid email. Errors appear under the field in the page's own style, in the visitor's language, instead of the browser's native bubbles. The browser checks first (no request is sent); the server checks again and shows the same messages, so the form also works without JavaScript.
- Abuse protection: session CSRF token, hidden honeypot field, and a limit of 5 sends per hour per IP.
- After a successful send the visitor lands on a separate "Message sent" page with a button back to the form (Post/Redirect/Get, so a refresh never sends the mail again). Error messages stay on the form and can be closed.
- GTA VI-inspired "Vice City" look with a dark/light toggle (remembered in the browser), subtle animations that are switched off for visitors who prefer reduced motion, and Bebas Neue/Poppins fonts with a self-hosted fallback if Google Fonts is unreachable.
- Security headers (CSP, `nosniff`, `Referrer-Policy`) and escaped output.
- Limitations: no persistence (messages are only emailed), and the rate limiter uses local files, so it only works on a single server.

## Tech stack

- [PHP](https://www.php.net/) 8.5+ with `mbstring`
- [Bootstrap](https://getbootstrap.com/) 5.3.9 from jsDelivr with an SRI hash, with the Vice City theme in `public/styles/`
- [Bebas Neue](https://fonts.google.com/specimen/Bebas+Neue) and [Poppins](https://fonts.google.com/specimen/Poppins) (SIL Open Font License), from Google Fonts with local copies in `public/fonts/`
- [Symfony Translation](https://symfony.com/doc/current/translation.html) 8 for the translations (JSON files in `translations/`)
- [Respect\Validation](https://respect-validation.readthedocs.io/) 3 for form validation
- [phpdotenv](https://github.com/vlucas/phpdotenv) 5 for `.env` configuration
- [Composer](https://getcomposer.org/) for autoloading and scripts
- Dev tools: [Pest](https://pestphp.com/) 5 (on PHPUnit 13), [PHPStan](https://phpstan.org/) 2 (level 8), [PHP CS Fixer](https://cs.symfony.com/) 3 (PER-CS)

## Getting started

Requirements: PHP 8.5+ with `mbstring`, Composer, and a working `sendmail`/MTA for real mail delivery (or Mailpit for local testing, see below).

```
composer install
cp .env.example .env     # then set CONTACT_TO_EMAIL
composer serve
```

Open <http://localhost:8000>.

### Local mail testing with Mailpit

[Mailpit](https://mailpit.axllent.org/) catches the mail so nothing is really sent:

```
brew services start mailpit    # SMTP on :1025, UI on :8025
composer serve:mail
```

Submit the form, then read the message at <http://localhost:8025>.

## Scripts

| Command               | Description                                          |
| --------------------- | ---------------------------------------------------- |
| `composer serve`      | Dev server on `localhost:8000`, docroot `public/`    |
| `composer serve:mail` | Dev server with mail sent to Mailpit                 |
| `composer test`       | Run Pest                                             |
| `composer analyse`    | Run PHPStan                                          |
| `composer cs`         | Check coding style (dry run)                         |
| `composer cs:fix`     | Fix coding style                                     |
| `composer lint`       | Syntax-check all PHP files                           |
| `composer check`      | Validate `composer.json`, lint, cs, analyse and test |

## Project structure

See [ARCHITECTURE.md](ARCHITECTURE.md) for the full file tree and request flow.

```
public/index.php      Form page: POST handling, then redirect to sent.php on success
public/sent.php       "Message sent" page (only reachable right after a send)
public/styles/        gta-vi-theme.css (portable theme, not edited), app.css (app styles, dark/light, animations), fonts.css
public/fonts/         Self-hosted fallback fonts (woff2) and their license
public/js/            theme.js (dark/light toggle), alert.js (close button on alerts), validate.js (inline field messages)
src/bootstrap.php     Shared start-up: autoload, .env, security headers, session
src/                  Kari\ContactForm classes: ContactMessage, Mailer, Csrf, RateLimiter
src/Translation.php   Language detection and the translator (symfony/translation)
src/functions.php     e() HTML escape helper and t() translate helper
translations/         messages.en.json, messages.fi.json (all visitor-facing text and the email text)
templates/            layout.php (page shell, language switch), form.php, sent.php
tests/Unit/           Pest tests, one file per src/ class
tests/ArchTest.php    Architecture rules
```

Only `public/` is served. `public/index.php` builds a `ContactMessage` from the POST data, runs the checks in order (CSRF, honeypot, field validation, recipient configured, rate limit), sends it with `Mailer`, then redirects to `public/sent.php`.

## Languages

Texts live in `translations/messages.<code>.json` (flat keys, `%name%` placeholders). To add a language, for example Swedish:

1. Copy `translations/messages.en.json` to `translations/messages.sv.json` and translate the values.
2. Add `'sv'` to `Translation::SUPPORTED` in `src/Translation.php`.
3. Add `'sv' => 'Svenska'` to `$languages` in `templates/layout.php`.

`composer test` fails if a language has different keys than English, or if the code uses a key that is missing.

## Testing

```
composer test                                    # all tests
vendor/bin/pest --filter "part of test name"     # a single test
```

39 tests, 75 assertions (last run: all passing). Covered:

- `ContactMessage`: trimming, per-field errors (required, whitespace-only, length limits in characters, email validation including CR/LF).
- `Csrf`: stable token per session, valid and invalid tokens, empty-token bypass.
- `RateLimiter`: block after the maximum, independent keys, expired hits dropped.
- `Mailer`: headers, header-injection-safe subject, MIME-encoded subject, escaped body, Finnish email text.
- `Translation`: English and Finnish files have the same keys, every key used in the code exists, Accept-Language parsing, language resolution order, placeholders and the English fallback.
- Architecture: app classes are `final` and use strict types, no debug, shell or weak-crypto functions.

## Environment variables

Set in `.env` (copy `.env.example`). Variables exported in the shell take precedence over `.env`.

| Variable             | Required | Description                                                  |
| -------------------- | -------- | ------------------------------------------------------------ |
| `CONTACT_TO_EMAIL`   | Yes      | Recipient. If unset, the form shows "Mail is not configured" |
| `CONTACT_FROM_EMAIL` | No       | `From:` address. Defaults to the recipient                   |

## License

[MIT](LICENSE)
