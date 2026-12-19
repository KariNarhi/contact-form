<?php

declare(strict_types=1);

// Translation: language file parity, keys used in code, locale resolution.

use Kari\ContactForm\Translation;

/** @return array<mixed> */
function translationFile(string $locale): array
{
    $data = json_decode((string) file_get_contents(dirname(__DIR__, 2) . "/translations/messages.$locale.json"), true, flags: JSON_THROW_ON_ERROR);

    return is_array($data) ? $data : throw new RuntimeException("messages.$locale.json is not a JSON object");
}

it('has the same keys in every language and no empty texts', function () {
    $reference = array_keys(translationFile('en'));

    foreach (Translation::SUPPORTED as $locale) {
        $file = translationFile($locale);
        expect(array_keys($file))->toEqualCanonicalizing($reference);
        expect(array_filter($file, static fn($text) => !is_string($text) || trim($text) === ''))->toBeEmpty();
    }
});

it('defines every key used in the code and templates', function () {
    $root = dirname(__DIR__, 2);
    $used = [];
    foreach (['src', 'templates', 'public'] as $dir) {
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$dir", FilesystemIterator::SKIP_DOTS)) as $file) {
            if (!str_ends_with((string) $file, '.php')) {
                continue;
            }
            $code = (string) file_get_contents((string) $file);
            // t('key'), trans('key') and keys returned/matched as 'error.xxx'
            preg_match_all("/(?:\\bt\\(|trans\\()\\s*'([a-z_]+\\.[a-z_]+)'|'(error\\.[a-z_]+)'/", $code, $m);
            $used = [...$used, ...array_filter([...$m[1], ...$m[2]])];
        }
    }
    $used = array_unique($used);

    expect($used)->not->toBeEmpty();
    expect(array_diff($used, array_keys(translationFile('en'))))->toBeEmpty();
});

it('picks the best supported language from Accept-Language', function (string $header, ?string $expected) {
    expect(Translation::fromAcceptLanguage($header))->toBe($expected);
})->with([
    'finnish first' => ['fi-FI,fi;q=0.9,en;q=0.8', 'fi'],
    'english first' => ['en-US,en;q=0.9,fi;q=0.8', 'en'],
    'first supported by q' => ['de,fi;q=0.5', 'fi'],
    'unsupported only' => ['sv,de;q=0.8', null],
    'wildcard' => ['*', null],
    'empty' => ['', null],
    'garbage' => [';;;,,q=,fi;q=abc', 'fi'],
    'q=0 is skipped' => ['fi;q=0, en', 'en'],
    'case and spaces' => ['  FI-fi  ;  q=0.7 ', 'fi'],
]);

it('resolves explicit choice, then saved choice, then browser, then English', function () {
    expect(Translation::resolve('fi', 'en', 'en'))->toBe('fi')
        ->and(Translation::resolve(null, 'fi', 'en'))->toBe('fi')
        ->and(Translation::resolve(null, null, 'fi-FI,fi;q=0.9'))->toBe('fi')
        ->and(Translation::resolve(null, null, 'sv'))->toBe('en')
        ->and(Translation::resolve(null, null, ''))->toBe('en')
        ->and(Translation::resolve('de', ['x'], 'sv'))->toBe('en');
});

it('translates per locale, replaces placeholders and falls back to English', function () {
    $fi = Translation::translator('fi');
    $en = Translation::translator('en');

    expect($fi->trans('form.heading'))->toBe('Ota yhteyttä')
        ->and($en->trans('form.heading'))->toBe('Get in touch')
        ->and($en->trans('mail.subject', ['%name%' => 'Kari']))->toBe('Contact Request From Kari')
        ->and(Translation::translator('sv')->trans('form.heading'))->toBe('Get in touch');
});
