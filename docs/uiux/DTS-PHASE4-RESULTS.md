# Phase 4 review — User and department administration

Implemented on 25 November 2026 on feature/dts-systemwide-uiux after approval of Phase 3 ab71afe. Phase 5 remains subject to explicit approval.

## Result and preservation

The existing User Management list, User Details, Department Management list, Add Department and department details views now follow the shared Create-based design system. Headers, section headings, panels, status presentation, feedback and responsive spacing are aligned. Account/department names link directly to their existing details routes; existing View links remain. User Details adds a local access-history link and places MFA recovery below the account summary. All existing review notes and identity-verification guidance remain visible.

Every password, role, status, department and MFA-recovery submission remains a separate native form with the original destination, CSRF input, adminActionInputs action/target/recovery arguments, identity fields, required constraints, autocomplete settings and confirmation handler. Protected user forms do not opt into generic form snapshots/progress helpers. The actual administrator identity helper is unchanged. No password, account access, MFA enrollment or real challenge was changed or exercised through the browser.

Department views retain all field names, values, option selections, maxlengths, codes, IDs, counts, parent/division IDs, release restrictions and native external input/form associations. Each division/unit Save still owns its three associated row inputs. Unit release remains Disabled, with no new toggle. Existing table and server pagination remain intact. Form-state errors gain a shared summary linked to the existing field IDs; the submitted values and validation policy do not change. Department forms opt into existing submit/error helpers; only Add Department uses the unsaved warning.

The phase changes five module views and the conditional shared-header CSS reference, adds a department feedback partial and administration stylesheet, and supplies tests/docs/images. It does not change controllers, models, routes, schema, authentication, authorization, administrator verification, CSRF, MFA, auditing, notifications or upload/storage logic. Profile/authentication/verification are deferred to Phase 5. No standalone Add User, permission editor or configuration page was introduced. No dependencies were added, no operational records were mutated and nothing was deployed.

## Verification

| Check | Result |
| --- | --- |
| Full PHP test runner | 58 passed, zero failed, five skipped |
| PHP syntax | 109 files passed |
| JavaScript syntax | Six existing local DTS scripts passed; no new JavaScript added |
| Administrative baseline contracts | 78 matched |
| Existing document and Action Slip contracts | 57 and 124 matched; accepted Create test passed |
| Escaping and form ownership | Passed; 12 external division/unit controls retained their forms |
| Protected form enrollment | Zero forms enrolled in generic snapshot/progress helpers |
| Responsive browser matrix | Ten fixtures × six sizes: 60 passed without horizontal page overflow |
| Browser console | No errors/warnings observed in the responsive matrix |

The 78 synthetic cases include 64 User Details combinations of target role, active/inactive status, administrator-security enabled/disabled, target MFA enabled/disabled and registration review present/absent, plus list/empty/error/feedback office cases. All render under a synthetic administrator session. They compare canonical form destinations/methods/enctypes/handlers, named controls and required/disabled/readonly/checked/multiple constraints, password/code patterns and autocomplete, restored values, option selection, external form attributes/IDs, submitter contracts, table cells and earlier link destinations. The fixture evaluates the real adminActionInputs function with a synthetic challenge provider and compares its action/target calls. It does not authorize real operations or prove backend security integration. Normal tests read committed golden data and do not require historical Git objects; before-image/record mode uses ab71afe.

Browser checks confirmed division-row Save submitted its own name/code/email/CSRF/parent_id, unit-row Save submitted its own fields/CSRF/division_id, and Add Unit submitted only its own restored fields and CSRF. Clearing an external unit-code input retained native required validation, focused the input and left Save enabled. Department and unit error summaries focused code and new_unit_3_code respectively while retaining RESTORE. User Details rendered all five protected forms with their own identity fields, and the source/contract checks retain native confirmation handlers. All browser POSTs went only to a synthetic loopback capture router, never to DTS controllers.

Sizes: 1920×1080, 1366×768, 1024×768, 768×1024, 390×844 and 360×800. Fixtures: User Management, protected User Details, registration review, security-disabled User Details, Department Management, Add Department, department details, department errors, unit errors and empty department details. At 1366×768, the protected User Details fixture height decreased from 2383px to 2098px; department details changed from 1501px to 1538px as labels/sections were standardized. These are synthetic layout measurements, not production performance claims.

## Review images

Ten desktop before/after images for all five views and two mobile after images are in screenshots/phase4. All data and identity challenges shown are synthetic.

![User Details](screenshots/phase4/users-show-after-desktop.jpg)

![Department details](screenshots/phase4/departments-show-after-desktop.jpg)

![Mobile account details](screenshots/phase4/users-show-after-mobile.jpg)

## Reproduction, limits and recovery

Run `C:\xampp\php\php.exe tests/run.php`. Generate review pages with `C:\xampp\php\php.exe tests/support/admin_ui_fixture.php <temporary-output-directory>` and serve that directory on loopback with its generated router.php. The fixture is CLI-only, supplies synthetic sessions/data/challenges and never boots the application or accesses the database. Existing links preserve real application destinations; use only the synthetic department forms during capture review and leave protected account operations unsubmitted.

The five skipped tests require isolated security/administrative databases. Staging authorization and reauthentication, real registration-review transitions, concurrency/replay/audit failure behavior, real credentials/MFA and assistive-technology audits remain outside these presentation fixtures. Existing shared-shell role-navigation tests pass; controllers remain authoritative for admin-only access.

Accepted Create source/assets, profile, administrator identity helper and the three preexisting Pending Action By edits match the pre-phase hashes. The unrelated changes remain unstaged. See DTS-ROLLBACK-GUIDE.md for the phase-scoped revert and pre-Phase-4 snapshot. Review Phase 4 before authorizing Phase 5 profile/authentication/verification/error presentation.
