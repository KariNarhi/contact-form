<?php

declare(strict_types=1);

// Code style (composer cs / cs:fix): PER-CS on src, public and tests.
// Finder: which directories are checked (templates/ is not included).
$finder = (new PhpCsFixer\Finder())->in([__DIR__ . '/src', __DIR__ . '/public', __DIR__ . '/tests']);

return (new PhpCsFixer\Config())
    // Allow rules that can change behavior; declare_strict_types is one.
    ->setRiskyAllowed(true)
    // php-cs-fixer lags the newest PHP; drop this once it supports 8.6.
    ->setUnsupportedPhpVersionAllowed(true)
    // @PER-CS: the PHP community coding style.
    // declare_strict_types: every file must start with declare(strict_types=1).
    ->setRules([
        '@PER-CS' => true,
        'declare_strict_types' => true,
    ])
    // Use the directory list defined above.
    ->setFinder($finder);
