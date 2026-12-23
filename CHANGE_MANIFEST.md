# Change manifest

## Rebuilt

- Replaced Laravel 7 / PHP 7.2-era project metadata with a Laravel 13 / PHP 8.3+ application skeleton.
- Added Filament 5 admin panel resources for residents, family cards, RT/RW neighborhoods, survey records, map locations, and super-admin user management.
- Replaced the old MySQL-only setup with PostgreSQL 18 configuration and PostgreSQL-specific constraints/indexes.
- Added a normalized domain schema for core resident/family/neighborhood records.
- Preserved wide legacy household and individual survey fields in encrypted payloads to avoid inventing field meanings or dropping unknown information.
- Added NIK and KK-number encryption at rest with separate HMAC lookup/uniqueness keys and masked table display; passport/KITAP identifiers, family-card addresses, and survey payloads are encrypted as well.
- Added role-aware Laravel policies and a super-admin bootstrap command with no default credentials. NIK and KK use keyed lookup hashes, exact-match duplicate validation, fail-closed decryption, and hidden raw ciphertext/hash attributes during model serialization. Soft-deleted domain records can be filtered and restored by authorized users; unique identifiers remain reserved while deleted.
- Added audit event recording and a read-only audit-log panel; create, update, delete, and restore events store changed field names, never before/after values.
- Added a Rust Axum/SQLx internal analytics service with bearer authentication, a bounded PostgreSQL pool, health endpoint, and aggregate statistics endpoint; its database role can read only an aggregate SQL view.
- Added Laravel-to-Rust integration with a 60-second dashboard cache and PostgreSQL fallback.
- Added a guarded legacy MySQL importer; dry-run is the default and writes require `--commit`. Re-import restores matching soft-deleted target records to keep imports idempotent.
- Added Docker, Nginx, PostgreSQL, queue/scheduler workers, CI, tests, environment templates, deployment/security notes, and migration documentation. Docker provisions separate non-superuser Laravel and read-only Rust database roles; the bootstrap superuser is not used by the app. Nginx and Rust container bases now track maintained stable releases. Corrected Git's environment-template ignore pattern and PostgreSQL view-grant block. CI now verifies the application-role migration path and that Rust cannot read resident rows.

## Legacy defects addressed

- The old `kk` migration creates `id`, but `KkController` uses `id_kk`; the new schema uses a consistent identity and KK business key.
- The old `peta` controller has no corresponding migration; the new map-location module has an explicit schema rather than relying on a missing table. It provides location-record management only; it does not claim an interactive/public map viewer.
- Old routes used GET requests for deletes; these ad-hoc routes were removed in favor of Filament's CSRF-protected authenticated actions.
- Old list controllers loaded entire tables; new resources use paginated tables.
- Old dashboard code loaded all rows before calling `count()`; the replacement uses database aggregate queries.
- The old student-registration controller references tables absent from the uploaded migration set; it is documented as out of scope and not invented.

## New files

See `find` output in the ZIP for the complete file inventory. Main areas:

- `app/Models`, `app/Policies`, `app/Observers`, `app/Services`
- `app/Filament/Resources`, `app/Filament/Widgets`, `app/Providers/Filament`
- `database/migrations`
- `services/analytics`
- `.github/workflows/ci.yml`
- `docs/`

## Verification limitations

The execution environment did not have Composer, Rust/Cargo, PostgreSQL, or Docker available. PHP syntax checks, JSON/YAML/TOML parsing, source-level consistency checks, and ZIP integrity are performed before delivery. PHP dependency installation, Filament runtime verification, database migrations against PostgreSQL, Rust compilation/tests, and Docker image builds remain CI/developer verification tasks.

## Generic product conversion

- Removed prior location-specific product names, database names, PostgreSQL role names, Rust crate/binary names, and command names.
- Renamed the Laravel configuration file/key to `config/community.php` / `community.*` and renamed the legacy importer to `ImportLegacyCommunityData`.
- Changed the default product title to `Community Service Management System`; Filament reads its brand from `APP_NAME`.
- Removed the prior regional emblem so the starter does not ship with another location's identity.
- Removed hard-coded village, district, regency, and province defaults. These fields are nullable and can be configured per installation using optional `COMMUNITY_*_NAME` environment variables.
- Added the location fields to the family-card form so administrators can set each installation's locality.
- Updated Composer, Rust, Docker, CI, PostgreSQL, test, README, and security-documentation identifiers to generic project names.

## Generic product conversion

- Removed prior location-specific product names, database names, PostgreSQL role names, Rust crate/binary names, and console command names.
- Renamed the Laravel configuration file/key to `config/community.php` / `community.*` and renamed the legacy importer to `ImportLegacyCommunityData`.
- Set the default application title to `Community Service Management System`; Filament reads its brand from `APP_NAME`.
- Removed the prior regional emblem so the starter does not ship with a location-specific identity.
- Removed hard-coded village, district, regency, and province defaults. These fields are nullable and can be configured per installation using optional `COMMUNITY_*_NAME` environment variables.
- Added the locality fields to the family-card form so administrators can set each installation's location.
- Updated Composer, Rust, Docker, CI, PostgreSQL, test, README, and security-documentation identifiers to generic project names.
