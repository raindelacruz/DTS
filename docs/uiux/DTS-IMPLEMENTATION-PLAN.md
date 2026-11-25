# DTS implementation plan

## Approval gates

| Phase | Scope | State |
| --- | --- | --- |
| 0 | Repository assessment, inventory, accepted design extraction, wireframes and risk plan | Approved |
| 1 | Shared tokens/components/application shell and regression testing | Approved; d80faa5 |
| 2 | Dashboard and document management | Approved; d78a713 |
| 3 | Department Action Slip presentation | Approved; ab71afe |
| 4 | Existing user/department administrative interfaces | Approved; 5799570 |
| 5 | Existing profile/authentication/verification/error interfaces; reporting only if an existing applicable interface is found | Implemented; awaiting review |
| 6 | System-wide quality assurance and release package | Requires explicit approval |

## Phase 1 changes

Modified: shared header/footer and token location in dts-ui.css. Added: dts-legacy.css, dts-tokens.css, dts-components.css, dts-shell.js, dts-components.js, eight PHP presentation components, synthetic shell/component fixture, shared UI regression tests and docs/uiux documentation/screenshots.

No controllers, models, routes, database schemas, security policies or operational module view bodies changed. The accepted Create form/script remain unchanged. Inline legacy shared CSS and pagination were relocated without rewriting. The existing font and Bootstrap resources are retained; no dependencies were installed.

## Phase 2 changes

Dashboard, Documents, Incoming, Outgoing, Edit, Forward and Document Details now use the shared presentation system. Create retains its approved implementation. See DTS-PHASE2-RESULTS.md for contracts, responsive evidence, limitations and rollback.

## Phase 3 changes

Preserved Pending Action By, parallel assignments and target-specific completion/return decisions while standardizing the three existing views and embedded forms. See DTS-PHASE3-RESULTS.md.

## Phase 4 changes

Standardized existing User Management, User Details and department list/create/details views. Retained separate protected submissions, the unchanged administrator identity helper and access-change history. Preserved division/unit external form associations, canonical values, codes, release restrictions and relationships. See DTS-PHASE4-RESULTS.md.

## Phase 5 changes

Standardized profile, six standalone authentication views, public/authorized document verification and the existing generic 500 page. Retained native forms, CSRF contexts, invitation/reset/MFA branches, public fields and existing interaction scripts. Extracted only the generic 500 HTML from the front controller into a view; security headers, redirects, logging and status handling remain unchanged. See DTS-PHASE5-RESULTS.md. Phase 6 remains gated on explicit approval.

## Future phases

Phase 6: complete system-wide quality assurance and the release package after approval, including remaining staging/security/CSP/assistive-technology checks. No automatic deployment.

Each phase must include its own screenshot review, role-based contract checks, functional/security results, limitations, rollback instructions and approval. No automatic transition or direct production deployment.
