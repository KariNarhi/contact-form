// Close button on every alert; success alerts also fade out after 5 s.
document.querySelectorAll('.alert').forEach((alert) => {
    const close = () => {
        alert.classList.remove('show'); // Bootstrap .fade transition
        setTimeout(() => alert.remove(), 150);
    };
    alert.querySelector('.btn-close')?.addEventListener('click', close);
    if (alert.classList.contains('alert-success')) {
        setTimeout(close, 5000);
    }
});
