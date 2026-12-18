<?php

declare(strict_types=1);

use Kari\ContactForm\ContactMessage;
use Kari\ContactForm\Csrf;
use Kari\ContactForm\Mailer;
use Kari\ContactForm\RateLimiter;

require __DIR__ . '/../vendor/autoload.php';

// .env is optional; variables exported in the shell win over it.
Dotenv\Dotenv::createUnsafeImmutable(dirname(__DIR__))->safeLoad();

// Page needs the Bootswatch stylesheet (+ its Google font and data: SVG icons) and its own /js/alert.js.
header("Content-Security-Policy: default-src 'none'; style-src https://cdn.jsdelivr.net https://fonts.googleapis.com; "
    . "font-src https://fonts.gstatic.com; img-src data:; script-src 'self'; form-action 'self'; base-uri 'none'; frame-ancestors 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
    'use_strict_mode' => true,
]);

// One-time success message set before the redirect (Post/Redirect/Get).
$msg = is_string($_SESSION['flash'] ?? null) ? $_SESSION['flash'] : '';
$msgClass = 'alert-success';
unset($_SESSION['flash']);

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
        $_SESSION['flash'] = 'Your email has been sent';
        header('Location: /', true, 303);
        exit;
    }

    $msg = $error;
    $msgClass = 'alert-danger';
}

require __DIR__ . '/../templates/layout.php';
