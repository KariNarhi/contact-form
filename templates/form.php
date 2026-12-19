<?php
/*
 * Contact form, included by layout.php. Posts back to public/index.php.
 * In: $form (typed values), $msg (top alert), $fieldErrors (field => text).
 *
 * data-msg-* on <form>: translated error texts read by public/js/validate.js.
 * Hidden "csrf" field: token, checked first in index.php.
 * Hidden "website" field: honeypot; if filled, the sender is a bot.
 */
?>
<h1 class="app-title mb-4"><?= e(t('form.heading')) ?></h1>
<?php if ($msg !== '') : ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= e($msg) ?>
    <button type="button" class="btn-close" aria-label="<?= e(t('alert.close')) ?>"></button>
</div>
<?php endif; ?>
<form action="" method="post" class="app-panel" novalidate
    data-msg-required="<?= e(t('error.required')) ?>" data-msg-too-long="<?= e(t('error.too_long')) ?>"
    data-msg-invalid-email="<?= e(t('error.invalid_email')) ?>">
    <input type="hidden" name="csrf" value="<?= e(\Kari\ContactForm\Csrf::token()) ?>">
    <div class="d-none" aria-hidden="true">
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="mb-3 app-rise app-rise-1">
        <label for="name" class="form-label"><?= e(t('form.name')) ?></label>
        <input type="text" id="name" name="name" class="form-control app-input<?= isset($fieldErrors['name']) ? ' is-invalid' : '' ?>"
            aria-describedby="name-error"<?= isset($fieldErrors['name']) ? ' aria-invalid="true"' : '' ?> placeholder="<?= e(t('form.name_placeholder')) ?>" required
            maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_NAME ?>" value="<?= e($form->name) ?>">
        <div class="invalid-feedback" id="name-error"><?= e($fieldErrors['name'] ?? '') ?></div>
    </div>
    <div class="mb-3 app-rise app-rise-2">
        <label for="email" class="form-label"><?= e(t('form.email')) ?></label>
        <input type="email" id="email" name="email" class="form-control app-input<?= isset($fieldErrors['email']) ? ' is-invalid' : '' ?>"
            aria-describedby="email-error"<?= isset($fieldErrors['email']) ? ' aria-invalid="true"' : '' ?> placeholder="<?= e(t('form.email_placeholder')) ?>"
            required maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_EMAIL ?>" value="<?= e($form->email) ?>">
        <div class="invalid-feedback" id="email-error"><?= e($fieldErrors['email'] ?? '') ?></div>
    </div>
    <div class="mb-4 app-rise app-rise-3">
        <label for="message" class="form-label"><?= e(t('form.message')) ?></label>
        <textarea id="message" name="message" class="form-control app-input<?= isset($fieldErrors['message']) ? ' is-invalid' : '' ?>"
            aria-describedby="message-error"<?= isset($fieldErrors['message']) ? ' aria-invalid="true"' : '' ?> rows="5"
            placeholder="<?= e(t('form.message_placeholder')) ?>" required
            maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_MESSAGE ?>"><?= e($form->message) ?></textarea>
        <div class="invalid-feedback" id="message-error"><?= e($fieldErrors['message'] ?? '') ?></div>
    </div>
    <button type="submit" class="btn btn-suggest app-rise app-rise-4"><?= e(t('form.submit')) ?></button>
</form>
