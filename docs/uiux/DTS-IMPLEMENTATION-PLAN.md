# DTS implementation plan

## Approval gates

| Phase | Scope | State |
| --- | --- | --- |
| 0 | Repository assessment, inventory, accepted design extraction, wireframes and risk plan | Approved |
| 1 | Shared tokens/components/application shell and regression testing | Approved; d80faa5 |
| 2 | Dashboard and document management | Approved; d78a713 |
| 3 | Department Action Slip presentation | Implemented; awaiting review |
| 4 | Existing user/department administrative interfaces | Requires explicit approval |
| 5 | Existing profile/authentication/verification/error interfaces; reporting only if an existing applicable interface is found | Requires explicit approval |
| 6 | System-wide quality assurance and release package | Requires explicit approval |

## Phase 1 changes

Modified: shared header/footer and token location in dts-ui.css. Added: dts-legacy.css, dts-tokens.css, dts-components.css, dts-shell.js, dts-components.js, eight PHP presentation components, synthetic shell/component fixture, shared UI regression tests and docs/uiux documentation/screenshots.

No controllers, models, routes, database schemas, security policies or operational module view bodies changed. The accepted Create form/script remain unchanged. Inline legacy shared CSS and pagination were relocated without rewriting. The existing font and Bootstrap resources are retained; no dependencies were installed.

## Phase 2 changes

Dashboard, Documents, Incoming, Outgoing, Edit, Forward and Document Details now use the shared presentation system. Create retains its approved implementation. See DTS-PHASE2-RESULTS.md for contracts, responsive evidence, limitations and rollback. Phase 3 remains gated on explicit approval.

## Future phases

Phase 3 completed: preserved Pending Action By, parallel assignments and target-specific completion/return decisions while standardizing the three existing views and embedded forms. See DTS-PHASE3-RESULTS.md. Phase 4 remains gated on explicit approval.

Phase 4: retain User Details' separate protected submissions and access-change history. Standardize existing department/division/unit editing without changing codes, release restrictions or relationships.

Phase 5: retain authentication challenges, enumeration resistance, lockout policies, MFA replay protection, trusted-device scope and reset token semantics. Existing public verification fields must remain unchanged.

Each phase must include its own screenshot review, role-based contract checks, functional/security results, limitations, rollback instructions and approval. No automatic transition or direct production deployment.
