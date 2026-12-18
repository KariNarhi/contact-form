<?php

declare(strict_types=1);

namespace Kari\ContactForm;

use Respect\Validation\ValidatorBuilder as v;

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
        $blank = v::blank();
        if ($blank->isValid($this->name) || $blank->isValid($this->email) || $blank->isValid($this->message)) {
            return 'Please fill all fields';
        }

        if (
            !v::lengthLessThanOrEqual(self::MAX_NAME)->isValid($this->name)
            || !v::lengthLessThanOrEqual(self::MAX_EMAIL)->isValid($this->email)
            || !v::lengthLessThanOrEqual(self::MAX_MESSAGE)->isValid($this->message)
        ) {
            return 'Input is too long';
        }

        // Also rejects CR/LF (covered by a test), so a validated email is safe in mail headers.
        if (!v::email()->isValid($this->email)) {
            return 'Please use a valid email';
        }

        return null;
    }
}
