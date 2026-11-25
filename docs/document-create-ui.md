# Create Document UI enhancement

Implemented 25 November 2026 following approval of Phase 1.

## Assessment and design

The original Create page used a shared edit/create partial, large card padding, permanently expanded recipient lists, a four-row particulars field, and a basic file input. Existing search, server validation, form-state recovery, role-specific options, Bootstrap mobile navigation, and flash messages were retained as the functional baseline.

The enhanced form has three numbered sections. At desktop widths of 1200px or greater, document information and routing sit side by side; smaller widths stack the sections like the supplied wireframe. The attachment section and sticky actions span the available width. Branding remains teal with the existing NFA logo.

## Files and scope

- `app/views/documents/create.php`: enables the enhanced page shell and loads the new partial.
- `app/views/documents/_create_form.php`: create-only layout preserving all original named controls and role branches.
- `app/views/layout/header.php`: local stylesheet, SVG navigation icons, navigation titles, accessible notification label, and flash announcement roles.
- `public/assets/dts-ui.css`: reusable brand, border, surface, radius, and focus tokens; shared shell refinements; scoped create form, picker, chip, attachment, and action styles.
- `public/assets/dts-create.js`: progressive enhancement of existing named controls.
- `tests/DocumentCreateViewTest.php`: compares the original and enhanced forms for each role branch.
- `tests/support/document_create_fixture.php`: CLI-only synthetic renderer for payload checks and browser review. It never loads application configuration or connects to the database. Rendered browser forms prevent submission.
- `docs/screenshots/document-create/`: synthetic before/after screenshots.

The original `_form.php` and Edit page remain unchanged. Shared header/icon changes apply across authenticated modules. Existing unrelated Action Slip work was preserved.

## Interaction behavior

- TO, CC, managers, own divisions, and staff use searchable disclosures with checkboxes, selected counts, removable chips, and Clear selection.
- Keyboard: Enter/Space opens a disclosure; Tab follows native controls; arrows move between search and visible checkboxes; Space toggles a checkbox; Escape closes the picker and returns focus. Outside clicks close open pickers.
- Long recipient names wrap in the option panel; chips truncate visually and retain the full name in a tooltip and removal label.
- References search only the options already provided by the controller and retain the original single-select field and relationship ID.
- Particulars expands as text is entered, up to a scrollable maximum height; manual resizing remains available.
- File browsing, replacement, removal, filename/size, extension/size/empty-file feedback, and drag/drop are implemented. Dropping multiple files is rejected with a message. Unsupported assignment to the native file input falls back to Browse.
- Native required validation remains active. Server errors gain a linked summary, ARIA descriptions, and focus on the first invalid control. Generic duplicate error headings are hidden when the detailed summary is shown.
- Successful browser submission disables the Create button, announces progress, and rejects subsequent submit events in that form. This is browser-side double-click protection, not server idempotency across tabs or retries.
- Unsaved changes trigger the browser's navigation warning. Search text does not count as a document edit. Empty file placeholders do not count as changes. Returning through browser history resets the submission state.
- Without JavaScript, the named native form controls, options, checkboxes, file input, CSRF field, validation messages, and submission still work.

## Preserved business and security behavior

No controllers, models, routes, database schema, authentication, authorization, sessions, audit logging, numbering, clearance, release, or recipient-eligibility rules changed.

Title and Type retain `required`. The controller still requires at least one eligible main/internal recipient; the UI does not impose a new TO-only requirement. THRU remains single-selection. All five recipient arrays retain their exact names and original conditional visibility. Existing controller normalization still resolves overlaps.

The read-only next prefix is informational and remains unnamed; final numbering stays in the model transaction. Reference authorization still runs in the controller. The upload policy is read from the existing configuration (25 MB by default); the same PDF/JPG/JPEG/PNG/GIF/WEBP formats are advertised. Server MIME/extension validation, upload-origin checks, capacity checks, configured malware scanning, and randomized storage filenames remain authoritative and unchanged. File selections must be reattached after server validation redirects, as required by browser file-input security.

No frontend dependencies or CDN resources were added. Existing Bootstrap and font CDN usage remains as before. Dynamic chip and summary labels use `textContent`; PHP output retains escaping, including explicit escaping for the enhanced form action and cancel URL.

Organizational grouping was deferred: the existing recipient source exposes eligible parent departments, not a verified Central/Regional/Branch grouping suitable for this control.

## Verification

Commands:

```powershell
C:\xampp\php\php.exe tests/run.php
C:\xampp\php\php.exe -l app/views/documents/create.php
C:\xampp\php\php.exe -l app/views/documents/_create_form.php
C:\xampp\php\php.exe -l app/views/layout/header.php
node --check public/assets/dts-create.js
git diff --check
```

