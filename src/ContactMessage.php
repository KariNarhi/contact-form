<?php

declare(strict_types=1);

namespace Kari\ContactForm;

final readonly class ContactMessage
{
    public const MAX_NAME = 100;
    public const MAX_EMAIL = 254;
    public const MAX_MESSAGE = 5000;

    public function __construct(
        public string $name,
        public string $email,
        public string $message,
    ) {}

    /** @param array<mixed> $post raw request data, values are kept unescaped */
    public static function fromInput(array $post): self
    {
        $get = static fn(string $key): string => is_string($post[$key] ?? null) ? trim($post[$key]) : '';

        return new self($get('name'), $get('email'), $get('message'));
    }

    /** @return string|null error message, or null when valid */
    public function validate(): ?string
    {
        if ($this->name === '' || $this->email === '' || $this->message === '') {
            return 'Please fill all fields';
        }

        if (
            mb_strlen($this->name) > self::MAX_NAME
            || mb_strlen($this->email) > self::MAX_EMAIL
            || mb_strlen($this->message) > self::MAX_MESSAGE
        ) {
            return 'Input is too long';
        }

        // Also rejects CR/LF, so a validated email is safe in mail headers.
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL) === false) {
            return 'Please use a valid email';
        }

        return null;
    }
}
