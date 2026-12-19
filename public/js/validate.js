// Inline validation messages instead of the browser's native bubbles (the form has `novalidate`).
// The texts come from the server's translations via data-msg-* attributes; the server still
// validates everything again, this only saves a round trip.
const form = document.querySelector('form[novalidate]');

if (form) {
    const fields = [...form.querySelectorAll('.app-input')];
    const messages = {
        required: form.dataset.msgRequired,
        tooLong: form.dataset.msgTooLong,
        invalidEmail: form.dataset.msgInvalidEmail,
    };

    const problem = (field) => {
        const value = field.value.trim(); // whitespace-only counts as empty, like on the server
        if (value === '') {
            return messages.required;
        }
        if (field.maxLength > 0 && value.length > field.maxLength) {
            return messages.tooLong;
        }
        if (field.type === 'email' && field.validity.typeMismatch) {
            return messages.invalidEmail;
        }
        return null;
    };

    const feedback = (field) => document.getElementById(field.getAttribute('aria-describedby'));

    const show = (field, text) => {
        field.classList.add('is-invalid');
        field.setAttribute('aria-invalid', 'true');
        feedback(field).textContent = text;
    };

    const clear = (field) => {
        field.classList.remove('is-invalid');
        field.removeAttribute('aria-invalid');
        feedback(field).textContent = '';
    };

    form.addEventListener('submit', (event) => {
        let first = null;
        for (const field of fields) {
            const text = problem(field);
            if (text) {
                show(field, text);
                first ??= field;
            } else {
                clear(field);
            }
        }
        if (first) {
            event.preventDefault();
            first.focus();
        }
    });

    // Once a field shows an error, re-check it while typing so the message goes away when fixed.
    fields.forEach((field) => {
        field.addEventListener('input', () => {
            if (!field.classList.contains('is-invalid')) {
                return;
            }
            const text = problem(field);
            if (text) {
                show(field, text);
            } else {
                clear(field);
            }
        });
    });

    // Errors rendered by the server (e.g. JavaScript was off): put the cursor on the first one.
    form.querySelector('.is-invalid')?.focus();
}
