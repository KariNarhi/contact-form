<?php

declare(strict_types=1);

use Kari\ContactForm\ContactMessage;
use Kari\ContactForm\Csrf;
use Kari\ContactForm\Mailer;
use Kari\ContactForm\RateLimiter;
use Kari\ContactForm\Translation;

require __DIR__ . '/../src/bootstrap.php';

$msg = '';
$fieldErrors = [];
$form = new ContactMessage('', '', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = ContactMessage::fromInput($_POST);
    $errors = $form->errors();
    $to = getenv('CONTACT_TO_EMAIL') ?: '';
    $csrf = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    $honeypot = is_string($_POST['website'] ?? null) && $_POST['website'] !== '';

    $error = match (true) {
        !Csrf::isValid($csrf) => 'error.csrf',
        $honeypot => null, // bot: fake success so it learns nothing
        $errors !== [] => 'fields', // shown under the fields, not as a top alert
        $to === '' => 'error.not_configured',
        (new RateLimiter(sys_get_temp_dir() . '/contact-form-rl'))->tooMany($_SERVER['REMOTE_ADDR'] ?? '')
            => 'error.rate_limit',
        !(new Mailer($to, getenv('CONTACT_FROM_EMAIL') ?: $to, Translation::translator(Translation::MAIL_LOCALE)))->send($form) => 'error.send_failed',
        default => null,
    };

    if ($error === null) {
        // Post/Redirect/Get: the success page is its own URL, so a refresh cannot re-send the mail.
        $_SESSION['sent'] = true;
        header('Location: /sent.php', true, 303);
        exit;
    }

    if ($error === 'fields') {
        $fieldErrors = array_map(static fn(string $key): string => t($key), $errors);
    } else {
        $msg = t($error);
    }
} else {
    unset($_SESSION['sent']); // opening the form again resets the success page
}

$view = __DIR__ . '/../templates/form.php';
require __DIR__ . '/../templates/layout.php';
