# Community Service Management System

A configurable community administration application focused on resident records, family cards, neighborhood areas, household and individual surveys, and local map locations.

This is a substantial rebuild of the uploaded Laravel 7 project. It is not a data dump and does not include a production database backup. A guarded importer is included for a separately available legacy MySQL database.

## Stack

- **Laravel 13 / PHP 8.3+** — primary application, authentication, business rules, CRUD, queues, audit events, and administration workflows.
- **Filament 5 / Livewire** — server-driven administrative UI, tables, forms, filters, and dashboard widgets.
- **Tailwind CSS 4** — frontend styling pipeline.
- **PostgreSQL 18** — canonical system of record.
- **Rust / Axum / SQLx** — isolated internal analytics service for aggregate reporting. Rust has read-only database access in production; it does not own resident records or business transactions.

Laravel is the source of truth. If the Rust service is unavailable, the dashboard falls back to the same aggregate queries through Laravel. The Rust service is not required for normal CRUD.

## Implemented modules

| Module | Purpose |
|---|---|
| Dashboard | Population, gender, family-card, RT/RW, and survey totals |
| Penduduk | Resident identity and demographic records |
| Kartu Keluarga | Family-card records and household membership |
| RT/RW | Neighborhood administration |
| Survei | Individual and household survey records; encrypted answer payloads |
| Peta | Map-location records with validated latitude/longitude (public map rendering is not included) |
| Pengguna | User accounts and role assignment, super-admin only |
| Audit | Record create/update/delete/restore event history without storing changed values |

The application is location-agnostic. Set `APP_NAME` for the installation name; optional location defaults are `COMMUNITY_VILLAGE_NAME`, `COMMUNITY_DISTRICT_NAME`, `COMMUNITY_REGENCY_NAME`, and `COMMUNITY_PROVINCE_NAME`. These are blank by default and can be configured per deployment. The initial user roles are `super_admin`, `village_head`, `administrator`, `operator`, and `viewer`. Authorization is enforced through Laravel policies, not merely hidden navigation items. Soft-deleted resident, family-card, neighborhood, survey, and map-location records can be filtered and restored by authorized users; identifiers remain reserved while deleted.

Sensitive values are encrypted at rest: NIK, KK numbers, passport/KITAP identifiers, family-card addresses, and survey payloads. Separate NIK/KK HMAC keys support exact-match uniqueness without storing those identifiers in plaintext. Keep `APP_KEY`, `NIK_HASH_KEY`, and `KK_HASH_KEY` backed up and stable; losing or rotating them without a planned re-encryption procedure can make data unreadable or break identifier matching.

## Requirements

- PHP 8.3 or newer with `ctype`, `curl`, `dom`, `fileinfo`, `mbstring`, `openssl`, `pdo_pgsql`, `tokenizer`, `xml`, and `zip` extensions.
- Composer 2.
- PostgreSQL 18 (PostgreSQL 17 is also expected to work, but CI targets 18).
- Node.js 22 and npm, for the Vite/Tailwind build.
- Rust 1.94 or newer, only when running the analytics service outside Docker.
- Docker Engine and Docker Compose, for the included container setup.

## Local setup

1. Copy the environment template and install dependencies:

   ```bash
   cp .env.example .env
   composer update
   npm install
   (cd services/analytics && cargo generate-lockfile)
   ```

   Commit the generated `composer.lock`, `package-lock.json`, and `services/analytics/Cargo.lock` before using this in production. They are intentionally not fabricated in this source bundle.

2. Generate the application key and independent secrets:

   ```bash
   php artisan key:generate
   openssl rand -hex 32  # NIK_HASH_KEY
   openssl rand -hex 32  # KK_HASH_KEY
   openssl rand -hex 32  # RUST_DB_PASSWORD
   openssl rand -hex 32  # RUST_ANALYTICS_TOKEN
   ```

   Put each generated value into the matching `.env` variable. If Composer is not installed locally and you use Docker only, generate `APP_KEY` on the host with `printf 'base64:'; openssl rand -base64 32 | tr -d '\n'`, then paste the complete value into `.env`. `APP_KEY`, `NIK_HASH_KEY`, and `KK_HASH_KEY` must be backed up separately and kept stable. Never reuse `APP_KEY` as an identifier hash key. `RUST_DB_PASSWORD` must remain hexadecimal because it is included in the internal Rust PostgreSQL URL.

