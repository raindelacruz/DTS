# DTS shared design system

## Asset order

1. Existing Bootstrap CSS.
2. `dts-legacy.css`: the previous shared inline CSS, extracted without rewriting.
3. `dts-tokens.css`: accepted Create values and new shared semantic tokens.
4. `dts-ui.css`: preserved Create styling and previously accepted shell refinements.
5. `dts-components.css`: reusable primitives and adoption rules excluding Create content.

JavaScript loads existing Bootstrap, `dts-shell.js` and `dts-components.js`. Create continues using `dts-create.js`.

## Tokens

Accepted values: brand `#115e59`, hover `#0d4b47`, background `#f5f7f8`, surface white, ink `#172b3a`, muted `#526473`, border `#d6dfe3`, panel radius 8px, control radius 6px, controls 38px, sidebar 228px. Collapsed rail: 76px. Typography retains Plus Jakarta Sans/Arial/sans-serif.

The token file defines semantic foreground/background pairs for success, warning, danger, info and neutral, font sizes, line height, spacing, shadows, component height, transition duration and z-index. CSS media-query breakpoints remain literal 576/992/1200px; CSS custom properties cannot directly substitute into media queries.

## Presentation components

All partials live in `app/views/components`. They escape text and attributes. `ui.php` rejects unsafe action URLs and invalid field names. Components receive only the already authorized data/choices from the current view; they never decide permissions.

| Partial | Input variable | Purpose |
| --- | --- | --- |
| page_header.php | uiHeader | title, description, breadcrumbs and already-authorized links |
| section_header.php | uiSection | section id, number and heading |
| feedback.php | uiFeedback | semantic message and optional linked field errors |
| status.php | uiStatus | literal existing status label and caller-supplied presentation tone |
| selection.php | uiSelection | canonical named checkbox inputs, supplied options and restored selections |
| upload.php | uiUpload | canonical file input and the module's explicit upload policy |
| form_actions.php | uiActions | existing cancel destination, submit label and live progress region |

Use `.dts-section`, `.dts-header-actions`, `.dts-form-actions`, `.dts-empty-state`, `.dts-status-*` and `.dts-loading-indicator` as needed. Keep complete labels; do not communicate state with color alone. Existing Bootstrap modal/tooltip APIs remain authoritative.

## Opt-in interactions

`DtsUI.init(scope)` initializes components within an existing DOM scope. Initialization is idempotent.

- `data-dts-selection` adds search, count, clear, removable chips, outside-click closing and arrow/Space/Escape navigation to the server-rendered canonical checkboxes. Without JavaScript, native details/checkboxes remain usable; inactive search/clear controls stay hidden.
- `data-dts-upload` adds filename/size, removal, extension/size/empty-file feedback and single-file drop. The caller must supply accept/formats/max_bytes and should supply extensions. It must preserve required flags and attachment-retention hints. Client checks never replace MIME, scan, capacity, storage or authorization checks.
- `form[data-dts-form]` adds native inline validation feedback and duplicate-submit/progress handling. It respects canceled confirmation/submit handlers and keeps named submitters in the request payload. Existing module forms are not enrolled automatically.
- `data-dts-unsaved` additionally enables a navigation warning. Credential/token/challenge fields are excluded. Do not enroll authentication or protected administrative forms without their phase-specific review.
- Error summaries opt into focus via `data-dts-error-summary`. Links focus the original field IDs.

Field IDs must be unique. Use explicit `type="submit"` on submit controls. Status tones are presentation decisions; never rewrite stored status values.

## Shell

All authenticated pages receive `dts-app`. Create also retains `dts-create-page`; new content overrides explicitly exclude that class. The desktop collapse control is below navigation, leaving existing navigation/form alignment intact. Its preference is scoped to browser-tab sessionStorage, with safe fallback when storage is unavailable. Mobile navigation continues using Bootstrap offcanvas. Links retain visible tooltips and accessible names in collapsed mode. Skip navigation and aria-current are provided.

The original client pagination keeps ten rows per page and the same selector/data contract. Styling aligns it with server pagination without changing data loading. Existing native confirmation prompts remain unchanged. Modal focus enhancement uses Bootstrap shown events, preserves Escape behavior, and does not create new workflow dialogs.

