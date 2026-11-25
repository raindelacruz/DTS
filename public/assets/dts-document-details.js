(() => {
    const forms = Array.prototype.slice.call(document.querySelectorAll('[data-document-staff-delegate-form]'));
    if (forms.length === 0) {
        return;
    }

    forms.forEach((form) => {
        const container = form.querySelector('[data-document-staff-multiselect]');
        const toggle = container ? container.querySelector('[data-route-multiselect-toggle]') : null;
        const menu = container ? container.querySelector('[data-route-multiselect-menu]') : null;
        const search = container ? container.querySelector('[data-route-multiselect-search]') : null;
        const summary = container ? container.querySelector('[data-route-multiselect-summary]') : null;
        const checks = container ? Array.prototype.slice.call(container.querySelectorAll('input[type="checkbox"]')) : [];
        const items = container ? Array.prototype.slice.call(container.querySelectorAll('.route-checkbox-item')) : [];
        const empty = container ? container.querySelector('[data-route-empty]') : null;
        const error = container ? container.querySelector('[data-route-required-error]') : null;

        function selectedLabels() {
            return checks
                .filter((checkbox) => checkbox.checked)
                .map((checkbox) => {
                    const label = checkbox.closest('.route-checkbox-item');
                    return label ? label.textContent.trim() : '';
                })
                .filter(Boolean);
        }

        function updateSummary() {
            if (!summary) {
                return;
            }

            const labels = selectedLabels();
            if (labels.length === 0) {
                summary.textContent = summary.dataset.placeholder || 'Select';
            } else if (labels.length === 1) {
                summary.textContent = labels[0];
            } else {
                summary.textContent = labels.length + ' selected';
            }
        }

        function filterOptions() {
            if (!search) {
                return;
            }

            const query = search.value.trim().toLowerCase();
            let visibleCount = 0;
            items.forEach((item) => {
                const label = item.getAttribute('data-route-label') || '';
                const matches = query === '' || label.indexOf(query) !== -1;
                item.classList.toggle('d-none', !matches);
                if (matches) {
                    visibleCount++;
                }
            });
            if (empty) {
                empty.classList.toggle('d-none', visibleCount !== 0);
            }
        }

        function setOpen(isOpen) {
            if (!container || !menu || !toggle) {
                return;
            }

            container.classList.toggle('is-open', isOpen);
            menu.classList.toggle('d-none', !isOpen);
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen && search) {
                search.focus();
                filterOptions();
            }
        }

        function showRequiredError() {
            if (container) {
                container.classList.add('is-invalid');
            }
            if (error) {
                error.classList.add('d-block');
            }
            setOpen(true);
        }

        if (toggle) {
            toggle.addEventListener('click', () => {
                setOpen(toggle.getAttribute('aria-expanded') !== 'true');
            });
        }
        if (search) {
            search.addEventListener('input', filterOptions);
        }
        checks.forEach((checkbox) => {
            checkbox.addEventListener('change', () => {
                updateSummary();
                if (container) {
                    container.classList.remove('is-invalid');
                }
                if (error) {
                    error.classList.remove('d-block');
                }
            });
        });

        form.addEventListener('submit', (event) => {
            if (!checks.some((checkbox) => checkbox.checked)) {
                event.preventDefault();
                showRequiredError();
                return;
            }

            if (!confirm('Delegate this document?')) {
                event.preventDefault();
            }
        });

        document.addEventListener('click', (event) => {
            if (container && !container.contains(event.target)) {
                setOpen(false);
            }
        });

        updateSummary();
        filterOptions();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            forms.forEach((form) => {
                const container = form.querySelector('[data-document-staff-multiselect]');
                const toggle = container ? container.querySelector('[data-route-multiselect-toggle]') : null;
                const menu = container ? container.querySelector('[data-route-multiselect-menu]') : null;
                if (container && toggle && menu) {
                    container.classList.remove('is-open');
                    menu.classList.add('d-none');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
})();
