# DTS UI/UX changelog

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
