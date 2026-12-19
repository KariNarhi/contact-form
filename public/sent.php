<?php

declare(strict_types=1);

// Success page (URL /sent.php), reached by the 303 redirect from index.php.
require __DIR__ . '/../src/bootstrap.php';

// Only reachable right after a send, so the page can't be opened directly to show a fake success.
if (($_SESSION['sent'] ?? false) !== true) {
    header('Location: /', true, 303);
    exit;
}

// Same shell as the form page, different inner template.
$view = __DIR__ . '/../templates/sent.php';
require __DIR__ . '/../templates/layout.php';
