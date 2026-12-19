// Close button on every alert (Bootstrap's .fade transition, no Bootstrap JS needed).
// Loaded (deferred) by templates/layout.php; the alert itself comes from templates/form.php.
document.querySelectorAll('.alert').forEach((alert) => {
    alert.querySelector('.btn-close')?.addEventListener('click', () => {
        alert.classList.remove('show');
        setTimeout(() => alert.remove(), 150);
    });
});
