# DTS UI/UX regression results

Final Phase 6 results: [DTS-PHASE6-RESULTS.md](DTS-PHASE6-RESULTS.md). Committed candidate 72ea44d passed **66 tests, zero failures, zero skips** with RUN_SECURITY_DB_TESTS=1 on a new loopback-only MariaDB instance. The default suite remains 61 passes/five opt-in skips. Final CSP/browser matrix: 270 checks, zero overflow/viewport/name findings and zero console errors/warnings. See evidence/phase6 for exact output, provenance and limits.

Phase 5 results: [DTS-PHASE5-RESULTS.md](DTS-PHASE5-RESULTS.md). The suite now has 60 passes, zero failures and five isolated-database skips. Added 33 session/public presentation contracts and production reset-link, verification privacy, escaping and front-controller prefix checks. Earlier phase results remain historical.

Phase 4 results: [DTS-PHASE4-RESULTS.md](DTS-PHASE4-RESULTS.md). The suite now has 58 passes, zero failures and five isolated-database skips, including 78 administrative form/table/helper contracts and external row-input ownership checks. Earlier phase results below remain historical.

Phase 3 results: [DTS-PHASE3-RESULTS.md](DTS-PHASE3-RESULTS.md). The suite now has 56 passes, zero failures and five isolated-database skips, including 124 Action Slip role/state contract cases. Phase 1/2 evidence below remains historical.

Phase 2 results are recorded in [DTS-PHASE2-RESULTS.md](DTS-PHASE2-RESULTS.md): 54 passing tests, five isolated-database skips, 57 role/state contract cases, 103 PHP syntax checks, five JavaScript syntax checks, responsive reviews and screenshots. The Phase 1 results below remain historical evidence.

Date: 25 November 2026. Browser tests used synthetic CLI-rendered HTML; no authenticated operational records were created.

## Automated

- Existing baseline: 50 passed, 0 failed, 5 skipped.
- Phase 1 suite: **52 passed, 0 failed, 5 skipped**.
- Added checks render all four roles over nine navigation routes: administrative links remain admin-only, active route labels are correct, logout remains POST with a CSRF field, and skip navigation is present.
- Component checks verify escaping of hostile labels/errors and rejection of javascript/protocol-relative/backslash URLs.
- The existing Create view test still compares canonical controls/values/required flags/restored selections for staff, manager and parent-office branches.
- JavaScript syntax: dts-create.js, dts-shell.js and dts-components.js passed.
- PHP syntax: **98 application/helper/test/public PHP files passed**, with no failures.
- Scoped diff whitespace checks passed.
- Extracted legacy CSS exactly matched the original inline block. SHA-256/source checks confirmed the accepted Create form/script and all three unrelated Action Slip files remained unchanged.

## Browser

| Check | Result |
| --- | --- |
| Accepted Create comparison | Measured control/section geometry, typography, borders, foregrounds and backgrounds matched the saved pre-Phase-1 baseline at all six sizes when pages were loaded at the same size |
| Responsive sizes | 1920x1080, 1366x768, 1024x768, 768x1024, 390x844, 360x800 |
| Horizontal page overflow | None in the checked Create/shared-component fixtures |
| Desktop collapse | Expanded sidebar collapses to 76px, aria-expanded changes, expansion restores it |
| Mobile navigation | Existing offcanvas opens and closes |
| Selection | Search hid nonmatches, regional option selected, chips/count retained canonical checkbox values, Escape returned focus |
| Required validation | Empty title prevented submit and focused the input with inline feedback |
| Canceled submit | Fixture capture prevented navigation; shared submit handling left the action enabled |
| Named submitter | Synthetic POST preserved decision=save, title/type, csrf_token and recipient_ids[] |
| Client pagination | Twelve rows displayed 1-10 then 11-12; boundary buttons updated |
| Modal | Remarks gained focus after shown, Escape closed, focus returned to opener |
| Upload feedback | Unsupported synthetic .txt rejected; removal cleared error, file summary and invalid state |
| Browser console | No errors/warnings observed during successful checks |

The initial bulk resize comparison differed by 7px because the accepted textarea auto-resizes at page load. Repeating both versions with identical load dimensions yielded matching measurements at all six sizes; no Create code change was needed.

Screenshots: [shared desktop](screenshots/phase1-components-desktop.jpg), [shared mobile](screenshots/phase1-components-mobile.jpg), [Create baseline](screenshots/create-before-phase1.jpg), [Create after](screenshots/create-after-phase1.jpg). These contain synthetic data only. Viewport screenshots were saved after a full-page capture attempt timed out.

## Limits

Five security database-dependent tests remain skipped. Live authentication/role/department transactions, actual malware scanning, real drag/drop gestures, screen-reader testing, formal WCAG certification, production performance and full operational module regression were not performed. These remain staging/phase-specific gates. Module-specific inline styles have not yet been removed. The authentication screens retain their existing styling until Phase 5.

## Reproduce synthetic shell checks

Run `php tests/support/ui_shell_fixture.php <absolute-output-directory>` to generate the component gallery and one shell page for each role. Serve only that synthetic directory through a loopback development server. The fixture is CLI-only, replaces notification loading with empty synthetic data, and never connects to a database. It does not bypass real application authentication.

The normal gallery cancels submission after capturing its synthetic payload. The named-submitter browser check used a temporary loopback-only PHP capture endpoint; it did not post to a DTS controller. Create before/after pages used the same current form body and the saved pre-Phase-1 header/assets. Compare initial page loads at identical viewport sizes because the accepted textarea expands at initialization.
