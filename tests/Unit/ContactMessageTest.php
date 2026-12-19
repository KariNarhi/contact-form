<?php

declare(strict_types=1);

// ContactMessage: input trimming and per-field validation errors.

use Kari\ContactForm\ContactMessage;

it('trims input and ignores non-string values', function () {
    $m = ContactMessage::fromInput(['name' => '  A ', 'email' => ['x'], 'message' => " m\n"]);

    expect($m->name)->toBe('A')
        ->and($m->email)->toBe('')
        ->and($m->message)->toBe('m');
});

it('accepts a valid message', function () {
    expect((new ContactMessage('A', 'a@b.fi', 'hi'))->errors())->toBe([]);
});

it('accepts name and message exactly at the length limits (counted in characters)', function () {
    $m = new ContactMessage(str_repeat('ä', ContactMessage::MAX_NAME), 'a@b.fi', str_repeat('m', ContactMessage::MAX_MESSAGE));

    expect($m->errors())->toBe([]);
});

it('reports the error per field', function (ContactMessage $message, array $errors) {
    expect($message->errors())->toBe($errors);
})->with([
    'empty name' => [fn() => new ContactMessage('', 'a@b.fi', 'm'), ['name' => 'error.required']],
    'empty message' => [fn() => new ContactMessage('A', 'a@b.fi', ''), ['message' => 'error.required']],
    'bad email' => [fn() => new ContactMessage('A', 'nope', 'm'), ['email' => 'error.invalid_email']],
    'email with CRLF' => [fn() => new ContactMessage('A', "a@b.fi\r\nBcc: x@y.z", 'm'), ['email' => 'error.invalid_email']],
    'whitespace only' => [fn() => ContactMessage::fromInput(['name' => '   ', 'email' => 'a@b.fi', 'message' => 'm']), ['name' => 'error.required']],
    'name too long' => [fn() => new ContactMessage(str_repeat('a', 101), 'a@b.fi', 'm'), ['name' => 'error.too_long']],
    'message too long' => [fn() => new ContactMessage('A', 'a@b.fi', str_repeat('m', 5001)), ['message' => 'error.too_long']],
    'empty email is "required", not "invalid"' => [fn() => new ContactMessage('A', '', 'm'), ['email' => 'error.required']],
    'everything empty' => [fn() => new ContactMessage('', '', ''), ['name' => 'error.required', 'email' => 'error.required', 'message' => 'error.required']],
    'several problems at once' => [fn() => new ContactMessage('', 'nope', str_repeat('m', 5001)), ['name' => 'error.required', 'email' => 'error.invalid_email', 'message' => 'error.too_long']],
]);
