<?php

declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

// Only reachable right after a send, so the page can't be opened directly to show a fake success.
if (($_SESSION['sent'] ?? false) !== true) {
    header('Location: /', true, 303);
    exit;
}

$view = __DIR__ . '/../templates/sent.php';
require __DIR__ . '/../templates/layout.php';
