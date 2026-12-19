<?php
// Page shell shared by index.php and sent.php; the caller sets $view to the inner template.
// CSS order matters: Bootstrap, fonts, theme, app overrides.
use Kari\ContactForm\Translation;

$locale = Translation::locale();
$languages = ['fi' => 'Suomi', 'en' => 'English']; // native names, shown in every language
?>
<!DOCTYPE html>
<html lang="<?= e($locale) ?>" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3b146b">
    <title><?= e(t('site.title')) ?></title>
    <link rel="icon" href="data:,">
    <!-- Blocking on purpose: sets the saved theme before first paint, so there is no flash. -->
    <script src="/js/theme.js"></script>
    <script src="/js/alert.js" defer></script>
    <script src="/js/validate.js" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Poppins:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous">
    <link rel="stylesheet" href="/styles/fonts.css">
    <link rel="stylesheet" href="/styles/gta-vi-theme.css">
    <link rel="stylesheet" href="/styles/app.css">
</head>

<body class="app-body">

    <nav class="navbar navbar-dark app-nav">
        <div class="container app-main d-flex justify-content-between align-items-center gap-2">
            <a href="/" class="navbar-brand"><?= e(t('nav.brand')) ?></a>
            <div class="d-flex align-items-center gap-2">
                <div class="lang-switch" role="group" aria-label="<?= e(t('nav.language')) ?>">
                    <?php foreach ($languages as $code => $name) : ?>
                        <a href="?lang=<?= e($code) ?>" lang="<?= e($code) ?>" hreflang="<?= e($code) ?>"
                            aria-label="<?= e($name) ?>"
                            <?= $code === $locale ? 'class="is-active" aria-current="true"' : '' ?>><?= e(strtoupper($code)) ?></a>
                    <?php endforeach; ?>
                </div>
                <button type="button" class="btn btn-clear theme-toggle" id="theme-toggle" aria-pressed="false">
                    <span aria-hidden="true">&#9728;</span> <?= e(t('nav.light_mode')) ?>
                </button>
            </div>
        </div>
    </nav>
    <main class="container app-main py-4 py-md-5">
        <?php require $view; /* form.php or sent.php */ ?>
    </main>

</body>

</html>
