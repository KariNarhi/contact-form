<?php

declare(strict_types=1);

// Csrf: token issue and check, with $_SESSION reset before each test.

use Kari\ContactForm\Csrf;

beforeEach(function () {
    $_SESSION = [];
});

it('keeps the same 64-char token within a session', function () {
    expect(Csrf::token())->toBe(Csrf::token())->toHaveLength(64);
});

it('validates only the issued token', function () {
    $token = Csrf::token();

    expect(Csrf::isValid($token))->toBeTrue()
        ->and(Csrf::isValid('wrong'))->toBeFalse()
        ->and(Csrf::isValid(''))->toBeFalse();
});

it('rejects everything when no token was issued', function () {
    expect(Csrf::isValid(''))->toBeFalse()
        ->and(Csrf::isValid('abc'))->toBeFalse();
});
