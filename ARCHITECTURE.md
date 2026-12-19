# Architecture

Plain PHP, no framework. This file covers the running app. Only `public/` is served; everything else is outside the docroot.

## File hierarchy

```
contact-form/
├── public/                     web docroot
│   ├── index.php               logic: form page (URL /)
│   ├── sent.php                logic: success page (URL /sent.php)
│   ├── js/
│   │   ├── theme.js            dark/light toggle
│   │   ├── alert.js            close button on alerts
│   │   └── validate.js         inline field errors before submit
│   ├── styles/
│   │   ├── fonts.css           declares the self-hosted fallback fonts
│   │   ├── gta-vi-theme.css    portable theme, not edited
│   │   └── app.css             app rules, light mode, animations
│   └── fonts/
│       ├── bebas-neue-latin-400-normal.woff2
│       ├── poppins-latin-400-normal.woff2
│       ├── poppins-latin-500-normal.woff2
│       ├── poppins-latin-600-normal.woff2
│       └── LICENSE.md
├── src/                        namespace Kari\ContactForm
│   ├── bootstrap.php           start-up for every page
│   ├── functions.php           e() escape, t() translate
│   ├── ContactMessage.php      input value object and validation
│   ├── Csrf.php                session token
│   ├── RateLimiter.php         5 sends per hour per IP, file store
│   ├── Mailer.php              builds and sends the email
│   └── Translation.php         locale choice and translator
├── templates/
│   ├── layout.php              view: page shell and navbar
│   ├── form.php                view: the form
│   └── sent.php                view: success panel
└── translations/
    ├── messages.en.json        English (default and fallback)
    └── messages.fi.json        Finnish
```

## Logic and view pairs

| URL         | Logic file         | View file            | Wrapped in             |
| ----------- | ------------------ | -------------------- | ---------------------- |
| `/`         | `public/index.php` | `templates/form.php` | `templates/layout.php` |
| `/sent.php` | `public/sent.php`  | `templates/sent.php` | `templates/layout.php` |

The logic file sets `$view` to the view file, then requires `layout.php`, which requires `$view`.

## Load order

The web server picks the entry file from the URL. Indented files are loaded by the file above them. Numbers give the order.

### Form page `/`

```
1. public/index.php
   2. src/bootstrap.php
      3. vendor/autoload.php          registers src/ classes
         4. src/functions.php         e(), t()
      5. .env                         read by phpdotenv
      6. (sends security headers, starts the session)
      7. src/Translation.php          picks the language
         8. translations/messages.en.json, messages.fi.json
   9. src/ContactMessage.php          empty on GET, built from $_POST on POST
  10. on POST only, as the checks reach them:
      src/Csrf.php ─► src/RateLimiter.php ─► src/Mailer.php
  11. templates/layout.php            not reached after a successful send (303)
      12. templates/form.php
          uses src/Csrf.php (token) and ContactMessage::MAX_* limits
```

`src/` classes are loaded automatically the first time they are used.

### Success page `/sent.php`

```
1. public/sent.php
   2. src/bootstrap.php               same steps as above
   3. session flag missing?           303 to /, nothing else loads
   4. templates/layout.php
      5. templates/sent.php
```

### In the browser

The HTML from `layout.php` then makes the browser load these, in this order:

```
1. js/theme.js                 blocking: sets the theme before first paint
2. js/alert.js                 deferred: acts on .alert in form.php
3. js/validate.js              deferred: acts on the <form> in form.php
4. Google Fonts CSS            external
5. Bootstrap CSS               external (jsDelivr)
6. styles/fonts.css
      fonts/*.woff2            only if the Google fonts are unavailable
7. styles/gta-vi-theme.css
8. styles/app.css              last, so it overrides the others
```

Deferred scripts run after the page is parsed.

## Request flow

```
GET /  ─► index.php ─► layout.php ─► form.php

POST / ─► index.php
          ContactMessage::fromInput($_POST)
          1. CSRF token valid?          no  ─► alert
          2. honeypot "website" empty?  no  ─► fake success (bot)
          3. fields valid?              no  ─► errors under fields
          4. recipient configured?      no  ─► alert
          5. under the rate limit?      no  ─► alert
          6. Mailer::send()             fail ─► alert
             │ success
             ▼
          $_SESSION['sent'] = true ─► 303 ─► sent.php ─► layout.php ─► templates/sent.php
```

- A failure renders the form again with the typed values kept.
- The redirect (Post/Redirect/Get) means a refresh never re-sends the mail.
- `sent.php` redirects to `/` unless the session flag is set. A GET of `/` clears the flag.

## Data handed to the templates

| Variable       | Set in      | Used in      | Content                        |
| -------------- | ----------- | ------------ | ------------------------------ |
| `$view`        | entry point | `layout.php` | inner template path            |
| `$form`        | `index.php` | `form.php`   | `ContactMessage`, typed values |
| `$msg`         | `index.php` | `form.php`   | top alert text                 |
| `$fieldErrors` | `index.php` | `form.php`   | field => translated error      |

## Translations

- Visitor language: `?lang=`, then the session, then `Accept-Language`, then English.
- The email to the owner is always Finnish (`Translation::MAIL_LOCALE`).
- Domain code returns keys such as `error.required`; `index.php` translates them.
- Add every new key to both JSON files. `tests/Unit/TranslationTest.php` enforces this.

## Security

- CSP allows no inline scripts or styles.
- CSRF token, honeypot and rate limit guard the POST.
- Input is stored raw and escaped with `e()` at output.
- Mail: CR/LF is stripped from the name in the subject, the visitor email is validated before use in `Reply-To`, and `From` is fixed.

## Browser scripts

The form works without JavaScript. `validate.js` reads its texts from `data-msg-*` attributes on the `<form>`; the server validates again. `theme.js` stores the theme in `localStorage`.

## Tooling (not loaded by the app)

### composer.json fields

JSON allows no comments, so they are explained here.

| Field                                               | Meaning                                                                                                                                                       |
| --------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `name`, `description`, `type`, `license`, `authors` | Package metadata. `type: project` means an app, not a library.                                                                                                |
| `require.php`, `require.ext-mbstring`               | PHP 8.5+ with multibyte string support.                                                                                                                       |
| `require.respect/validation`                        | Form validation rules in `ContactMessage`.                                                                                                                    |
| `require.symfony/translation`                       | English and Finnish texts.                                                                                                                                    |
| `require.vlucas/phpdotenv`                          | Loads `.env`.                                                                                                                                                 |
| `require-dev`                                       | Development only: PHP-CS-Fixer (style), Pest (tests), PHPStan (static analysis).                                                                              |
| `autoload.psr-4`                                    | `Kari\ContactForm\` classes load from `src/`.                                                                                                                 |
| `autoload.files`                                    | Always loads `src/functions.php` (`e()`, `t()`).                                                                                                              |
| `config.process-timeout`                            | `0`: Composer does not stop long-running scripts such as `serve`.                                                                                             |
| `config.sort-packages`                              | Keeps package lists alphabetical.                                                                                                                             |
| `config.allow-plugins`                              | Lets Pest's Composer plugin run.                                                                                                                              |
| `scripts`                                           | `serve`, `serve:mail`: dev server (the latter sends to Mailpit). `lint`, `test`, `analyse`, `cs`, `cs:fix`: single tools. `check`: validate, then all checks. |
| `scripts-descriptions`                              | Help texts shown by `composer list`.                                                                                                                          |

### Tests

`composer check` runs validate, lint, code style, PHPStan and Pest.
