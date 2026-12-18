<?php

declare(strict_types=1);

use Kari\ContactForm\ContactMessage;
use Kari\ContactForm\Csrf;
use Kari\ContactForm\Mailer;
use Kari\ContactForm\RateLimiter;

require __DIR__ . '/../src/bootstrap.php';

$msg = '';
$form = new ContactMessage('', '', '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $form = ContactMessage::fromInput($_POST);
    $invalid = $form->validate();
    $to = getenv('CONTACT_TO_EMAIL') ?: '';
    $csrf = is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '';
    $honeypot = is_string($_POST['website'] ?? null) && $_POST['website'] !== '';

    $error = match (true) {
        !Csrf::isValid($csrf) => 'Session expired, please try again',
        $honeypot => null, // bot: fake success so it learns nothing
        $invalid !== null => $invalid,
        $to === '' => 'Mail is not configured (set CONTACT_TO_EMAIL)',
        (new RateLimiter(sys_get_temp_dir() . '/contact-form-rl'))->tooMany($_SERVER['REMOTE_ADDR'] ?? '')
            => 'Too many messages, try again later',
        !(new Mailer($to, getenv('CONTACT_FROM_EMAIL') ?: $to))->send($form) => 'Your email was not sent',
        default => null,
    };

    if ($error === null) {
        // Post/Redirect/Get: the success page is its own URL, so a refresh cannot re-send the mail.
        $_SESSION['sent'] = true;
        header('Location: /sent.php', true, 303);
        exit;
    }

    $msg = $error;
} else {
    unset($_SESSION['sent']); // opening the form again resets the success page
}

$view = __DIR__ . '/../templates/form.php';
require __DIR__ . '/../templates/layout.php';
