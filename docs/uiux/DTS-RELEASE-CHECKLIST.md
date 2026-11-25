# DTS UI/UX release checklist

Runtime candidate: **72ea44d5a9db974c006dda3989c006bb00562dbc**. Upgrade baseline: **f2c6cf9** or an explicitly reviewed equivalent. This is an existing-installation candidate; no SQL dump or schema migration is part of this UI release. Local QA passed. Deployment is not authorized by package preparation.

## Package verification

- [x] Runtime built from committed source; unrelated working changes excluded.
- [x] Installed PHP package versions match composer.lock; prebuilt frontend assets and npm lock manifests included.
- [x] Runtime and review files have SHA-256 entries in MANIFEST.json; archived bytes were read back and verified.
- [x] ZIP integrity and separate .sha256 sidecars checked; rollback archive produced.
- [x] SQL dumps, credentials/environment files, logs, uploads, backups, Git metadata and node_modules excluded.
- [x] Accepted Create files/styles, backend source and unrelated working edits verified as preserved.

Verify the downloaded ZIP against its .sha256 sidecar before extraction. MANIFEST.json records runtime source, review commit, file hashes and dependency versions. Preserve this manifest with the approved release record. The package's review directory contains this checklist, QA evidence and final screenshots.

## Staging gates before production approval

- [ ] Confirm the target matches the reviewed application/schema baseline. Run database-readiness and immutable-audit integration checks only on a separate, authorized staging copy; RUN_DB_TESTS was not enabled for local fixture QA.
- [ ] Restore-test the database and attachment backup; retain the previous complete application release and approved APP_KEY. Do not import the repository's legacy SQL dumps as part of this upgrade.
- [ ] Create a new release directory, verify manifest hashes and configure DocumentRoot to public. Keep approved service credentials outside the package. Connect/create the existing storage/uploads, storage/logs and storage/maintenance locations with the intended service permissions.
- [ ] Confirm PHP 8.2 compatibility and required extensions, HTTPS/secure cookies/HSTS, canonical APP_URL, unchanged CSP/security headers and trusted-proxy configuration. Verify retained Bootstrap CDN access against deployment network policy.
- [ ] Exercise administrator, manager, staff and custodian access with synthetic staging records. Verify department/division/unit/regional recipients, THRU/TO/CC, release/receive/delegate/return/complete/review actions and denied access/attachments.
- [ ] Verify real staging sign-in, MFA enrollment/challenge/replay/remember-device behavior, privileged reauthentication, registration review, session expiry and generic reset responses using authorized test accounts. Keep credentials outside logs and release records.
- [ ] Confirm the approved mail relay, reset delivery/expiry/outbox behavior, scanner availability, MIME/size limits, storage quota and authorized PDF/QR/attachment rendering. Use approved scanner test procedures and disposable attachments.
- [ ] Perform human screen-reader, keyboard, touch, zoom/reflow and contrast review with representative users. Local DOM/name and text-token checks do not constitute full accessibility certification.
- [ ] Exercise the rollback archive/previous-directory switch on staging, preserving storage and database state. Review each ROLLBACK.json path before any file removal.
- [ ] Record staging results, release owner, maintenance window and explicit deployment approval. Only then perform an atomic release-directory switch and post-release checks.

## Reproduce local QA/package preparation

Use the reviewed source checkout for test tools; the runtime ZIP intentionally excludes the test harness. Python standard library and the existing Windows/XAMPP tools suffice; no package installation is required.

```powershell
python scripts/uiux_release.py qa --source 72ea44d --output C:\Users\HUAWEI\.codex\artifacts\dts-uiux-release-20261125
python scripts/uiux_release.py web --source 72ea44d --output C:\Users\HUAWEI\.codex\artifacts\dts-uiux-release-20261125
python scripts/uiux_release.py package --source 72ea44d --review-source HEAD --output C:\Users\HUAWEI\.codex\artifacts\dts-uiux-release-20261125
```

The qa action refuses occupied fixture ports, creates a fresh database process/data directory bound to 127.0.0.1, uses only synthetic data and removes its own instance afterward. It never reads application database credentials or connects to the operational database. The fixed test schema name belongs to the existing security test suite. The web action prepares a CSP-protected, read-only fixture server; its POST router returns field names only. The package action archives committed source and committed review evidence, validates installed dependency versions, excludes private/runtime data and verifies archive hashes. --php, --mysql-bin, --port, --vendor and --output allow explicit local paths/ports where supported.
