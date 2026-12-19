<?php /* "Message sent" panel, included by layout.php for public/sent.php. */ ?>
<section class="app-panel text-center app-success">
    <svg class="app-check" viewBox="0 0 52 52" width="96" height="96" aria-hidden="true" focusable="false">
        <circle class="app-check-circle" cx="26" cy="26" r="24" fill="none" />
        <path class="app-check-tick" fill="none" d="M14 27l8 8 16-17" />
    </svg>
    <h1 class="app-title mb-2 app-rise app-rise-2"><?= e(t('sent.title')) ?></h1>
    <p class="lead mb-4 app-rise app-rise-3" role="status"><?= e(t('sent.text')) ?></p>
    <a href="/" class="btn btn-suggest app-rise app-rise-4"><?= e(t('sent.back')) ?></a>
</section>
