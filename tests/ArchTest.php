<?php

declare(strict_types=1);

// Rules for the whole codebase: banned functions, strict types, final classes.

arch('no debug, shell or weak-crypto functions', function () {
    expect(['dd', 'dump', 'var_dump', 'print_r', 'eval', 'exec', 'shell_exec', 'system', 'passthru', 'md5', 'sha1', 'rand', 'mt_rand'])
        ->not->toBeUsed();
});

arch('app code uses strict types', function () {
    expect('Kari\ContactForm')->toUseStrictTypes();
});

arch('app classes are final', function () {
    expect('Kari\ContactForm')->classes()->toBeFinal();
});
