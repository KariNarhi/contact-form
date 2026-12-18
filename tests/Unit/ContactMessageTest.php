<?php

declare(strict_types=1);

use Kari\ContactForm\ContactMessage;

it('trims input and ignores non-string values', function () {
    $m = ContactMessage::fromInput(['name' => '  A ', 'email' => ['x'], 'message' => " m\n"]);

    expect($m->name)->toBe('A')
        ->and($m->email)->toBe('')
        ->and($m->message)->toBe('m');
});

it('accepts a valid message', function () {
    expect((new ContactMessage('A', 'a@b.fi', 'hi'))->validate())->toBeNull();
});

it('accepts name and message exactly at the length limits (counted in characters)', function () {
    $m = new ContactMessage(str_repeat('ä', ContactMessage::MAX_NAME), 'a@b.fi', str_repeat('m', ContactMessage::MAX_MESSAGE));

    expect($m->validate())->toBeNull();
});

it('rejects invalid messages', function (ContactMessage $message, string $error) {
    expect($message->validate())->toBe($error);
})->with([
    'empty name' => [fn() => new ContactMessage('', 'a@b.fi', 'm'), 'Please fill all fields'],
    'empty message' => [fn() => new ContactMessage('A', 'a@b.fi', ''), 'Please fill all fields'],
    'bad email' => [fn() => new ContactMessage('A', 'nope', 'm'), 'Please use a valid email'],
    'email with CRLF' => [fn() => new ContactMessage('A', "a@b.fi\r\nBcc: x@y.z", 'm'), 'Please use a valid email'],
    'whitespace only' => [fn() => ContactMessage::fromInput(['name' => '   ', 'email' => 'a@b.fi', 'message' => 'm']), 'Please fill all fields'],
    'name too long' => [fn() => new ContactMessage(str_repeat('a', 101), 'a@b.fi', 'm'), 'Input is too long'],
    'message too long' => [fn() => new ContactMessage('A', 'a@b.fi', str_repeat('m', 5001)), 'Input is too long'],
]);
