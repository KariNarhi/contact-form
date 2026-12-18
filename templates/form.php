<?php if ($msg !== '') : ?>
<div class="alert <?= e($msgClass) ?> alert-dismissible fade show" role="alert">
    <?= e($msg) ?>
    <button type="button" class="btn-close" aria-label="Close"></button>
</div>
<?php endif; ?>
<form action="" method="post">
    <input type="hidden" name="csrf" value="<?= e(\Kari\ContactForm\Csrf::token()) ?>">
    <div class="d-none" aria-hidden="true">
        <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>
    <div class="mb-3">
        <label for="name" class="form-label"><b>Name</b></label>
        <input type="text" id="name" name="name" class="form-control" required maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_NAME ?>" value="<?= e($form->name) ?>">
    </div>
    <div class="mb-3">
        <label for="email" class="form-label"><b>Email</b></label>
        <input type="email" id="email" name="email" class="form-control" required maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_EMAIL ?>" value="<?= e($form->email) ?>">
    </div>
    <div class="mb-3">
        <label for="message" class="form-label"><b>Message</b></label>
        <textarea id="message" name="message" class="form-control" rows="5" maxlength="<?= \Kari\ContactForm\ContactMessage::MAX_MESSAGE ?>" required><?= e($form->message) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
