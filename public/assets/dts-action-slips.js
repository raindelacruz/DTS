(() => {
    // Opt-in presentation only; names, accept/required flags and server checks stay authoritative.
    const scope = document.querySelector('[data-das-upload-limit]');
    if (!scope) return;
    scope.querySelectorAll('input[type=file]').forEach((input, index) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'dts-upload-control'; wrapper.dataset.dtsUpload = '';
        wrapper.dataset.maxBytes = scope.dataset.dasUploadLimit;
        wrapper.dataset.extensions = input.accept.split(',').map(value => value.trim().replace(/^\./, '')).join(',');
        const label = input.closest('label');
        (label || input).before(wrapper); wrapper.append(label || input);
        if (!input.id) input.id = 'das-upload-' + index;
        const hint = document.createElement('div'); hint.className = 'form-text';
        hint.id = input.id + '-help';
        hint.textContent = 'Accepted: ' + wrapper.dataset.extensions.toUpperCase() + '. Maximum ' + (Number(wrapper.dataset.maxBytes) / 1048576) + ' MB.';
        const name = document.createElement('div'); name.dataset.dtsUploadName = ''; name.setAttribute('role', 'status');
        const remove = document.createElement('button'); remove.type = 'button'; remove.className = 'dts-link-button'; remove.textContent = 'Remove file'; remove.hidden = true; remove.dataset.dtsUploadRemove = '';
        const error = document.createElement('div'); error.className = 'invalid-feedback'; error.id = input.id + '-client-upload-error'; error.dataset.dtsUploadError = ''; error.setAttribute('role', 'alert');
        input.setAttribute('aria-describedby', [input.getAttribute('aria-describedby'), hint.id, error.id].filter(Boolean).join(' '));
        wrapper.append(hint, name, remove, error);
    });
    scope.querySelectorAll('input[required],select[required],textarea[required]').forEach(input => {
        const label = input.closest('label') || [...scope.querySelectorAll('label[for]')].find(label => label.htmlFor === input.id);
        if (label) { const mark = document.createElement('span'); mark.className = 'dts-field-required'; mark.textContent = ' *'; mark.setAttribute('aria-hidden', 'true'); label.append(mark); }
    });
    scope.querySelectorAll('textarea:not([id]),select:not([id])').forEach(input => {
        if (!input.getAttribute('aria-label')) input.setAttribute('aria-label', input.getAttribute('placeholder') || (input.name === 'return_reason' ? 'Return reason' : input.name.replaceAll('_', ' ')));
    });
    if (window.DtsUI) window.DtsUI.init(scope);
})();

