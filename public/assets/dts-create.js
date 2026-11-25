/* Progressive enhancement: the original named inputs remain the submitted controls. */
(function () {
    'use strict';
    const form = document.querySelector('.dts-create-form');
    if (!form) return;
    const make = (tag, className, text) => {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    };
    const pickers = [];
    function picker(label, id) {
        const details = make('details', 'dts-picker');
        const summary = make('summary', '', label);
        const panel = make('div', 'dts-picker-panel');
        panel.id = id + '-panel';
        summary.setAttribute('aria-controls', panel.id);
        summary.setAttribute('aria-expanded', 'false');
        details.append(summary, panel);
        details.addEventListener('toggle', () => {
            summary.setAttribute('aria-expanded', String(details.open));
            if (details.open) {
                pickers.forEach(other => { if (other !== details) other.open = false; });
                panel.querySelector('input[type=search]')?.focus();
            }
        });
        details.addEventListener('keydown', event => {
            if (event.key === 'Escape') { event.preventDefault(); details.open = false; summary.focus(); }
            if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                const controls = [...panel.querySelectorAll('input')].filter(node => !node.closest('.d-none'));
                const index = controls.indexOf(document.activeElement);
                if (controls.length) {
                    event.preventDefault();
                    controls[(index + (event.key === 'ArrowDown' ? 1 : -1) + controls.length) % controls.length].focus();
                }
            }
        });
        pickers.push(details);
        return { details, summary, panel };
    }
    form.querySelectorAll('.route-search-input').forEach(search => {
        const group = document.getElementById(search.dataset.routeSearchTarget);
        if (!group) return;
        const field = search.closest('.col-md-6');
        const label = field.querySelector('label');
        const name = group.getAttribute('aria-label');
        const { details, summary, panel } = picker('Select ' + name.toLowerCase(), group.id);
        const wrap = search.parentElement;
        wrap.before(details);
        panel.append(wrap);
        const tools = make('div', 'dts-picker-tools');
        const count = make('span');
        count.setAttribute('role', 'status');
        const clear = make('button', 'dts-text-button', 'Clear selection');
        clear.type = 'button';
        tools.append(count, clear);
        panel.append(tools, group);
        const chips = make('div', 'dts-chips');
        details.after(chips);
        summary.id = group.id + '-trigger';
        label.id = group.id + '-label';
        summary.setAttribute('aria-labelledby', label.id + ' ' + summary.id);
        search.id = group.id + '-search';
        label.htmlFor = search.id;
        const items = [...group.querySelectorAll('.route-checkbox-item')];
        const inputs = items.map(item => item.querySelector('input'));
        const empty = group.querySelector('[data-route-empty]');
        empty.setAttribute('role', 'status');
        function filter() {
            const query = search.value.trim().toLocaleLowerCase();
            let visible = 0;
            items.forEach(item => {
                const show = item.textContent.toLocaleLowerCase().includes(query);
                item.classList.toggle('d-none', !show);
                if (show) visible++;
            });
            empty.classList.toggle('d-none', visible > 0 || items.length === 0);
        }
        function render() {
            const selected = inputs.filter(input => input.checked);
            count.textContent = selected.length + ' selected';
            clear.disabled = selected.length === 0;
            summary.textContent = selected.length ? selected.length + ' selected' : 'Select ' + name.toLowerCase();
            chips.replaceChildren();
            selected.forEach(input => {
                const text = input.closest('label').querySelector('span').textContent.trim();
                const chip = make('span', 'dts-chip');
                chip.title = text;
                const remove = make('button', '', '×');
                remove.type = 'button';
                remove.setAttribute('aria-label', 'Remove ' + text);
                remove.addEventListener('click', () => {
                    const index = selected.indexOf(input);
                    input.checked = false;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    const buttons = chips.querySelectorAll('button');
                    (buttons[Math.min(index, buttons.length - 1)] || summary).focus();
                });
                chip.append(make('span', 'dts-chip-label', text), remove);
                chips.append(chip);
            });
        }
        clear.addEventListener('click', () => {
            inputs.forEach(input => { input.checked = false; });
            group.dispatchEvent(new Event('change', { bubbles: true }));
            search.focus();
        });
        search.addEventListener('input', filter);
        group.addEventListener('change', render);
        render(); filter();
        const error = field.querySelector('.invalid-feedback');
        if (error) {
            error.id = group.id + '-error';
            summary.setAttribute('aria-invalid', 'true');
            summary.setAttribute('aria-describedby', error.id);
        }
    });
    const reference = form.querySelector('#reference_document_id');
    if (reference) {
        const label = form.querySelector('label[for=reference_document_id]');
        const { details, summary, panel } = picker('Search related documents', reference.id);
        reference.before(details);
        const search = make('input', 'form-control');
        search.type = 'search'; search.placeholder = 'Search document number or title';
        search.setAttribute('aria-label', 'Search related documents');
        const status = make('div', 'form-text'); status.setAttribute('role', 'status');
        panel.append(search, reference, status);
        reference.size = 5;
        reference.setAttribute('aria-label', 'Document reference');
        const options = [...reference.options];
        const update = () => {
            summary.textContent = reference.value ? reference.selectedOptions[0].textContent.trim() : 'Search related documents';
        };
        search.addEventListener('input', () => {
            const query = search.value.trim().toLocaleLowerCase();
            options.forEach(option => { option.hidden = !!option.value && !option.textContent.toLocaleLowerCase().includes(query); });
            status.textContent = options.some(option => option.value && !option.hidden) ? '' : 'No documents match your search.';
        });
        reference.addEventListener('change', () => { update(); details.open = false; summary.focus(); });
        label.htmlFor = reference.id + '-trigger'; summary.id = label.htmlFor;
        const referenceError = reference.closest('.col-12').querySelector('.invalid-feedback');
        if (referenceError) {
            referenceError.id = 'reference-server-error';
            summary.setAttribute('aria-invalid', 'true');
            summary.setAttribute('aria-describedby', referenceError.id);
        }
        update();
    }
    document.addEventListener('click', event => pickers.forEach(details => {
        if (details.open && !details.contains(event.target)) details.open = false;
    }));
    const particulars = form.querySelector('#particulars');
    const resize = () => { particulars.style.height = 'auto'; particulars.style.height = Math.min(particulars.scrollHeight, 288) + 'px'; };
    particulars.addEventListener('input', resize); resize();

    const file = form.querySelector('#attachment');
    const zone = form.querySelector('[data-upload-zone]');
    const fileSummary = form.querySelector('.dts-file-summary');
    const fileError = form.querySelector('.dts-file-error');
    const removeFile = form.querySelector('[data-remove-file]');
    file.setAttribute('aria-describedby', 'attachment-details attachment-client-error');
    fileSummary.id = 'attachment-details'; fileError.id = 'attachment-client-error';
    function showFile() {
        const chosen = file.files[0];
        let error = '';
        if (chosen) {
            if (!/\.(pdf|jpe?g|png|gif|webp)$/i.test(chosen.name)) error = 'Choose a PDF, JPG, PNG, GIF, or WEBP file.';
            else if (chosen.size > Number(form.dataset.maxFileBytes)) error = 'File exceeds the ' + (Number(form.dataset.maxFileBytes) / 1048576) + ' MB limit.';
            else if (!chosen.size) error = 'The file is empty. Choose a different file.';
        }
        fileSummary.textContent = chosen ? chosen.name + ' · ' + (chosen.size / 1048576).toFixed(2) + ' MB' : '';
        removeFile.hidden = !chosen;
        file.setCustomValidity(error);
        fileError.textContent = error;
        fileError.classList.toggle('d-block', !!error);
        file.setAttribute('aria-invalid', String(!!error));
    }
    file.addEventListener('change', showFile);
    removeFile.addEventListener('click', () => { file.value = ''; showFile(); file.dispatchEvent(new Event('change', { bubbles: true })); file.focus(); });
    ['dragenter', 'dragover'].forEach(name => zone.addEventListener(name, event => { event.preventDefault(); zone.classList.add('is-dragging'); }));
    zone.addEventListener('dragleave', event => { if (!zone.contains(event.relatedTarget)) zone.classList.remove('is-dragging'); });
    zone.addEventListener('drop', event => {
        event.preventDefault(); zone.classList.remove('is-dragging');
        if (event.dataTransfer.files.length !== 1) {
            fileError.textContent = 'Drop one attachment at a time.';
            fileError.classList.add('d-block'); return;
        }
        try {
            file.files = event.dataTransfer.files;
            file.dispatchEvent(new Event('change', { bubbles: true }));
        } catch (_) { fileError.textContent = 'Use Browse to select this file.'; fileError.classList.add('d-block'); }
    });
    const errors = [...form.querySelectorAll('.invalid-feedback:not(:empty)')];
    if (errors.length) {
        const summary = make('div', 'alert alert-danger dts-error-summary');
        summary.setAttribute('role', 'alert'); summary.tabIndex = -1;
        summary.append(make('strong', '', 'Please correct the following fields.'));
        const list = make('ul');
        errors.forEach((error, index) => {
            const field = error.closest('.col-12,.col-md-6');
            const control = field?.querySelector('summary, input:not([type=search]), textarea, select');
            if (!control) return;
            error.id ||= 'document-error-' + index;
            control.id ||= 'document-invalid-' + index;
            control.setAttribute('aria-invalid', 'true');
            control.setAttribute('aria-describedby', [control.getAttribute('aria-describedby'), error.id].filter(Boolean).join(' '));
            const link = make('a', '', error.textContent.trim()); link.href = '#' + control.id;
            link.addEventListener('click', event => { event.preventDefault(); control.focus(); control.scrollIntoView({ block: 'center' }); });
            const item = make('li'); item.append(link); list.append(item);
        });
        summary.append(list);
        const genericMessage = form.querySelector('[role=alert][tabindex]');
        if (genericMessage?.textContent.trim() === 'Please correct the highlighted fields.') genericMessage.hidden = true;
        form.prepend(summary);
        form.querySelector('[aria-invalid=true]')?.focus();
    } else { form.querySelector('[role=alert][tabindex]')?.focus(); }
    form.addEventListener('invalid', event => {
        const control = event.target;
        control.setAttribute('aria-invalid', 'true');
        let message = control.parentElement.querySelector('[data-client-validation]');
        if (!message) {
            message = make('div', 'invalid-feedback d-block'); message.dataset.clientValidation = 'true';
            message.id = control.id + '-validation'; control.after(message);
            control.setAttribute('aria-describedby', [control.getAttribute('aria-describedby'), message.id].filter(Boolean).join(' '));
        }
        message.textContent = control.validationMessage;
    }, true);
    form.addEventListener('input', event => {
        if (event.target.validity?.valid) {
            event.target.removeAttribute('aria-invalid');
            const message = event.target.parentElement.querySelector('[data-client-validation]');
            if (message) message.textContent = '';
        }
    });
    const snapshot = () => JSON.stringify([...new FormData(form)].filter(([key]) => key !== 'csrf_token').map(([key, value]) => [key, value instanceof File ? (value.name ? [value.name, value.size, value.lastModified] : null) : value]));
    const initial = snapshot();
    let submitting = false;
    const submit = form.querySelector('button[type=submit]');
    const submitText = submit.textContent;
    window.addEventListener('beforeunload', event => {
        if (!submitting && snapshot() !== initial) { event.preventDefault(); event.returnValue = ''; }
    });
    form.addEventListener('submit', event => {
        if (submitting) { event.preventDefault(); return; }
        submitting = true; submit.disabled = true; submit.textContent = 'Creating…';
        form.setAttribute('aria-busy', 'true');
        form.querySelector('.dts-submit-status').textContent = 'Creating document. Please wait…';
    });
    window.addEventListener('pageshow', () => {
        submitting = false; submit.disabled = false; submit.textContent = submitText;
        form.removeAttribute('aria-busy'); form.querySelector('.dts-submit-status').textContent = '';
    });
})();
