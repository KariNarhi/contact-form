<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#3b146b">
    <title>Contact</title>
    <link rel="icon" href="data:,">
    <!-- Blocking on purpose: sets the saved theme before first paint, so there is no flash. -->
    <script src="/js/theme.js"></script>
    <script src="/js/alert.js" defer></script>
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
        <div class="container app-main d-flex justify-content-between align-items-center">
            <a href="/" class="navbar-brand">Contact</a>
            <button type="button" class="btn btn-clear theme-toggle" id="theme-toggle" aria-pressed="false">
                <span aria-hidden="true">&#9728;</span> Light mode
            </button>
        </div>
    </nav>
    <main class="container app-main py-4 py-md-5">
        <?php require $view; ?>
    </main>

</body>

</html>
