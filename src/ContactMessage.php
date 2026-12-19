<?php

declare(strict_types=1);

namespace Kari\ContactForm;

use Respect\Validation\ValidatorBuilder as v;

/** One submitted form: built from POST by index.php, validated here, sent by Mailer. */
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

    /**
     * @return array<string, string> field name => translation key (error.*); empty when valid
     */
    public function errors(): array
    {
        $fields = [
            'name' => [$this->name, self::MAX_NAME],
            'email' => [$this->email, self::MAX_EMAIL],
            'message' => [$this->message, self::MAX_MESSAGE],
        ];

        $errors = [];
        foreach ($fields as $field => [$value, $max]) {
            if (v::blank()->isValid($value)) {
                $errors[$field] = 'error.required';
            } elseif (!v::lengthLessThanOrEqual($max)->isValid($value)) {
                $errors[$field] = 'error.too_long';
            } elseif ($field === 'email' && !v::email()->isValid($value)) {
                // Also rejects CR/LF (covered by a test), so a validated email is safe in mail headers.
                $errors[$field] = 'error.invalid_email';
            }
        }

        return $errors;
    }
}
