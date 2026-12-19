<?php

declare(strict_types=1);

namespace Kari\ContactForm;

use Symfony\Component\Translation\Loader\JsonFileLoader;
use Symfony\Component\Translation\Translator;

/** Locale resolution and the request-wide translator. Texts live in translations/messages.<locale>.json. */
final class Translation
{
    public const array SUPPORTED = ['en', 'fi'];
    public const string DEFAULT = 'en';
    /** The recipient reads the email, so it is always in the owner's language, whatever the visitor uses. */
    public const string MAIL_LOCALE = 'fi';

    private static ?Translator $current = null;
    private static string $locale = self::DEFAULT;

    /** A key missing in one language falls back to English instead of showing the raw key. */
    public static function translator(string $locale): Translator
    {
        $translator = new Translator($locale);
        $translator->setFallbackLocales([self::DEFAULT]);
        $translator->addLoader('json', new JsonFileLoader());
        foreach (self::SUPPORTED as $code) {
            $translator->addResource('json', dirname(__DIR__) . "/translations/messages.$code.json", $code);
        }

        return $translator;
    }

    /** Called once by bootstrap.php with the resolved locale. */
    public static function init(string $locale): void
    {
        self::$locale = $locale;
        self::$current = self::translator($locale);
    }

    /** Current request locale, used for the html lang attribute and headers. */
    public static function locale(): string
    {
        return self::$locale;
    }

    // Reached through the global t() helper in functions.php.
    /** @param array<string, string> $params */
    public static function trans(string $id, array $params = []): string
    {
        self::$current ??= self::translator(self::$locale);

        return self::$current->trans($id, $params);
    }

    /** Order: explicit ?lang, saved session choice, browser (Accept-Language), default. */
    public static function resolve(mixed $requested, mixed $saved, string $acceptLanguage): string
    {
        foreach ([$requested, $saved] as $candidate) {
            if (is_string($candidate) && in_array($candidate, self::SUPPORTED, true)) {
                return $candidate;
            }
        }

        return self::fromAcceptLanguage($acceptLanguage) ?? self::DEFAULT;
    }

    /** Best supported language of an Accept-Language header (by q value, then order), or null. */
    public static function fromAcceptLanguage(string $header): ?string
    {
        $candidates = [];
        foreach (explode(',', substr($header, 0, 500)) as $position => $part) {
            $bits = explode(';', $part);
            $language = explode('-', strtolower(trim($bits[0])))[0];
            $q = 1.0;
            foreach (array_slice($bits, 1) as $param) {
                if (preg_match('/^\s*q\s*=\s*(\d(?:\.\d{0,3})?)\s*$/i', $param, $m) === 1) {
                    $q = (float) $m[1];
                }
            }
            if ($q > 0 && in_array($language, self::SUPPORTED, true)) {
                $candidates[] = [$q, $position, $language];
            }
        }
        usort($candidates, static fn(array $a, array $b): int => [$b[0], $a[1]] <=> [$a[0], $b[1]]);

        return $candidates[0][2] ?? null;
    }
}
