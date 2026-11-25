# DTS UI/UX changelog

## 25 November 2026 — Phase 6

- Removed inactive Google Fonts links blocked by the existing CSP; retained the shared font stack/system fallback and unchanged policy. Accepted Create geometry/colors matched at all six sizes.
- Corrected Returned/Cancelled Action Slip badges to the shared error tone and associated the generated tracking-number label with its readonly field.
- Added a semantic status regression test. Default suite: 61 passed/five database-dependent skips. Clean committed candidate with a disposable loopback MariaDB instance: 66 passed, zero failed, zero skipped.
- Rechecked 45 fixture screens at six sizes under the real CSP: 270 passed with no page overflow, viewport mismatches, sampled unlabelled visible controls or console errors/warnings. Verified keyboard navigation and eight shared text contrast pairs.
- Added a standard-library packaging/QA tool, source-preservation evidence, final screenshots and staging/deployment checklist.
- Built a committed upgrade candidate with locked PHP dependencies, prebuilt frontend assets, per-file manifests and ZIP checksums, plus a rollback archive targeting the accepted Create baseline. SQL dumps, operational data, secrets, logs, uploads, Git metadata, node_modules and unrelated working changes are excluded.
- Left existing SQL dumps and unrelated Pending Action By changes untouched. Temporary database instances were stopped/removed. An unused source scratch folder remains outside the package after automatic approval review blocked its removal.
- Corrected legacy bootstrap/deployment documentation so operational SQL dumps are not described as clean seed files.
- Local QA/package preparation is complete; production/staging operator sign-off and deployment remain separate gates.

## 25 November 2026 — Phase 5

- Standardized profile, login, registration, MFA challenge/setup, reset request/completion, document verification and the generic server-error presentation using shared local tokens and baseline styling.
- Added public head/brand partials without authenticated-shell queries, standalone auth CSS, scoped profile CSS and presentation-only error associations/focus. Added explicit labels to previously unlabeled reset/profile controls.
- Retained all native form payloads, CSRF contexts, required/autocomplete/pattern constraints, remember-device defaults, invitation/reset branches and QR/manual-key guards. Existing inline password-toggle, office-mapping and QR scripts match after newline normalization.
- Preserved the exact public/authorized verification field sets. Development reset links remain hidden in production mode.
- Extracted only the generic 500 HTML into errors/server.php; retained the front controller's headers, session setup, exception handling, logging, redirects and HTTP 500 status.
- Added 33 baseline state contracts and public/production/error-prefix boundary tests. Full suite: 60 passed, zero failed, five isolated-database skips. All 114 responsive checks passed; saved eighteen desktop before/after and three mobile images.
- Accepted Create, auth controllers/helpers, unrelated Pending Action By work and database content remain unchanged. No real authentication/account mutations or deployment performed.
- Phase 6 requires explicit approval.

## 25 November 2026 — Phase 4

- Standardized the five existing user/department administrative views using shared headers, sections, statuses, feedback and a conditionally loaded administration stylesheet.
- Added direct account/department name links, accessible filter/row input labels, a local access-history link and department-specific error summaries.
- Placed MFA recovery beneath account details while retaining all separate protected submissions and the unchanged administrator identity helper. Protected forms remain outside generic form snapshots/progress handling.
- Preserved department/division/unit codes, relationships, disabled unit release labels, table pagination and native external form associations. Department forms opt into existing submit/error helpers; only Add Department opts into the unsaved warning.
- Added 78 baseline contract cases and escaping/association checks. Full suite: 58 passed, zero failed, five isolated-database skips. All 60 responsive checks passed; saved ten desktop before/after and two mobile review images.
- Existing Create Document, backend/security code and unrelated Pending Action By work remain unchanged. No operational mutations or deployment performed.
- Phase 5 requires explicit approval.

## 25 November 2026 — Phase 3

- Standardized the Department Action Slip list, New/Draft form and details using the approved shared headers, tokens, statuses, sections, feedback, uploads and form actions.
- Preserved list calculations, filter contracts, Pending Action By values and role/workflow conditions. Moved history beneath metadata alongside review actions on desktop and retained mobile stacking/table scrolling.
- Retained all individual review forms, assignment IDs, completion types, required inputs, upload formats and original recipient behavior; extracted existing interaction scripts into a conditionally loaded asset.
- Added accessible filter labels, error-summary focus, attachment feedback and a local Actions link.
- Added 124 synthetic role/state contracts and escaping checks. Full suite: 56 passed, zero failed, five isolated-database skips. Reviewed six responsive sizes, corrected file-panel overflow, and saved before/after desktop plus mobile images.
- Accepted Create Document and backend/security/storage implementations remain unchanged. Existing uncommitted Pending Action By changes remain separate from this commit.
- Phase 4 requires explicit approval; no deployment performed.

## 25 November 2026 — Phase 2

- Standardized Dashboard's four existing metrics and document list filters/tables without changing their source calculations or GET contracts.
- Made document titles direct links while retaining existing row actions.
- Adapted Edit and Forward to shared sections, grouped recipient selection, reference search, upload feedback and form actions.
- Reorganized Document Details into metadata/routing/history and an authorized action column; added an in-page Actions link and retained original workflow guards, forms, confirmation prompts and attachments.
- Scoped module assets to these screens; accepted Create form, engine and baseline styles remain byte-identical.
- Fixed shared submit progress to wait for later synchronous validation/confirmation handlers; invalid delegation remains usable.
- Added 57 role/state form-contract comparisons, escaping/count checks, synthetic review fixtures and desktop/mobile screenshots.
- Completed 54 passing tests, five isolated-database skips, 103 PHP syntax checks and five JavaScript syntax checks. No database or operational records changed.
- Phase 3 requires explicit approval.

## 25 November 2026 — Phase 1

- Created feature/dts-systemwide-uiux without discarding existing modifications.
- Captured the complete pre-Phase-1 changed/untracked baseline outside the repository.
- Extracted legacy shared CSS and existing client pagination into local assets.
- Centralized accepted tokens and added shared semantic/type/spacing/layer tokens.
- Standardized the authenticated shell and reusable basic controls, tables, feedback, statuses and Bootstrap dialog chrome.
- Added desktop collapse with browser-tab preference, accessible navigation names/current state and skip navigation.
- Added escaped presentation partials and opt-in interaction helpers.
- Preserved Create form/script and all existing workflow/authorization/security contracts.
- Added role-navigation and escaping regression checks; reviewed synthetic browser behavior at six sizes.
- Deferred module-specific restructuring and Phase 2 until explicit approval.

Existing unrelated Action Slip changes remain outside the modernization commits.