3. Configure the PostgreSQL connection in `.env`. The database and role must exist before migrations run.

4. Run migrations, build frontend assets, and create the first administrator:

   ```bash
   php artisan migrate --force
   npm run build
   ```

   Set `BOOTSTRAP_ADMIN_NAME`, `BOOTSTRAP_ADMIN_EMAIL`, and `BOOTSTRAP_ADMIN_PASSWORD` in `.env`. Use a unique password of at least 14 characters, then run:

   ```bash
   php artisan app:bootstrap-admin
   ```

   The command refuses to run when any user already exists. Remove the bootstrap password from `.env` after creating the first account.

5. Start the Laravel application:

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000/admin`.

## Docker setup

The Docker Compose stack runs PostgreSQL, the Laravel PHP-FPM application, Nginx, a queue worker, a scheduler, and the Rust analytics service.

1. Copy `.env.example` to `.env` and set at minimum:
   - `APP_KEY` (generate with `php artisan key:generate` when Composer is installed; Docker-only setup can use `printf 'base64:'; openssl rand -base64 32 | tr -d '\n'` and paste the complete output),
   - `NIK_HASH_KEY` and `KK_HASH_KEY`,
   - `POSTGRES_ADMIN_PASSWORD` for the PostgreSQL bootstrap administrator (used only by database initialization),
   - a strong `DB_PASSWORD` for the separate non-superuser Laravel account,
   - a 64-character hexadecimal `RUST_DB_PASSWORD` (generate with `openssl rand -hex 32`),
   - `RUST_ANALYTICS_TOKEN` (generate with `openssl rand -hex 32`),
   - the bootstrap administrator credentials.

   All secret values in `.env.example` are blank. Generate independent values with `openssl rand -hex 32` and populate them before starting the stack; Compose deliberately refuses to start without the required database and Rust secrets. The Laravel database account is separate from the PostgreSQL bootstrap administrator.

2. Generate Composer and npm lock files locally before production builds when the toolchains are available:

   ```bash
   composer update
   npm install
   (cd services/analytics && cargo generate-lockfile)
   ```

   The Docker build can resolve dependencies without lockfiles for an initial evaluation, but production releases should use committed lockfiles and `composer install` / `npm ci` / `cargo build --locked`.

3. Build and start the containers:

   ```bash
   docker compose up -d --build
   docker compose exec app php artisan migrate --force
   docker compose exec app php artisan app:bootstrap-admin
   ```

4. Open `http://127.0.0.1:8080/admin`.

PostgreSQL is bound to `127.0.0.1:5432`; Nginx is bound to `127.0.0.1:8080`. The Rust service is only exposed on the internal Docker network. Queue-worker and scheduler containers are included. Do not publish the Rust service directly to the internet.

On a fresh PostgreSQL volume, initialization creates a restricted Laravel login (`DB_USERNAME`) and `community_service_analytics`; the PostgreSQL bootstrap administrator is used only by the initialization scripts. The application login has no superuser, database-creation, or role-creation privileges. The schema migration grants the Rust login `SELECT` only on `analytics_population_summary`; it cannot select resident or survey tables. If you reuse an existing volume or database, create both restricted roles and the aggregate-view grant explicitly as described in `docs/SECURITY_AND_DEPLOYMENT.md`.

## Legacy MySQL import

The supplied legacy source contains the old MySQL migrations and application code, but **no actual database backup or resident records**. The importer therefore cannot transfer real production records until a read-only connection to the old MySQL database is configured.

