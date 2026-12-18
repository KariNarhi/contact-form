<h1 class="app-title mb-4">Get in touch</h1>
<?php if ($msg !== '') : ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= e($msg) ?>
    <button type="button" class="btn-close" aria-label="Close"></button>
</div>
<?php endif; ?>
<form action="" method="post" class="app-panel">
    <input type="hidden" name="csrf" value="<?= e(\Kari\ContactForm\Csrf::token()) ?>">
    <div class="d-none" aria-hidden="true">
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="mb-3 app-rise app-rise-1">
        <label for="name" class="form-label">Name</label>
        <input type="text" id="name" name="name" class="form-control app-input" placeholder="Your name" required
            maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_NAME ?>" value="<?= e($form->name) ?>">
    </div>
    <div class="mb-3 app-rise app-rise-2">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control app-input" placeholder="you@example.com"
            required maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_EMAIL ?>" value="<?= e($form->email) ?>">
    </div>
    <div class="mb-4 app-rise app-rise-3">
        <label for="message" class="form-label">Message</label>
        <textarea id="message" name="message" class="form-control app-input" rows="5"
            placeholder="What's on your mind?" required
            maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_MESSAGE ?>"><?= e($form->message) ?></textarea>
    </div>
    <button type="submit" class="btn btn-suggest app-rise app-rise-4">Send message</button>
</form>