Results: **50 passed, 0 failed, 5 skipped** (baseline: 49/0/5). The skipped tests require isolated security databases. PHP syntax, JavaScript syntax, and diff whitespace checks passed.

The new regression check renders both original and enhanced forms for staff, division-manager, and parent-office branches. It compares every named field, type, value, checked state, required flag, reference option/selected value, and textarea contents. It also checks escaping of a synthetic script-like title and presence of the expected role-specific recipient array.

Browser verification used synthetic fixtures because the operational application requires sign-in. No real documents or uploads were created. Checks covered:

- Department filtering, no-match messages, selected counts, removable chips, arrow/Space/Escape keyboard behavior.
- Reference filtering and single-value selection.
- Native required-field feedback and first-invalid-field focus.
- Restored selection chips alongside server errors and linked error summary.
- Rejection of a synthetic `.txt` attachment, selection of a synthetic `.pdf`, filename/size display, and removal/replacement.
- Disabled Create button and progress announcement on a valid fixture submission.
- Mobile offcanvas opening and closing.
- Layouts at 1366x768, 1920x1080, 768x1024, and 390x844. Tablet/mobile measurements showed no horizontal overflow.
- No browser console warnings or errors during the checked interactions.

For the same synthetic data, page height at 1366x768 fell from **1473px to 809px**, approximately **45% less page height**. Actual height depends on selected chips, errors, recipient names, and particulars. Sticky actions remain visible while the user scrolls.

Screenshots:

| View | Screenshot |
| --- | --- |
| Before, 1366px | [Before](screenshots/document-create/before-1366.jpg) |
| After, 1366px | [After](screenshots/document-create/after-1366.jpg) |
| After, 1920px | [Desktop](screenshots/document-create/after-1920.jpg) |
| After, tablet | [Tablet](screenshots/document-create/after-tablet.jpg) |
| After, mobile | [Mobile](screenshots/document-create/after-mobile.jpg) |

Limits: authenticated end-to-end creation/release, live department data, actual malware scanning, real drag/drop gestures, and screen-reader/automated WCAG certification were not exercised. The upload and workflow implementation remains unchanged; these operational checks should run with test accounts and disposable records in staging before nationwide deployment. The implementation targets accessible native semantics and focus behavior but does not claim complete WCAG certification.

## Rollback

Restore only `app/views/documents/create.php` and `app/views/layout/header.php` from the pre-enhancement revision. The original `_form.php` immediately restores the original Create workflow. Then remove the new `_create_form.php`, `dts-create.js`, and `dts-ui.css` if they are no longer referenced. Remove the new regression test/fixture and review documentation/screenshots only if desired. No database rollback or data migration is needed. Preserve unrelated Action Slip changes.

## Recommendations for the remaining modules

1. Apply the same spacing, border, focus, button, and feedback tokens to Edit Document, then consider consolidating the form markup after edit-specific regression checks.
2. Reuse recipient disclosures for Forward and Action Slips after checking each module's eligibility rules and payloads.
3. Standardize accessible flash messages, linked validation summaries, and submit-state handling across forms.
4. Validate shared shell changes with all account roles in staging, especially administration navigation and long user names.
5. If offline operation is required, plan a separate migration of the existing Bootstrap/font CDN dependencies to locally managed assets.

## Follow-up: dropdown icons, regional offices, and wide-screen alignment

- Replaced the text-glyph picker arrow with a shared local SVG chevron. THRU, TO, CC, managers, and document-reference controls now use the same artwork, size, and right alignment.
- Removed the centered 1120px form limit. The Create form now spans the content area and aligns with the page heading. At 1920px, browser measurements confirmed a 1680px form width, matching left alignment, identical computed chevron images, and no horizontal overflow. The 390px layout also had no horizontal overflow.
- Read-only inspection using the Apache-configured database connection found 12 eligible parent offices and one regional office: NFA Region 1 Office (ID 25, `office_level=department`). Rendering the enhanced view with those database results confirmed this regional office appears once in each THRU, TO, and CC control.
- The department query and routing validation were unchanged by the UI enhancement. Other regional offices are absent from the inspected departments table. This establishes a data/environment discrepancy; it does not establish when or why those records became absent. The legacy SQL export includes additional regions, but importing old rows without checking the intended database and related records would not be an appropriate UI fix. No database data was changed.
- Regression suite: 50 passed, 0 failed, 5 skipped. Browser screenshot capture was unavailable during this follow-up; the screenshots above document the initial enhancement, including its former centered width limit.
