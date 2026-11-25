/* Opt-in UI behavior. Existing module forms are not enrolled automatically. */
(function () {
    'use strict';
    const createNode = (tag, className, text) => {
        const element = document.createElement(tag);
        if (className) element.className = className;
        if (text !== undefined) element.textContent = text;
        return element;
    };
    function selection(root) {
        if (root.dataset.dtsReady) return;
        root.dataset.dtsReady = 'true';
        const details = root.querySelector('details');
        const summary = details.querySelector('summary');
        const search = root.querySelector('[data-dts-selection-search]');
        const clear = root.querySelector('[data-dts-selection-clear]');
        const count = root.querySelector('[data-dts-selection-count]');
        const empty = root.querySelector('[data-dts-selection-empty]');
        const chips = root.querySelector('[data-dts-selection-chips]');
        const options = [...root.querySelectorAll('.dts-selection-option')];
        const inputs = options.map(option => option.querySelector('input'));
        search.hidden = false; clear.hidden = false;
        const error = root.querySelector('[data-dts-selection-error]');
        if (error) { summary.setAttribute('aria-invalid', 'true'); summary.setAttribute('aria-describedby', error.id); }
        function filter() {
            const query = search.value.trim().toLocaleLowerCase();
            options.forEach(option => { option.hidden = !option.textContent.toLocaleLowerCase().includes(query); });
            empty.hidden = options.some(option => !option.hidden);
            root.querySelectorAll('.dts-selection-heading').forEach(heading => {
                let next = heading.nextElementSibling, visible = false;
                while (next && !next.classList.contains('dts-selection-heading')) {
                    if (next.classList.contains('dts-selection-option') && !next.hidden) visible = true;
                    next = next.nextElementSibling;
                }
                heading.hidden = !visible;
            });
        }
        function render() {
            const chosen = inputs.filter(input => input.checked);
            summary.textContent = chosen.length ? chosen.length + ' selected' : summary.dataset.placeholder;
            count.textContent = chosen.length + ' selected';
            clear.disabled = !chosen.length;
            chips.replaceChildren();
            chosen.forEach((input, index) => {
                const label = input.closest('label').querySelector('span').textContent;
                const chip = createNode('span', 'dts-selection-chip');
                chip.title = label;
                const remove = createNode('button', '', '×'); remove.type = 'button';
                remove.setAttribute('aria-label', 'Remove ' + label);
                remove.addEventListener('click', () => {
                    input.checked = false;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    const remaining = chips.querySelectorAll('button');
                    (remaining[Math.min(index, remaining.length - 1)] || summary).focus();
                });
                chip.append(createNode('span', '', label), remove); chips.append(chip);
            });
        }
        root.addEventListener('change', render);
        search.addEventListener('input', filter);
        clear.addEventListener('click', () => {
            inputs.forEach(input => { input.checked = false; });
            root.dispatchEvent(new Event('change', { bubbles: true })); search.focus();
        });
        details.addEventListener('toggle', () => {
            summary.setAttribute('aria-expanded', String(details.open));
            if (details.open) {
                document.querySelectorAll('[data-dts-selection] details[open]').forEach(other => { if (other !== details) other.open = false; });
                search.focus();
            }
        });
        root.addEventListener('keydown', event => {
            if (event.key === 'Escape') { event.preventDefault(); details.open = false; summary.focus(); }
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                const targets = [search, ...inputs.filter(input => !input.closest('label').hidden)];
                const index = targets.indexOf(document.activeElement);
                event.preventDefault(); targets[(index + (event.key === 'ArrowDown' ? 1 : -1) + targets.length) % targets.length].focus();
            }
        });
        render(); filter();
    }
    document.addEventListener('click', event => {
        document.querySelectorAll('[data-dts-selection] details[open]').forEach(details => {
            if (!details.contains(event.target)) details.open = false;
        });
    });
    function upload(root) {
        if (root.dataset.dtsReady) return;
        root.dataset.dtsReady = 'true';
        const input = root.querySelector('input[type=file]');
        const summary = root.querySelector('[data-dts-upload-name]');
        const error = root.querySelector('[data-dts-upload-error]');
        const remove = root.querySelector('[data-dts-upload-remove]');
        const extensions = root.dataset.extensions.split(',').map(value => value.trim().replace(/^\./, '').toLowerCase()).filter(Boolean);
        function update() {
            const file = input.files[0]; let message = '';
            if (file) {
                if (!file.size) message = 'The attachment is empty.';
                else if (file.size > Number(root.dataset.maxBytes)) message = 'The attachment exceeds the displayed size limit.';
                else if (extensions.length && !extensions.includes(file.name.split('.').pop().toLowerCase())) message = 'Choose one of the displayed supported file formats.';
            }
            input.setCustomValidity(message);
            input.setAttribute('aria-invalid', String(!!message));
            error.textContent = message; error.classList.toggle('d-block', !!message);
            summary.textContent = file ? file.name + ' · ' + (file.size / 1048576).toFixed(2) + ' MB' : '';
            remove.hidden = !file;
        }
        input.addEventListener('change', update);
        remove.addEventListener('click', () => { input.value = ''; input.dispatchEvent(new Event('change', { bubbles: true })); input.focus(); });
        ['dragenter', 'dragover'].forEach(name => root.addEventListener(name, event => { event.preventDefault(); root.classList.add('is-dragging'); }));
        root.addEventListener('dragleave', event => { if (!root.contains(event.relatedTarget)) root.classList.remove('is-dragging'); });
        root.addEventListener('drop', event => {
            event.preventDefault(); root.classList.remove('is-dragging');
            if (event.dataTransfer.files.length !== 1) { error.textContent = 'Drop one attachment at a time.'; error.classList.add('d-block'); return; }
            try { input.files = event.dataTransfer.files; input.dispatchEvent(new Event('change', { bubbles: true })); }
            catch (_) { error.textContent = 'Use Browse to select this attachment.'; error.classList.add('d-block'); }
        });
    }
    function form(root) {
        if (root.dataset.dtsReady) return;
        root.dataset.dtsReady = 'true';
        let pending = false;
        let submitters = [];
        const status = root.querySelector('[data-dts-submit-status]');
        const snapshot = () => JSON.stringify([...new FormData(root)].filter(([name]) => !/csrf|password|admin_code|challenge|token/i.test(name)).map(([name, value]) => [name, value instanceof File ? (value.name ? [value.name, value.size, value.lastModified] : null) : value]));
        const initial = root.hasAttribute('data-dts-unsaved') ? snapshot() : null;
        // Wait until all synchronous confirmation and validation handlers have finished.
        root.addEventListener('submit', event => {
            if (pending) { event.preventDefault(); return; }
            if (event.defaultPrevented) return;
            pending = true;
            // A task boundary also covers handlers registered after this listener.
            setTimeout(() => {
                if (event.defaultPrevented) { pending = false; return; }
                root.setAttribute('aria-busy', 'true');
                submitters = [...root.querySelectorAll('button[type=submit],input[type=submit]')].map(button => ({ button, disabled:button.disabled }));
                // Disable unnamed controls only: named submitters may be part of the server contract.
                submitters.forEach(({ button }) => {
                    if (!button.name) button.disabled = true;
                    button.setAttribute('aria-disabled', 'true');
                });
                if (status) status.textContent = 'Submitting. Please wait…';
            }, 0);
        });
        root.addEventListener('click', event => {
            if (pending && event.target.closest('button[type=submit],input[type=submit]')) event.preventDefault();
        });
        window.addEventListener('pageshow', () => {
            pending = false; root.removeAttribute('aria-busy');
            submitters.forEach(({ button, disabled }) => { button.disabled = disabled; button.removeAttribute('aria-disabled'); });
            if (status) status.textContent = '';
        });
        if (initial !== null) window.addEventListener('beforeunload', event => {
            if (!pending && snapshot() !== initial) { event.preventDefault(); event.returnValue = ''; }
        });
        root.addEventListener('invalid', event => {
            const input = event.target;
            input.setAttribute('aria-invalid', 'true');
            let message = input.parentElement.querySelector('[data-dts-client-error]');
            if (!message) {
                message = createNode('div', 'invalid-feedback d-block'); message.dataset.dtsClientError = 'true';
                if (input.id) { message.id = input.id + '-client-error'; input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), message.id].filter(Boolean).join(' ')); }
                input.after(message);
            }
            message.textContent = input.validationMessage;
        }, true);
        root.addEventListener('input', event => {
            if (event.target.validity?.valid) {
                event.target.removeAttribute('aria-invalid');
                const message = event.target.parentElement.querySelector('[data-dts-client-error]');
                if (message) message.textContent = '';
            }
        });
        const summary = root.querySelector('[data-dts-error-summary]');
        if (summary) (root.querySelector('[aria-invalid="true"], .is-invalid') || summary).focus();
        root.querySelectorAll('[data-dts-error-summary] a[href^="#"]').forEach(link => link.addEventListener('click', event => {
            const field = document.getElementById(link.getAttribute('href').slice(1));
            if (field) { event.preventDefault(); field.focus(); field.scrollIntoView({ block:'center' }); }
        }));
    }
    function init(scope = document) {
        scope.querySelectorAll('[data-dts-selection]').forEach(selection);
        scope.querySelectorAll('[data-dts-upload]').forEach(upload);
        scope.querySelectorAll('form[data-dts-form]').forEach(form);
    }
    window.DtsUI = Object.freeze({ init });
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => init()); else init();
})();
