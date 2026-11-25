# DTS page and interface inventory

The Phase 0 baseline contained 30 views/partials and eight controllers. Phase 1 adds eight presentation components; no operational pages were added.

Phase 6 inventory: 46 PHP views/partials, eight unchanged controllers, ten DTS stylesheets and seven DTS interaction scripts. The added generic error view extracts existing front-controller HTML. New module/status/feedback/public-layout partials reuse existing routes. The three legacy document templates remain inactive as documented below; no Reports, Add User or configuration interface was introduced.

| Source | Forms | Tables | Scope |
| --- | ---: | ---: | --- |
| `app/views/action_slips/create.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/action_slips/index.php` | 1 | 1 | Existing operational/authentication/shared view |
| `app/views/action_slips/view.php` | 22 | 1 | Existing operational/authentication/shared view |
| `app/views/auth/forgot_password.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/auth/login.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/auth/mfa.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/auth/mfa_setup.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/auth/register.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/auth/reset_password.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/components/feedback.php` | 0 | 0 | Shared presentation component |
| `app/views/components/form_actions.php` | 0 | 0 | Shared presentation component |
| `app/views/components/page_header.php` | 0 | 0 | Shared presentation component |
| `app/views/components/section_header.php` | 0 | 0 | Shared presentation component |
| `app/views/components/selection.php` | 0 | 0 | Shared presentation component |
| `app/views/components/status.php` | 0 | 0 | Shared presentation component |
| `app/views/components/ui.php` | 0 | 0 | Shared presentation component |
| `app/views/components/upload.php` | 0 | 0 | Shared presentation component |
| `app/views/dashboard/index.php` | 0 | 0 | Existing operational/authentication/shared view |
| `app/views/departments/create.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/departments/index.php` | 0 | 1 | Existing operational/authentication/shared view |
| `app/views/departments/show.php` | 5 | 2 | Existing operational/authentication/shared view |
| `app/views/documents/_create_form.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/documents/_form.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/documents/attachment.php` | 0 | 0 | Legacy template; active routes use view.php/source stream |
| `app/views/documents/create.php` | 0 | 0 | Existing operational/authentication/shared view |
| `app/views/documents/edit.php` | 0 | 0 | Existing operational/authentication/shared view |
| `app/views/documents/forward.php` | 1 | 0 | Existing operational/authentication/shared view |
| `app/views/documents/incoming.php` | 1 | 1 | Existing operational/authentication/shared view |
| `app/views/documents/index.php` | 1 | 1 | Existing operational/authentication/shared view |
| `app/views/documents/outgoing.php` | 1 | 1 | Existing operational/authentication/shared view |
| `app/views/documents/show.php` | 0 | 0 | Legacy template; active routes use view.php/source stream |
| `app/views/documents/view.php` | 19 | 2 | Existing operational/authentication/shared view |
| `app/views/layout/footer.php` | 0 | 0 | Existing operational/authentication/shared view |
| `app/views/layout/header.php` | 3 | 0 | Existing operational/authentication/shared view |
| `app/views/users/index.php` | 1 | 1 | Existing operational/authentication/shared view |
| `app/views/users/profile.php` | 2 | 0 | Existing operational/authentication/shared view |
| `app/views/users/show.php` | 5 | 1 | Existing operational/authentication/shared view |
| `app/views/verification/verify.php` | 0 | 0 | Existing operational/authentication/shared view |

## Embedded interfaces

Document Details: release/cancel/receive; returns, corrections and re-release; manager receipt; THRU clearance; CC note; staff/unit delegation; internal receipt/completion/confirmation/return; unit confirmation/return; routing/history/attachment history. Forward is a separate view.

Action Slip Details: draft finalization; department/division/unit receipt/delegation; staff start/completion; unit/division/department completion; assignment-specific confirmation/return; reassignment/close; instructions/remarks/event attachments. Pending Action By is retained.

User Details: role/status/office/password/MFA recovery, administrator identity confirmation and access-change history. Profile: identity display, email and password changes. Department Details: department/division/unit editing and addition.

Authentication: invitation/eligibility/review, MFA enrollment/challenge/remember-device choice, reset disabled/requested/expired/invalid states, login lockout and session-expiration feedback. Verification: public/authorized/invalid branches.

## Other surfaces

public/index.php: generic 500 response and safe validation/authorization/not-found redirects. helpers/auth_helper.php: administrator identity fields and server pagination. Header: notification read/readAll and logout. Document/Action Slip endpoints: authorized streams and gated print behavior. public/health.php: JSON contract.

No standalone Reports, general Audit Log, System Configuration, Add User, dynamic permission editor, account-unlock or trusted-device management pages were found. Do not introduce them under UI-only authorization.

Roles: Administrator, Manager, Staff, Custodian. Existing controllers/models remain authoritative for office/workflow access.
