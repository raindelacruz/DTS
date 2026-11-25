# DTS wireframe catalogue

Phase 0 provided 42 synthetic pages/states with desktop/mobile presentation. These remain design proposals for the phased plan, not implemented future phases.

Desktop: accepted compact shell, full content width, responsive columns and compact operational tables. Mobile: stacked fields, offcanvas navigation and contained table scrolling without hiding important information.

| Interface | Existing route/surface | Access | Proposed components | Preserve / verify |
| --- | --- | --- | --- | --- |
| Global header, sidebar and notifications | Shared authenticated layout | Administrator / Manager / Staff / Custodian | Header · collapsible sidebar · notification disclosure | Role-based navigation; POST logout; notification ownership; active route |
| Dashboard | /dashboard | All authenticated roles | Page header · compact KPI cards · existing navigation | Keep the four existing calculations and their current scope |
| Documents | /documents | Authenticated; controller-scoped records | Filter toolbar · document table · status · pagination | Existing filter parameters, server pagination and visibility |
| Incoming documents | /documents/incoming | Authenticated; recipient-scoped records | Filter toolbar · document table · status · pagination | Receiving permissions and existing statuses |
| Outgoing documents | /documents/outgoing | Authenticated; controller-scoped records | Filter toolbar · document table · status · pagination | Release and clearance states; date columns |
| Create Document — accepted reference | /documents/create | Existing authenticated eligibility | Numbered sections · reference picker · recipients · upload · actions | Accepted page retained; no redesign |
| Edit Document | /documents/edit/{id} | Authorized owner of an editable draft | Accepted form patterns · existing-file hint · Save action | Draft ownership; all original request fields; blank upload keeps current file |
| Document Details | /documents/show/{id} | Authorized office/personal viewer; state-specific actions | Metadata · routing · action panel · chronological history | Every original action gate, routing field and attachment history column |
| Forward Document | /documents/forward/{id} | Eligible parent-office manager; existing guards | Recipient picker · action fields · confirmation | Eligible recipients; action types; one original POST contract |
| Document return / correction | /documents/show/{id} — existing action forms | State-authorized receiving/releasing user | Action panel · inline validation · confirmation | Return eligibility and separate corrected-attachment submission |
| Document delegation / staff completion | /documents/show/{id} — existing action forms | Eligible manager / assigned staff | Recipient picker · upload · contextual action | Delegation and completion remain separate forms; example fields represent alternate states |
| Attachment links and authorized streams | /documents/attachment / source / download / internalAssignmentAttachment/{id} | Existing document/output authorization | Existing attachment link · browser preview/download | Keep browser stream behavior; no direct storage URLs; QR print remains gated |
| Action Slip listing | /actionSlips | All authenticated roles; scoped visibility | Filters · accountability column · table · status | Pending Action By values stay unchanged; server pagination retained |
| Action Slip creation — manager | /actionSlips/create | Eligible manager | Information · instructions · recipients · upload | Date/action/deadline/receiving-level rules and distinct upload policy |
| Action Slip creation — staff draft | /actionSlips/create | Staff draft branch | Compact information · required upload · draft action | Required attachment and existing hidden draft values |
| Action Slip Details | /actionSlips/show/{id} | Existing slip/assignment authorization | Accountability banner · metadata · instruction · history | Pending personnel, parallel assignments and every history field |
| Action Slip draft finalization | /actionSlips/show/{id} → finalizeDraft | Eligible manager viewing a staff draft | Numbered sections · recipients · contextual actions | Finalization differs from arbitrary editing; preserve hidden values and recipients |
| Action Slip delegation | /actionSlips/show/{id} — delegation forms | Eligible department/division/unit manager | Recipient disclosure · selected chips · confirmation | Separate existing recipient modes; no new hierarchy or workflow steps |
| Action Slip completion / review | /actionSlips/show/{id} — completion/review forms | Assigned staff/unit and eligible reviewing manager | Completion upload · target-specific confirmation · history | Completion, confirm and return are alternate states with separate forms and assignment IDs |
| User Management | /users | Administrator only | Filter toolbar · user table · server pagination | Existing name/ID, department and role filters; no unsupported account actions |
| User Details / account administration | /users/show/{id} | Administrator only | Account summary · separate action disclosures · history table | Reauthentication, recovery reference, self-protection and access history |
| Administrator identity confirmation | adminActionInputs() inside protected user actions | Administrator; configuration-dependent | Protected fieldset · validation · confirmation | Fresh action/target-bound challenge; required recovery reason; never cache secrets |
| Department directory | /departments | Administrator only | Compact directory table · Add Department action | Existing columns and client pagination; no new backend filters |
| Add Department | /departments/create | Administrator only | Compact form section · inline errors · action bar | Unique names/codes, existing field names and form state |
| Department edit / organizational structure | /departments/show/{id} | Administrator only | General information · divisions table · expandable unit rows | Keep department → division → unit relationships and codes |
| Add / edit division | /departments/show/{id} → addDivision / updateDivision | Administrator only | Inline organizational form · validation · actions | Parent ID and original separate form contracts; no new route |
| Add / edit unit | /departments/show/{id} → addUnit / updateUnit | Administrator only | Expandable unit section · inline form · validation | Division parent; unit release restriction; original form IDs |
| My Profile | /users/profile | Current authenticated account | Account identity · email form · feedback | Only email is editable; preserve server checks |
| Change Password | /users/profile → updatePassword | Current authenticated account | Security form · policy hint · inline errors | Current-password verification, policy, session version and CSRF |
| Login | /auth/login | Unauthenticated / authentication challenge states | Brand header · labeled inputs · show-password toggle | Throttle, generic errors, account state and MFA redirect behavior |
| Registration — existing account creation | /auth/register | Eligible registrant; invitation rules when enabled | Identity · assignment · password form · feedback | Eligibility, invitation checks, review and duplicate-identifier protection |
| MFA verification / trusted-device choice | /auth/mfa | Valid MFA challenge for an active account | Code input · remember-device checkbox · generic error | Challenge binding, code replay rules and trusted-device cookie scope |
| MFA enrollment | /auth/mfaSetup | Authorized active enrollment challenge | Provisioning placeholder · code · remember-device choice | Private provisioning data shown only in genuine enrollment; preview uses placeholder |
| Forgot Password | /auth/forgotPassword | Unauthenticated; configured reset policy | Labeled email · feedback · login link | Enumeration-resistant response; production hides development reset links |
| Reset Password | /auth/resetPassword/{token} | Valid reset token; expired/invalid state supported | Password form · invalid-token state · feedback | Single-use token, password policy, expiry and session invalidation |
| Account lockout / expired session / access denied | Existing login/redirect flash states | Affected current authentication flow | Existing message region · return navigation | Keep original generic messages, redirects and timing; no new lock/unlock feature |
| Document Verification — public | /document/verify/{token} or /verification/verify/{token} | Public; existing basic-details branch | Verification status · permitted metadata | Only currently public fields; extended details remain guarded |
| Document Verification — authorized / invalid | /verification/verify/{token} | Existing authorized viewer / invalid-token branch | Status · existing extended metadata · invalid state | Actual full-details guard; invalid state must expose no record |
| Application error page | public/index.php — uncaught exception response | Public or authenticated; current safe continuation | Branded error panel · Continue | HTTP 500, safe message, logging and safe destination preserved |
| Existing confirmations / feedback / empty states | Shared states across existing views | Same guard as the triggering action | Confirmation · field summary · empty state · loading state | No auto-confirmation; no lost form fields; focus restored on cancel |
| Legacy templates — inventory only | documents/show.php and documents/attachment.php | No active custom screen to add | No redesign or route activation proposed | show route uses view.php; attachment route currently streams source immediately |
| Health endpoint — inventory only | /health.php | Existing deployment access policy | Machine-readable endpoint; no visual replacement | JSON/status-code contract retained; no configuration dashboard proposed |

Differences from older views: concise information groups replace decorative/nested panels; forms adopt accepted controls; table columns and all history fields remain; actions stay state-specific. The Create page is retained. No new metrics, workflow calculations, account states, permissions or organizational relationships are proposed.
