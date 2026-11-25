# Database migrations

Back up the database and test against a restored production copy before applying migrations.

Configure `APP_ENV`, `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME`, then run:

```powershell
php database/migrate.php
```

Applied migration names are recorded in `schema_migrations`. Application requests never create or alter tables.

For a fresh production database, obtain a separately reviewed schema-only baseline, run the reviewed migrations, and then create the initial administrator with:

```powershell
php database/bootstrap_admin.php --id=SYSADMIN --first=System --last=Administrator --email=admin@example.gov.ph --department=1
```

The password is read from `BOOTSTRAP_ADMIN_PASSWORD` or prompted on standard input. The command is disabled after any administrator exists.

Repository SQL dumps contain operational records and are not approved clean bootstrap artifacts. Do not import them as part of the UI/UX upgrade. The UI release adds no schema migration; existing installations must use the separately validated target schema and backup/restore procedure. The release package excludes all SQL dumps.
