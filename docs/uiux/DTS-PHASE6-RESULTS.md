# Phase 6 — System-wide QA and release candidate

Date: 25 November 2026. Branch: feature/dts-systemwide-uiux. Approved Phase 5: f8ab2bd. Final runtime candidate: **72ea44d5a9db974c006dda3989c006bb00562dbc**. Local QA and packaging are complete; staging/production approval remains governed by DTS-RELEASE-CHECKLIST.md. Nothing was deployed.

## Final changes

- Removed inactive Google Fonts references blocked by the existing CSP. Kept the font stack, system fallback and security policy unchanged.
- Corrected Returned/Cancelled Action Slip presentation to the supported shared error tone; added a semantic status regression test.
- Associated the readonly generated Action Slip number with its existing label without adding a named field.
- Added a committed-source QA/packaging tool, evidence, final screenshots and upgrade/rollback archives. No controller, model, helper, configuration, dependency lock or database migration changed from the accepted UI baseline.

## Verification

| Check | Result |
| --- | --- |
| Clean committed candidate, isolated security database enabled | **66 passed, zero failed, zero skipped** |
| Default working-copy suite before final packaging | 61 passed; five opt-in database tests skipped |
| Syntax checks | 115 PHP files, seven DTS scripts and the Python QA/packaging tool passed |
| UI baseline contracts | 57 document + 124 Action Slip + 78 admin + 33 session/public cases matched |
| Final CSP browser matrix | **270 checks passed** across 45 fixture screens and six sizes |
| Viewports/overflow | All actual viewport dimensions matched; zero horizontal page overflow |
| Sampled visible form-control names | Zero missing label associations after the final fix |
| Browser console under unchanged CSP | Zero errors/warnings in the final matrix |
| Accepted Create comparison | 26 visible elements matched geometry/type/colors at all six sizes |
| Shared text contrast | Eight token pairs passed 4.5:1; lowest raw ratio 6.119009420341685 |
| Keyboard interactions | Desktop collapse/expand; Enter/arrow/Escape recipient navigation; focus restoration; settled mobile-menu Escape passed |
| Release archives | ZIP integrity, per-file hashes, lock versions and exclusion checks passed |

See [security-suite.txt](evidence/phase6/security-suite.txt), [security-result.json](evidence/phase6/security-result.json), [browser-final.json](evidence/phase6/browser-final.json), [Create comparison](evidence/phase6/create-comparison.json), [keyboard evidence](evidence/phase6/keyboard-result.json), [contrast measurements](evidence/phase6/contrast-result.json) and [source preservation](evidence/phase6/preservation-result.json).

The five previously skipped security tests ran on a newly initialized MariaDB 10.4.32 process bound only to 127.0.0.1:23318, using a fresh data directory and synthetic schema. The full suite ran from a clean archive of the final commit with the locked PHP dependencies. It covered administrative reauthentication/replay/audit-outage refusal, login/MFA throttling/replay/concurrency, reset quotas/privacy/outage/concurrency, registration review/privacy/failure rollback and atomic security-monitor counters. The temporary process and data directory were removed afterward. No application database credentials, operational records or existing database instance were used. PHP runtime: 8.2.12.

RUN_SECURITY_DB_TESTS=1 was enabled. RUN_DB_TESTS was deliberately unset: the two target-schema/audit integration checks need a separately approved, representative staging database and remain a deployment gate. Thus zero skips describes the selected 66-test suite, not every optional environment-dependent check in the repository.

The final browser matrix used committed synthetic views/assets and an HTTP router carrying the application's exact CSP. Sizes: 1920×1080, 1366×768, 1024×768, 768×1024, 390×844 and 360×800. Groups: eight dashboard/document states, eight Action Slip states, ten administrative states and nineteen session/public states. The initial audit found the generated-number label gap; the complete matrix was rerun after correction. An early Escape attempt occurred during Bootstrap's showing transition; Escape closed the settled menu in the final check.

Contrast checks cover eight shared text-color pairs against the [W3C minimum-text contrast benchmark](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html). They do not certify every rendered color combination, non-text boundary, focus state or assistive-technology behavior. Human accessibility/zoom review remains in the staging checklist.

## Preservation and package contents

Create's PHP form/views and behavior script match f2c6cf9 Git blobs. dts-ui.css, dts-tokens.css and dts-legacy.css match the Phase 1 d80faa5 blobs. The existing Create comparison under identical CSP matched all six sizes after removal of inactive font links. Backend PHP files, database migrations and dependency locks have no diff from f2c6cf9. The three preexisting Pending Action By working files retain their pre-phase hashes and remain unstaged; the release excludes these uncommitted edits.

The candidate is an existing-installation upgrade package with application/helpers/public assets, Composer/npm lock manifests, the installed locked PHP dependencies, review evidence and final screenshots. Installed FPDI/TCPDF versions match composer.lock. Prebuilt frontend assets are included; node_modules is excluded. MANIFEST.json records runtime source, review commit, runtime/review file hashes and dependency versions. Whole-ZIP SHA-256 sidecars accompany both archives.

The repository contains SQL dumps with operational rows. They were neither imported nor changed. All SQL dumps, environment credentials, private key/archive formats, uploads, logs, backups, Git metadata, node_modules and unrelated working changes are excluded by the packaging allowlist/filter. Legacy full-installation SQL instructions are outside this upgrade package.

Artifacts are stored outside the repository at `C:\Users\HUAWEI\.codex\artifacts\dts-uiux-release-20261125`:

- dts-uiux-72ea44d-candidate.zip and its .sha256 sidecar.
- dts-uiux-72ea44d-rollback-to-f2c6cf9.zip and its .sha256 sidecar.
- package-result.json with the final archive checksums/counts.

The rollback manifest contains 28 prior files and 31 added paths to review. No deletion or restoration is automatic. Prefer switching to a previous complete release directory while retaining live storage, APP_KEY and database state. Review subsequent edits before applying rollback.

## Final screenshots and remaining gates

![Accepted Create under CSP](screenshots/phase6/create-desktop.jpg)

![Dashboard under CSP](screenshots/phase6/dashboard-desktop.jpg)

![Mobile Create](screenshots/phase6/create-mobile.jpg)

All screenshots/fixture records are synthetic. Real HTTPS/cookies, representative role/office/document data, target-schema readiness, approved mail/scanner/storage services, backup restore, human assistive-technology review and deployment approval remain the named staging gates. No broad production-readiness or full accessibility certification is claimed.

Automatic approval review rejected removal of one unused QA source scratch folder with only the reason “blocked by policy.” It remains outside both archives; the two disposable database runs were stopped/removed. No further deletion was attempted.
