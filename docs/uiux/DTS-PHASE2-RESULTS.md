# Phase 2 review — Dashboard and document management

Implemented on 25 November 2026 on feature/dts-systemwide-uiux, following approval of Phase 1. Phase 3 is not authorized by this completion.

## Scope and behavior

Dashboard keeps its four controller-provided counts. Documents, Incoming and Outgoing share filters and table presentation, retain all GET names/selected values/columns/pagination, and add linked document titles. Edit and Forward use shared sections, recipient controls, upload feedback and action bars. Forward retains the original recipient grouping and existing department/action/instruction/deadline payloads.

Document Details places metadata, routing and tracking history beside the existing authorized actions at desktop widths, then stacks them below 992px. The Actions link provides a direct local destination. Tracking history retains its original ordering, values, attachment links and ten-row client pagination. Original action guards, form destinations, names, required flags, option values and confirmation prompts remain intact. Detail-only delegation CSS/JavaScript now resides in local module assets.

Shared updates are limited to optional selection groups, filtering empty group headings, first-invalid-field focus and waiting for synchronous module validation/confirmation before showing submit progress. The latter was corrected after browser testing found invalid delegation could leave a button disabled.

## Preservation evidence

- 57 golden contract cases recorded from Phase 1 d80faa5: 48 detail role/state cases, six Edit/Forward role cases and three list cases. Tests compare form method/action/enctype/handlers, canonical controls/values/options/required/accept/checked state, submitter contracts, history cells and prior link destinations. The committed golden file permits CI without historical Git objects.
- Existing Create contract test passes. create.php, _create_form.php, dts-create.js, dts-ui.css, dts-tokens.css and dts-legacy.css match the pre-Phase-2 SHA-256 manifest.
- Create's rendered control/section/action geometry, type and colors match the Phase 1 fixture at all six review sizes.
- No controller, model, route, schema, authentication, authorization, CSRF, MFA, audit, attachment-storage or scanning implementation changed. Database content was not modified.
- The three preexisting Action Slip changes match their snapshot hashes and remain outside this phase's commit.

## Verification

| Check | Result |
| --- | --- |
| PHP test runner | 54 passed, zero failed, five skipped |
| PHP syntax | 103 files passed |
| JavaScript syntax | Five local DTS scripts passed |
| Role/state form contracts | All 57 matched |
| Escaping/count/link presentation checks | Passed |
| Responsive checks | Eight fixture views at six sizes; no horizontal page overflow |
| Console review | No errors/warnings observed during responsive checks |

Sizes: 1920×1080, 1366×768, 1024×768, 768×1024, 390×844 and 360×800. Views: Dashboard, Documents, Incoming, Outgoing, Edit, Forward, Details and attachment correction. Details was rechecked after its final layout change. At 1366×768, synthetic Edit height decreased from 1154px to 898px; Details decreased from 2078px to 1797px. These are fixture-specific measurements, not production performance claims.

Browser interactions verified Edit reference/recipient selection and its loopback payload, Forward grouped search and its loopback payload, ten-plus-two history pagination, restored selections/error focus, and delegation validation recovery. A selected delegation reached the original browser confirmation; the automation reported an interrupted click and the page/button remained usable with no submission. Confirmation acceptance was not verified. All synthetic POST destinations were rewritten to a local capture endpoint; no operational forms were submitted.

## Screenshots

Desktop before/after pairs are in screenshots/phase2 for Dashboard, Documents, Edit and Details. Mobile after images cover Edit and Details. They use synthetic content and the actual shared layout/assets.

![Document list after](screenshots/phase2/documents-after-desktop.jpg)

![Document details after](screenshots/phase2/detail-after-desktop.jpg)

![Edit on mobile](screenshots/phase2/edit-after-mobile.jpg)

## Limits and next gate

The five skipped tests require isolated security/administrative databases and are not claimed as passed. Synthetic browser fixtures do not replace staging authentication, real role/data integration, malware scanning, mail delivery, or assistive-technology testing. No dependencies were added and nothing was deployed. Current region options are supplied by existing data; this phase does not create missing regional offices.

Reproduce the checks with `C:\xampp\php\php.exe tests/run.php`. Render isolated review pages with `C:\xampp\php\php.exe tests/support/document_ui_fixture.php <temporary-output-directory>`, then serve that directory on loopback. The fixture is CLI-only and supplies synthetic roles/data without database access. Existing links intentionally preserve application destinations; interact only with synthetic forms when reviewing.

See DTS-ROLLBACK-GUIDE.md for phase-scoped recovery and the local pre-Phase-2 snapshot. Review and approve Phase 2 before beginning Phase 3 Department Action Slip presentation.
