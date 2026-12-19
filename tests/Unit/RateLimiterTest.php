<?php

declare(strict_types=1);

// RateLimiter: limit and expiry, using a throwaway directory under the system temp dir.

use Kari\ContactForm\RateLimiter;

function rateLimiterDir(): string
{
    return sys_get_temp_dir() . '/contact-form-test-rl';
}

function cleanRateLimiterDir(): void
{
    foreach (glob(rateLimiterDir() . '/*') ?: [] as $file) {
        unlink($file);
    }
    if (is_dir(rateLimiterDir())) {
        rmdir(rateLimiterDir());
    }
}

beforeEach(fn() => cleanRateLimiterDir());
afterEach(fn() => cleanRateLimiterDir());

it('blocks after the maximum and tracks keys independently', function () {
    $limiter = new RateLimiter(rateLimiterDir(), max: 3);

    foreach (range(1, 3) as $_) {
        expect($limiter->tooMany('1.2.3.4'))->toBeFalse();
    }

    expect($limiter->tooMany('1.2.3.4'))->toBeTrue()
        ->and($limiter->tooMany('5.6.7.8'))->toBeFalse();
});

it('drops expired hits', function () {
    $limiter = new RateLimiter(rateLimiterDir(), max: 1, window: 60);
    expect($limiter->tooMany('k'))->toBeFalse()
        ->and($limiter->tooMany('k'))->toBeTrue();

    file_put_contents(rateLimiterDir() . '/' . hash('sha256', 'k'), json_encode([time() - 120]));

    expect($limiter->tooMany('k'))->toBeFalse();
});
