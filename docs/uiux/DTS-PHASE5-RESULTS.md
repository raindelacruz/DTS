# Phase 5 review — Profile, authentication, verification and errors

Implemented on 25 November 2026 on feature/dts-systemwide-uiux after approval of Phase 4 5799570. Phase 6 system-wide quality assurance/release packaging remains subject to explicit approval. No existing standalone reporting interface was found in the approved inventory; none was introduced.

## Result and preservation

Profile, six standalone authentication views (login, registration, MFA challenge/setup and reset request/completion), document verification and the existing generic server-error page now follow the accepted shared tokens and presentation. Local public head/brand partials supply styles and the existing logo without authenticated-shell queries. Profile retains the application shell and gains section headings, explicit field labels, compact panels and scoped styles.

All native authentication/profile forms retain their names, destinations/methods, CSRF contexts, values/restoration, required/disabled/readonly constraints, password minimums, code patterns, autocomplete settings and remember-device defaults. They do not opt into generic snapshots/progress handling. The new presentation helper associates existing error messages and focuses existing autofocus/invalid/error targets; it does not read credential values, persist state, intercept submits, make requests or replace validation. Existing inline password visibility, registration office mapping and local QR scripts match the baseline after newline normalization.

Invitation fields and guidance remain conditional. Reset-disabled, request-result/development-link, valid/invalid/expired/unavailable completion states remain conditional with their original messages. Development reset URLs remain hidden when APP_ENV is production. MFA QR-image/fallback/manual-key and remember-device branches remain unchanged. No authentication, registration, reset, MFA, trusted-device, throttling, replay, session or enumeration policy changed.

Verification retains its exact six public fields (Document No., Title, Type, Origin Department, Created, Status) and original authorized-only Destination, Released and Particulars extension. No new field or document destination was exposed. The generic error page retains the original safe copy and session-sensitive Continue link. Only its HTML was extracted from public/index.php into errors/server.php; the normalized source prefix covering security headers, session setup, exception handling, logging and redirects is identical, and the explicit HTTP 500 status remains in place before rendering.

Auth/Users/Verification controllers, helpers, models, routes, configuration, schema and database content remain unchanged. The accepted Create implementation and three unrelated Pending Action By edits remain unchanged. No new dependencies were installed and nothing was deployed. Browser work used only synthetic HTML/session/challenge/document data; no real credentials, sign-in, registration, password reset or MFA/account changes were submitted.

## Verification

| Check | Result |
| --- | --- |
| Full PHP test runner | 60 passed, zero failed, five skipped |
| PHP syntax | 114 files passed |
| JavaScript syntax | Seven local DTS scripts passed |
| Session/public baseline contracts | 33 matched |
| Earlier document/Action Slip/admin contracts | 57, 124 and 78 matched; accepted Create test passed |
| Production reset-link boundary | Hidden in production fixture; visible only in the supplied development state |
| Verification boundary | Public private markers absent; authorized extension retained |
| Front-controller prefix and safe error links | Matched baseline |
| Responsive browser matrix | Nineteen fixtures × six sizes: 114 passed without horizontal page overflow |
| Browser console | No errors/warnings observed during the matrix |

The 33 states cover normal/error/feedback login, invitation/non-invitation/restored-error registration, MFA challenge/errors, setup QR-image/fallback/errors, reset disabled/sent/development/valid/invalid/expired/unavailable states, profile MFA/error/long states, public/authorized/invalid/long verification and anonymous/signed-in server-error destinations. Contracts compare all form controls (including unnamed/disabled display controls), payloads, CSRF contexts, options, constraints, submitters, prior links, verification values and original inline script hashes. Normal runs use committed golden data; before-image/record mode uses 5799570. These are presentation contracts, not backend authorization or cryptographic integration tests.

Browser checks verified the empty-password visibility toggle, registration office validity/mapping, native required MFA validation and unchanged remember-device name/control, local QR SVG rendering, manual-key fallback state, first-invalid login/profile/password focus and ARIA error associations. A final check confirmed MFA errors describe the original focused code field. No successful credential/account operation was attempted.

Sizes: 1920×1080, 1366×768, 1024×768, 768×1024, 390×844 and 360×800. Nineteen fixtures include all nine views plus login/invitation/MFA/reset/profile/verification error or conditional states. At 1366×768, the synthetic registration fixture height decreased from 836px to 788px; profile remained within 768px. Measurements describe fixtures, not production performance.

## Review images

Eighteen desktop before/after images cover all nine views. Mobile after images cover login, profile and public verification, under screenshots/phase5. All data, reset URLs, MFA secrets and QR values in these fixtures are synthetic.

![Login](screenshots/phase5/auth-login-after-desktop.jpg)

![Profile](screenshots/phase5/users-profile-after-desktop.jpg)

![Public document verification](screenshots/phase5/verification-verify-after-mobile.jpg)

## Reproduction, limits and recovery

Run `C:\xampp\php\php.exe tests/run.php`. Render review HTML with `C:\xampp\php\php.exe tests/support/session_ui_fixture.php <temporary-output-directory>` and serve that directory on loopback with its generated router.php. The renderer is CLI-only and does not boot the application, access the database or create real challenges. Its router captures field names only. Existing navigation destinations remain real application links; stay on synthetic pages during presentation review.

The five skipped tests require isolated security/administrative databases. Fixtures do not replace real authentication/reset delivery, replay/concurrency/lockout/reauthentication/audit failure tests, production CSP, assistive-technology or staged authorization checks. The error fixture renders HTML under the fixture server; no live application failure was injected. HTTP 500 behavior was preserved by source review and the unchanged status/handler prefix, not by a production failure test. These remaining checks belong to approved Phase 6 planning.

See DTS-ROLLBACK-GUIDE.md for the phase-scoped revert and pre-Phase-5 snapshot. Review Phase 5 before authorizing Phase 6; deployment remains a separate gate.
