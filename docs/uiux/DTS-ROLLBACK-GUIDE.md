# DTS UI/UX rollback guide

## Baseline

Branch: feature/dts-systemwide-uiux. The accepted Create implementation is the pre-Phase-1 reference, not the older main-branch UI. Accepted baseline commit: `f2c6cf9` (`Establish accepted Create Document UI baseline`). The Phase 1 commit is titled `Standardize DTS shared design system and application shell`.

A local recovery snapshot is stored at:

`C:\Users\HUAWEI\.codex\backups\dts-uiux-phase1-20261125`

It contains tracked.patch, index.patch, original changed/untracked files, the original shared footer, and a SHA-256 manifest with the prior HEAD/branch. It is a local recovery aid and is not a deployable application backup. No confidential database export was created.

## Committed rollback

Revert only the Phase 1 modernization commit on the feature/release branch. Keep the accepted Create baseline commit. Do not reset the branch to the original main HEAD, because that would also remove the accepted Create work. Preserve unrelated unstaged Action Slip changes. If later work exists, review the revert before applying it.

## Manual recovery

Restore the pre-Phase-1 shared header/footer and dts-ui.css together from the saved baseline. The old header embeds its CSS/tokens and the old footer embeds pagination, so it does not require the new shared assets. Retain create.php, _create_form.php and dts-create.js from the accepted baseline.

After restoring references, remove only unused Phase 1 assets/partials/tests if desired. Do not bulk-delete assets or restore unrelated files. No database rollback, data import or environment change is required.

## Deployment recommendations

Do not deploy directly to production. Review Phase 1, complete remaining staging gates, deploy a consistent set of PHP/CSS/JS files, verify static assets and authentication under the real CSP, and retain the previous release directory. Follow the same phase-scoped recovery process for later phases.
