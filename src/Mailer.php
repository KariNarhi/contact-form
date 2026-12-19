<?php

declare(strict_types=1);

namespace Kari\ContactForm;

use Symfony\Contracts\Translation\TranslatorInterface;

/** Turns a validated ContactMessage into an HTML email to the site owner. */
final class Mailer
{
    /** @var \Closure(string, string, string, array<string, string>): bool */
    private readonly \Closure $transport;

    /** @param (\Closure(string, string, string, array<string, string>): bool)|null $transport defaults to mail() */
    public function __construct(
        private readonly string $to,
        private readonly string $from,
        private readonly TranslatorInterface $translator,
        ?\Closure $transport = null,
    ) {
        $this->transport = $transport ?? mail(...);
    }

    /** Builds subject, body and headers; returns what the transport reports. */
    public function send(ContactMessage $contact): bool
    {
        // Name goes into the Subject header: strip CR/LF to prevent header injection.
        $name = str_replace(["\r", "\n"], ' ', $contact->name);
        $subject = mb_encode_mimeheader($this->translator->trans('mail.subject', ['%name%' => $name]), 'UTF-8', 'B');

        // Visitor input is escaped here, at output, not when it is read.
        $body = '<h2>' . e($this->translator->trans('mail.heading')) . '</h2>'
            . '<h4>' . e($this->translator->trans('mail.name')) . '</h4><p>' . e($contact->name) . '</p>'
            . '<h4>' . e($this->translator->trans('mail.email')) . '</h4><p>' . e($contact->email) . '</p>'
            . '<h4>' . e($this->translator->trans('mail.message')) . '</h4><p>' . nl2br(e($contact->message)) . '</p>';

        // Fixed From address; visitor's address as Reply-To (a spoofed From fails SPF/DMARC).
        $headers = [
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/html; charset=UTF-8',
            'From' => $this->from,
            'Reply-To' => $contact->email,
        ];

        return ($this->transport)($this->to, $subject, $body, $headers);
    }
}