Configure `LEGACY_DB_*` in `.env`. The included Docker PHP image installs `pdo_mysql`. When the legacy database runs on the Docker host, use `host.docker.internal` as its host where supported, not `127.0.0.1` (which points back to the app container).

The command is dry-run by default:

```bash
php artisan legacy:import
```

Only after backing up both databases and reviewing `docs/LEGACY_MIGRATION.md`, perform a limited import:

```bash
php artisan legacy:import --commit --limit=100
```

Then import the remaining data:

```bash
php artisan legacy:import --commit
```

The importer is idempotent for mapped source table/ID pairs and preserves wide legacy survey columns inside encrypted `survey_records.payload`. Re-import restores matching soft-deleted target rows before updating them. Rows that cannot be matched are retained with `needs_review = true` rather than silently discarded. It never writes to the legacy MySQL database.

## Rust analytics service

The service exposes:

- `GET /healthz` — database health check.
- `GET /internal/v1/analytics/population` — aggregate resident, family-card, neighborhood, and survey totals. Requires `Authorization: Bearer <RUST_ANALYTICS_TOKEN>`.

For a non-Docker database, create the restricted role and grant it only the aggregate view after migrations have run (see `docs/SECURITY_AND_DEPLOYMENT.md`). Run outside Docker:

```bash
cd services/analytics
DATABASE_URL='postgres://community_service_analytics:replace-with-hex-secret@127.0.0.1:5432/community_service' \
SERVICE_TOKEN='replace-with-the-same-random-token' \
BIND_ADDRESS='127.0.0.1:8090' \
cargo run --release
```

The Laravel dashboard caches totals for 60 seconds and falls back to direct aggregate queries if the Rust service is unavailable.

## Tests and quality checks

```bash
composer install
php artisan test
vendor/bin/pint --test
npm run build
cargo generate-lockfile --manifest-path services/analytics/Cargo.toml
cargo fmt --manifest-path services/analytics/Cargo.toml -- --check
cargo test --locked --manifest-path services/analytics/Cargo.toml
cargo clippy --locked --manifest-path services/analytics/Cargo.toml --all-targets -- -D warnings
```

The PHP feature tests use PostgreSQL, not SQLite, because the schema includes PostgreSQL constraints and indexes. CI provisions PostgreSQL 18 and checks PHP, frontend assets, and Rust.

## Production checklist

- Use HTTPS and secure cookies behind a correctly configured trusted proxy.
- Set `APP_ENV=production`, `APP_DEBUG=false`, and a unique `APP_KEY`, `NIK_HASH_KEY`, and `RUST_ANALYTICS_TOKEN` per environment.
- Keep `.env`, database backups, resident exports, and survey payloads out of Git.
- Use a separate read-only PostgreSQL login for the Rust analytics service.
- Restrict `/admin` to authorized staff; do not expose the resident admin panel publicly without a reviewed public-service design.
- Configure PostgreSQL point-in-time recovery or scheduled encrypted backups and test restores.
- Configure centralized logs, monitoring, rate limits at the proxy, and an incident-response process.
- Review applicable personal-data requirements and the installation's retention/access policy before entering real resident data.
- Generate and commit Composer, npm, and Cargo lock files; review dependency updates before deployment.
- Run migrations in a controlled deployment step, not automatically on every web-container start.

## Important scope boundaries

- No public resident self-service portal, complaint workflow, social-assistance workflow, official letter workflow, payment integration, or government API integration is asserted as implemented. These can be added after their operational rules are defined.
- The original `CalonSiswaController` references admissions tables that are not defined by the uploaded migrations and was not carried into the new application.
- The original `peta` controller references a `peta` table that is also absent from the uploaded migrations. `map_locations` is a clean new model; no legacy map rows can be imported from the supplied project. This release provides map-location administration only, not an interactive/public map viewer.
- Rust analytics reads only `analytics_population_summary`, an aggregate PostgreSQL view. It has no direct table privileges on resident, family-card, neighborhood, or survey data.