(() => {
    const level = document.getElementById('receiving_level');
    if (!level) return;
    const deptWrap = document.querySelector('[data-department-wrap]');
    const divisionWrap = document.querySelector('[data-division-wrap]');
    const staffWrap = document.querySelector('[data-staff-wrap]');
    const department = document.getElementById('receiving_department_id');
    const division = document.getElementById('receiving_division_id');
    const form = document.querySelector('form[action$="/actionSlips/store"]');
    const staffPicker = document.querySelector('[data-staff-picker]');
    const staffSearch = document.querySelector('[data-staff-search]');
    const staffOptions = Array.from(document.querySelectorAll('[data-staff-option]'));
    const staffChecks = Array.from(document.querySelectorAll('input[name="assigned_staff_ids[]"]'));
    const staffEmpty = document.querySelector('[data-staff-empty]');
    const staffCount = document.querySelector('[data-staff-count]');
    const staffError = document.querySelector('[data-staff-error]');
    const currentDepartmentId = form.dataset.currentDepartment;

    function selectedStaffCount() {
        return staffChecks.filter((input) => input.checked).length;
    }

    function updateStaffState(showError = false) {
        const count = selectedStaffCount();
        staffCount.textContent = count === 1 ? '1 staff selected' : `${count} staff selected`;

        const isStaffTarget = level.value === 'Staff';
        const isInvalid = isStaffTarget && count === 0 && showError;
        staffPicker.classList.toggle('is-invalid', isInvalid);
        staffError.classList.toggle('d-block', isInvalid || staffError.textContent.trim() !== 'Select at least one staff member.');
    }

    function filterStaffOptions() {
        const term = staffSearch.value.trim().toLowerCase();
        let visibleCount = 0;

        staffOptions.forEach((option) => {
            const isVisible = option.getAttribute('data-staff-name').includes(term);
            option.style.display = isVisible ? '' : 'none';
            if (isVisible) {
                visibleCount++;
            }
        });

        staffEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    function refreshTargets() {
        const target = level.value;
        deptWrap.style.display = target === 'Department' ? '' : 'none';
        divisionWrap.style.display = target === 'Division' ? '' : 'none';
        staffWrap.style.display = target === 'Staff' ? '' : 'none';
        department.required = target === 'Department';
        division.required = target === 'Division';
        updateStaffState(false);

        Array.from(division.options).forEach((option) => {
            if (!option.value) {
                option.hidden = false;
                return;
            }
            option.hidden = option.getAttribute('data-parent') !== currentDepartmentId;
            if (option.hidden && option.selected) {
                division.value = '';
            }
        });
    }

    staffSearch.addEventListener('input', filterStaffOptions);
    staffChecks.forEach((input) => input.addEventListener('change', () => updateStaffState(false)));
    form.addEventListener('submit', (event) => {
        if (level.value === 'Staff' && selectedStaffCount() === 0) {
            event.preventDefault();
            updateStaffState(true);
            staffSearch.focus();
        }
    });

    level.addEventListener('change', refreshTargets);
    filterStaffOptions();
    refreshTargets();
})();

(() => {
    const pickers = [];

    const draftForm = document.querySelector('[data-draft-finalize-form]');
    const delegateStaffForm = document.querySelector('[data-staff-delegate-form]');
    const delegateUnitForm = document.querySelector('[data-unit-delegate-form]');

    function createRouteMultiselect(container, emptySummary, pluralSummary) {
        if (!container) {
            return null;
        }

        const toggle = container.querySelector('[data-route-multiselect-toggle]');
        const menu = container.querySelector('[data-route-multiselect-menu]');
        const search = container.querySelector('[data-route-multiselect-search]');
        const summary = container.querySelector('[data-route-multiselect-summary]');
        const checks = Array.prototype.slice.call(container.querySelectorAll('input[type="checkbox"]'));
        const items = Array.prototype.slice.call(container.querySelectorAll('.route-checkbox-item'));
        const empty = container.querySelector('[data-route-empty]');
        const error = container.querySelector('[data-route-required-error]');

        const selectedLabels = () => checks
            .filter((checkbox) => checkbox.checked)
            .map((checkbox) => {
                const label = checkbox.closest('.route-checkbox-item');
                const text = label ? label.textContent : '';
                return text.trim();
            });

        const updateSummary = () => {
            if (!summary) {
                return;
            }

            const labels = selectedLabels();
            if (labels.length === 0) {
                summary.textContent = emptySummary;
            } else if (labels.length === 1) {
                summary.textContent = labels[0];
            } else {
                summary.textContent = labels.length + ' ' + pluralSummary;
            }
        };

        const filterOptions = () => {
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
        };

        const setOpen = (isOpen) => {
            if (!menu || !toggle) {
                return;
            }

            container.classList.toggle('is-open', isOpen);
            menu.classList.toggle('d-none', !isOpen);
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (isOpen && search) {
                search.focus();
                filterOptions();
            }
        };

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
                container.classList.remove('is-invalid');
                if (error) {
                    error.classList.remove('d-block');
                }
            });
        });

        updateSummary();
        filterOptions();

        const picker = {
            container,
            checks,
            setOpen,
            setDisabled(isDisabled) {
                checks.forEach((checkbox) => {
                    checkbox.disabled = isDisabled;
                });
                if (isDisabled) {
                    setOpen(false);
                }
            },
            isValid() {
                return checks.some((checkbox) => checkbox.checked);
            },
            showRequiredError() {
                container.classList.add('is-invalid');
                if (error) {
                    error.classList.add('d-block');
                }
                setOpen(true);
                if (search) {
                    search.focus();
                }
            }
        };

        pickers.push(picker);
        return picker;
    }

    if (draftForm) {
        const level = draftForm.querySelector('[data-draft-level]');
        const departmentWrap = draftForm.querySelector('[data-draft-department-wrap]');
        const divisionWrap = draftForm.querySelector('[data-draft-division-wrap]');
        const staffWrap = draftForm.querySelector('[data-draft-staff-wrap]');
        const departmentPicker = createRouteMultiselect(
            draftForm.querySelector('[data-draft-department-multiselect]'),
            'Select department',
            'departments selected'
        );
        const divisionPicker = createRouteMultiselect(
            draftForm.querySelector('[data-draft-division-multiselect]'),
            'Select division',
            'divisions selected'
        );
        const staffPicker = createRouteMultiselect(
            draftForm.querySelector('[data-draft-staff-multiselect]'),
            'Select staff',
            'staff selected'
        );

        function refreshDraftTargets() {
            const target = level.value;
            departmentWrap.style.display = target === 'Department' ? '' : 'none';
            divisionWrap.style.display = target === 'Division' ? '' : 'none';
            if (staffWrap) {
                staffWrap.style.display = target === 'Staff' ? '' : 'none';
            }
            if (departmentPicker) {
                departmentPicker.setDisabled(target !== 'Department');
            }
            if (divisionPicker) {
                divisionPicker.setDisabled(target !== 'Division');
            }
            if (staffPicker) {
                staffPicker.setDisabled(target !== 'Staff');
            }
        }

        level.addEventListener('change', refreshDraftTargets);
        refreshDraftTargets();
    }

    if (delegateStaffForm) {
        const delegateStaffPicker = createRouteMultiselect(
            delegateStaffForm.querySelector('[data-delegate-staff-multiselect]'),
            'Select staff',
            'staff selected'
        );

        delegateStaffForm.addEventListener('submit', (event) => {
            if (delegateStaffPicker && !delegateStaffPicker.isValid()) {
                event.preventDefault();
                delegateStaffPicker.showRequiredError();
            }
        });
    }

    if (delegateUnitForm) {
        const delegateUnitPicker = createRouteMultiselect(
            delegateUnitForm.querySelector('[data-delegate-unit-multiselect]'),
            'Select unit manager',
            'unit managers selected'
        );

        delegateUnitForm.addEventListener('submit', (event) => {
            const hasStaff = !!delegateUnitForm.querySelector('input[name="staff_ids[]"]:checked');
            if (delegateUnitPicker && !delegateUnitPicker.isValid() && !hasStaff) {
                event.preventDefault();
                delegateUnitPicker.showRequiredError();
            }
        });
    }

    document.addEventListener('click', (event) => {
        pickers.forEach((picker) => {
            if (!picker.container.contains(event.target)) {
                picker.setOpen(false);
            }
        });
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            pickers.forEach((picker) => picker.setOpen(false));
        }
    });
})();
