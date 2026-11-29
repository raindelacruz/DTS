/* Existing client pagination, followed by shared shell behavior. */
document.addEventListener('DOMContentLoaded', function () {
    var rowsPerPage = 10;

    document.querySelectorAll('.table-responsive > table[data-client-pagination="true"]').forEach(function (table) {
        var wrapper = table.closest('.table-responsive');
        var tbody = table.tBodies && table.tBodies[0];

        if (!wrapper || !tbody || table.dataset.paginated === 'true') {
            return;
        }

        var rows = Array.prototype.slice.call(tbody.rows);
        if (rows.length === 0 || (rows.length === 1 && rows[0].cells.length === 1 && rows[0].cells[0].colSpan > 1)) {
            return;
        }

        table.dataset.paginated = 'true';
        wrapper.classList.add('table-scroll-10');

        if (rows.length <= rowsPerPage) {
            return;
        }

        var page = 1;
        var pages = Math.ceil(rows.length / rowsPerPage);
        var controls = document.createElement('div');
        controls.className = 'table-pagination';
        controls.innerHTML = [
            '<span data-table-page-summary></span>',
            '<span class="table-pagination-actions">',
            '<button type="button" class="btn btn-sm btn-outline-secondary" data-table-page-prev>Previous</button>',
            '<button type="button" class="btn btn-sm btn-outline-secondary" data-table-page-next>Next</button>',
            '</span>'
        ].join('');

        var summary = controls.querySelector('[data-table-page-summary]');
        var previous = controls.querySelector('[data-table-page-prev]');
        var next = controls.querySelector('[data-table-page-next]');

        function render() {
            var start = (page - 1) * rowsPerPage;
            var end = start + rowsPerPage;

            rows.forEach(function (row, index) {
                row.hidden = index < start || index >= end;
            });

            summary.textContent = 'Rows ' + (start + 1) + '-' + Math.min(end, rows.length) + ' of ' + rows.length;
            previous.disabled = page === 1;
            next.disabled = page === pages;
            wrapper.scrollTop = 0;
        }

        previous.addEventListener('click', function () {
            if (page > 1) {
                page--;
                render();
            }
        });

        next.addEventListener('click', function () {
            if (page < pages) {
                page++;
                render();
            }
        });

        wrapper.insertAdjacentElement('afterend', controls);
        render();
    });
});

// Shell preference is local to this browser tab; authorization stays server-side.
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.querySelector('[data-dts-sidebar-toggle]');
    if (!toggle) return;
    var wide = window.matchMedia('(min-width: 992px)');
    var collapsed = false;
    try { collapsed = sessionStorage.getItem('dts.sidebar.collapsed') === 'true'; } catch (_) {}
    function renderNavigation() {
        document.body.classList.toggle('dts-sidebar-collapsed', collapsed && wide.matches);
        toggle.setAttribute('aria-expanded', String(!collapsed || !wide.matches));
        toggle.setAttribute('aria-label', collapsed ? 'Expand navigation' : 'Collapse navigation');
        toggle.title = collapsed ? 'Expand navigation' : 'Collapse navigation';
        toggle.querySelector('.sidebar-collapse-label').textContent = toggle.title;
    }
    toggle.addEventListener('click', function () {
        collapsed = !collapsed;
        try { sessionStorage.setItem('dts.sidebar.collapsed', String(collapsed)); } catch (_) {}
        renderNavigation();
    });
    wide.addEventListener('change', renderNavigation);
    renderNavigation();
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (element) {
        if (window.bootstrap && bootstrap.Tooltip) bootstrap.Tooltip.getOrCreateInstance(element);
    });
    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('shown.bs.modal', function () {
            var first = modal.querySelector('[autofocus], input:not([type="hidden"]):not([disabled]), select:not([disabled]), textarea:not([disabled])');
            if (first) first.focus();
        });
    });
});

// Keep the header/action outside the scrollable notification list.
(() => {
    function fitNotifications() {
        document.querySelectorAll('.notification-menu.show').forEach(menu => {
            const viewport = window.visualViewport;
            const bottom = viewport ? viewport.offsetTop + viewport.height : window.innerHeight;
            const available = Math.max(0, bottom - Math.max(8, menu.getBoundingClientRect().top) - 12);
            menu.style.setProperty('--dts-notification-height', Math.min(512, available) + 'px');
        });
    }
    function isNotificationToggle(event) {
        return event.target.matches('.notification-toggle');
    }
    document.addEventListener('shown.bs.dropdown', event => {
        if (!isNotificationToggle(event)) return;
        document.documentElement.classList.add('dts-notifications-open');
        fitNotifications();
        requestAnimationFrame(fitNotifications);
    });
    document.addEventListener('hidden.bs.dropdown', event => {
        if (!isNotificationToggle(event)) return;
        document.documentElement.classList.remove('dts-notifications-open');
    });
    window.addEventListener('resize', fitNotifications);
    if (window.visualViewport) window.visualViewport.addEventListener('resize', fitNotifications);
})();
