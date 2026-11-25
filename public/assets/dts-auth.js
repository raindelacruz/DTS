(() => {
    'use strict';
    // Presentation only: no credential reads, storage, snapshots or submit interception.
    const root = document.querySelector('.dts-auth, .dts-profile');
    if (!root) return;
    root.querySelectorAll('.field-error,.invalid-feedback').forEach((error, index) => {
        const field = error.parentElement.querySelector('input:not([type=hidden]),select,textarea');
        if (!field) return;
        if (!error.id) error.id = 'dts-field-error-' + index;
        field.setAttribute('aria-invalid', 'true');
        field.setAttribute('aria-describedby', [field.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
        error.setAttribute('role', 'alert');
    });
    root.querySelectorAll('.alert-danger,.error').forEach(error => {
        error.setAttribute('role', 'alert'); error.tabIndex = -1;
    });
    root.querySelectorAll('.alert-success').forEach(message => message.setAttribute('role', 'status'));
    const code = root.querySelector('#code[autofocus]');
    const codeError = root.querySelector('.error');
    if (code && codeError) {
        if (!codeError.id) codeError.id = 'dts-code-error';
        code.setAttribute('aria-invalid', 'true');
        code.setAttribute('aria-describedby', [code.getAttribute('aria-describedby'), codeError.id].filter(Boolean).join(' '));
    }
    const target = root.querySelector('[autofocus]') || root.querySelector('.is-invalid') || root.querySelector('.alert-danger,.error');
    if (target) target.focus();
})();