## Remaining work

Phase 2 adds document form adapters, history layouts and presentation status mappings. Phase 5 adds authentication presentation. Phase 6 verifies sampled names, focus/keyboard behavior and shared text contrast under CSP. Human assistive-technology and staging sign-off remain release gates. Do not replace the accepted Create engine merely to remove duplication before an adapter has equivalent regression coverage.

## Document module adapters (Phase 2)

The dashboard/document views opt into dts-documents.css/js through dtsModule. Document Details additionally opts into dts-document-details.css/js. Create does not opt in. Shared selection options may include a group label; search hides headings with no matching options. Edit reference search filters the existing native select without replacing its name/value, and particulars grow with content.

Detail upload decoration retains each original input's name, accept and required attributes, derives the extension list from accept, and receives the existing maximum-size constant from the view. Client feedback supplements existing server controls. Original delegation selection/validation/confirmation is retained in the detail asset.

Shared submit progress uses a task boundary so later validation/confirmation listeners can cancel submission before controls are disabled. Error summaries focus the first existing invalid field, falling back to the summary. These opt-in behaviors do not initialize the accepted Create engine.

## Action Slip adapters (Phase 3)

The three Action Slip views opt into dts-action-slips.css/js through dtsModule=action-slips. They reuse shared headers, semantic status presentation, section/error styles and opt-in submit/upload helpers. Original named controls, target visibility, division filtering and recipient validation remain authoritative; the extracted scripts keep those behaviors instead of replacing their workflow-specific selectors.

File decoration wraps each original file input and its implicit label together when applicable, preserving label association, name, required and accept. It supplies the existing maximum-size constant to the shared helper. Long file-format hints wrap inside narrow panels; grid children permit shrinking so the controls do not widen the page. Details keeps Pending Action By prominent and places history under metadata, beside individual action/review panels. Each completion/return form remains separate with its original target fields.

## Administrative presentation (Phase 4)

The five user/department administrative views opt into dts-administration.css through dtsModule=administration. No new JavaScript asset is required. Headers, feedback, headings and status labels use shared presentation components/styles. User Details retains each protected form and its original adminActionInputs call; its markup/helper, challenge generation, fields, autocomplete/pattern/required constraints and native confirmations are unchanged. Protected forms do not opt into generic form snapshots or submit-state helpers.

Department forms use the existing opt-in form helper; only Add Department requests the unsaved warning. A module feedback partial maps original form-state error keys to the original field IDs. Division/unit row inputs retain their form attributes and row form IDs; accessible labels identify the office and field without introducing named controls. Native validation and external input ownership remain authoritative. Tables scroll within their panels, and unit release remains a read-only Disabled status.

## Session/public presentation (Phase 5)

Standalone authentication, verification and server-error views load public_head.php: local tokens, dts-auth.css and dts-auth.js. public_brand.php uses the existing local NFA logo. These partials do not initialize sessions, query notifications, invoke controllers or expose authenticated-shell content. Existing login/register font references are retained; no new external dependency is introduced. The 500 view is required only after the existing error logging and HTTP 500 status.

Profile opts into dts-profile.css and the same presentation helper through dtsModule=profile. Native profile/password/authentication forms remain independent and outside generic form snapshots/progress handling. dts-auth.js reads markup to associate existing errors, set semantic message roles and focus the existing autofocus/invalid/error target. It does not read credential values, store form state, intercept submissions, make requests or alter validation policy. MFA code errors are associated with the original autofocus field. The original inline password visibility, registration office mapping and local QR scripts remain intact.

All original reset/invitation/remember-device/manual-key/QR display branches remain authoritative. Verification retains six public fields and the original authorized extension fields; styling must never decide document access. The generic server-error view displays only the original safe copy and Continue destination.

## Final QA adjustments (Phase 6)

Removed the Google Fonts links that the existing CSP blocked; the font stack and policy remain unchanged. The system fallback matches the accepted Create form under CSP. Returned/Cancelled statuses use the supported error tone in both document and Action Slip partials. Generated Action Slip numbers retain readonly/unnamed semantics and now have an associated label. No new dependency or business rule was introduced.
