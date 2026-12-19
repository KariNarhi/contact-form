<?php

declare(strict_types=1);

// Mailer: headers, subject and body; a fake transport captures the mail, nothing is sent.

use Kari\ContactForm\ContactMessage;
use Kari\ContactForm\Mailer;
use Kari\ContactForm\Translation;

/** @return array{to: string, subject: string, body: string, headers: array<string, string>} */
function sendCaptured(ContactMessage $message): array
{
    $sent = null;
    $mailer = new Mailer(
        'to@example.com',
        'from@example.com',
        Translation::translator(Translation::MAIL_LOCALE),
        function (string $to, string $subject, string $body, array $headers) use (&$sent): bool {
            $sent = ['to' => $to, 'subject' => $subject, 'body' => $body, 'headers' => $headers];

            return true;
        },
    );

    expect($mailer->send($message))->toBeTrue();

    return $sent ?? throw new RuntimeException('transport was not called');
}

it('sends to the recipient from a fixed address with Reply-To set to the visitor', function () {
    $sent = sendCaptured(new ContactMessage('Kari', 'v@visitor.fi', 'hi'));

    expect($sent['to'])->toBe('to@example.com')
        ->and($sent['headers']['From'])->toBe('from@example.com')
        ->and($sent['headers']['Reply-To'])->toBe('v@visitor.fi');
});

it('cannot inject headers through the name', function () {
    $sent = sendCaptured(new ContactMessage("Kari\r\nBcc: evil@x.fi", 'v@visitor.fi', 'hi'));

    expect($sent['subject'])->not->toContain("\r");
    expect($sent['subject'])->not->toContain("\n");
});

it('writes the email in the owner\'s language (Finnish), with the visitor name in the subject', function () {
    $sent = sendCaptured(new ContactMessage('Kari', 'v@visitor.fi', 'hi'));

    expect(mb_decode_mimeheader($sent['subject']))->toBe('Yhteydenotto: Kari')
        ->and($sent['body'])->toContain('<h2>Yhteydenotto</h2>')
        ->and($sent['body'])->toContain('<h4>Sähköposti</h4>');
});

it('MIME-encodes a non-ASCII subject', function () {
    $sent = sendCaptured(new ContactMessage('Närhi', 'v@visitor.fi', 'hi'));

    expect($sent['subject'])->toContain('=?UTF-8?B?');
});

it('escapes the body and keeps line breaks', function () {
    $sent = sendCaptured(new ContactMessage('<b>A</b>', 'v@visitor.fi', "<script>x</script>\nline2"));

    expect($sent['body'])
        ->not->toContain('<script>')
        ->toContain('&lt;script&gt;')
        ->toContain('<br />');
});
