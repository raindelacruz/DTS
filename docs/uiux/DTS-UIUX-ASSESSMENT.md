# DTS UI/UX assessment

Assessment date: 25 November 2026. The original assessment below records Phase 0/1 findings. Phases 1–5 were subsequently approved; Phase 6 local QA and release packaging are recorded in DTS-PHASE6-RESULTS.md.

## Architecture and baseline

The application uses PHP 8.2-compatible MVC rendering, eight controllers, PDO-backed models, controller/method URL dispatch, Bootstrap 5.3.2, local PDF.js/QR assets, and TCPDF/FPDI. The original inventory has 30 PHP views/partials. Phase 1 adds eight presentation components. No frontend framework was introduced.

Roles are Administrator, Manager, Staff and Custodian. Role and office/workflow checks remain in existing controllers and models. Protected account changes retain administrator reauthentication. Authentication, MFA, trusted-device handling, CSRF, sessions, audit logging, numbering and upload policies are unchanged.

## Accepted reference

The Create Document implementation in `documents/create.php`, `_create_form.php`, `dts-ui.css` and `dts-create.js` is the reference. It supplies teal branding, compact numbered sections, recipient chips, attachment feedback and sticky actions. Its source form and behavior script are preserved in Phase 1. Shared token definitions were relocated without changing values.

## Findings

Older screens mix gradients, large rounded panels, nested cards, duplicated inline styling, inconsistent control spacing, status colors and pagination presentation. Authentication screens have independent styling. Some labels and error associations need module-specific work. Older Edit Document uses expanded checkbox lists. Detail/action pages contain dense state-specific forms and history tables.

Department/division/unit relationships are supported. No separate Reports, general Audit Log, System Configuration, administrator Add User, dynamic permissions or trusted-device management pages were found. Existing registration creates accounts; User Details holds administrative actions. Do not introduce missing capabilities through UI changes.

Existing Google Fonts references and the application's CSP did not agree. Phase 1 preserved the policy/resources. Phase 6 removed the inactive font references while keeping the existing font stack and system fallback; accepted Create geometry/colors matched under the unchanged CSP. Bootstrap CDN availability still requires staging verification. A future offline dependency migration remains a separate change.

## Phase 1 boundary

Shared authenticated shell and basic controls/tables/messages now use the accepted design language. Module-specific restructuring remains deferred. Existing page-level styles remain in place until their module's approved phase. The extracted `dts-legacy.css` is an intentional migration layer, not a new design reference.

No production deployment or operational data changes were performed. Browser QA uses synthetic CLI-rendered pages rather than authenticated operational transactions.
