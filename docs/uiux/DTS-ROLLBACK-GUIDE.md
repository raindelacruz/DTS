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

## Phase 2 recovery

The Phase 2 commit is titled `Standardize dashboard and document management interfaces`. Revert only that commit to retain Phase 1 (`d80faa5`) and the accepted Create baseline (`f2c6cf9`). Preserve the unrelated unstaged Action Slip files; review any conflicts before applying a revert. No database migration or rollback is involved.

The local pre-Phase-2 snapshot is `C:\Users\HUAWEI\.codex\backups\dts-uiux-phase2-20261125`. Its manifest records HEAD d80faa5 and SHA-256 file hashes. It includes the prior views/assets and unrelated work as recovery evidence; do not restore the entire snapshot over later work. Restore a consistent set of Phase 2 views, shared selection/interaction changes and conditional layout references together when recovering manually.

## Phase 3 recovery

The Phase 3 commit is titled `Standardize Department Action Slip interfaces`. Revert only that commit to retain approved Phase 2 d78a713, Phase 1 d80faa5 and accepted Create f2c6cf9. Preserve the three unrelated working changes (Pending Action By library, index cell and associated documentation); they were not staged with this phase.

The pre-Phase-3 local snapshot is `C:\Users\HUAWEI\.codex\backups\dts-uiux-phase3-20261125`. It contains original module views, layout references, baseline Create assets, unrelated changes, manifest hashes and existing.patch. It is a recovery aid, not an application/database backup. For manual recovery, restore the three Action Slip views and shared layout references together, then remove only unused phase-specific assets/partial/tests if desired. Do not overwrite unrelated Pending Action By work. No database rollback is required.

## Phase 4 recovery

The Phase 4 commit is titled `Standardize user and department administration interfaces`. Revert only that commit to retain approved Phase 3 ab71afe, Phase 2 d78a713, Phase 1 d80faa5 and accepted Create f2c6cf9. The three unrelated Pending Action By changes remain outside this phase's commit; preserve them during recovery.

The pre-Phase-4 snapshot is `C:\Users\HUAWEI\.codex\backups\dts-uiux-phase4-20261125`. It contains the original five administrative views, profile view, layout references, unchanged administrator identity helper, accepted Create assets, unrelated work, manifest hashes and existing.patch. Restore the five administrative views and conditional header reference together when recovering manually. Remove only unused phase-specific CSS/feedback partial/tests afterward if desired. Do not overwrite auth_helper.php, profile or unrelated work. No database migration, data import or rollback is required.

## Phase 5 recovery

The Phase 5 commit is titled `Standardize profile authentication verification and error interfaces`. Revert only that commit to retain approved Phase 4 5799570 and earlier phases. Preserve the three unrelated Pending Action By working changes. No database migration or rollback is involved.

The pre-Phase-5 snapshot is `C:\Users\HUAWEI\.codex\backups\dts-uiux-phase5-20261125`. It includes the original session/public/profile views, complete front controller, layout references, authentication controllers/helper, accepted Create assets, unrelated files, manifest hashes and existing.patch. For manual recovery, restore the six auth views, profile, verification, public/index.php and conditional layout references together. The old front controller embeds the generic 500 HTML; restore that reference before removing the new error view or public partials/assets. Do not overwrite unchanged controllers/helpers or unrelated work. Review later changes before applying any revert.

## Deployment recommendations (all phases)

Do not deploy directly to production. Review completed phases, complete remaining staging gates, deploy a consistent set of PHP/CSS/JS files, verify static assets and authentication under the real CSP, and retain the previous release directory. Follow the same phase-scoped recovery process for later phases.
