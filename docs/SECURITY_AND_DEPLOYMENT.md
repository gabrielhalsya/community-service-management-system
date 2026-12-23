# Security and deployment notes

## Service boundary

Laravel owns authentication, authorization, validation, transactional writes, and audit events. Rust is an internal read-only analytics service. The browser must never call the Rust service directly.

## PostgreSQL roles

Docker uses `POSTGRES_USER` / `POSTGRES_ADMIN_PASSWORD` only for one-time cluster initialization. It then creates the separate `DB_USERNAME` / `DB_PASSWORD` Laravel login as `NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT`, granting only database connect and `USAGE, CREATE` on the `public` schema so Laravel can run controlled migrations and own the objects it creates. Runtime Laravel connections must never use the bootstrap administrator.

The Docker PostgreSQL initialization script also creates `community_service_analytics` with a unique password from `RUST_DB_PASSWORD`, explicitly setting `NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT NOBYPASSRLS`. The migration creates `analytics_population_summary` and grants the role access to that view only. The view returns aggregate counts; the Rust login has no table-level `SELECT`, `INSERT`, `UPDATE`, `DELETE`, or schema ownership privileges.

For an existing database or a non-Docker deployment, create the Laravel application login and analytics login separately as a database administrator. Grant the Laravel login the ability to connect and create objects in the application schema; do not make it a superuser. After migrations have created the view, grant the analytics login only the view permission (replace passwords with unique secrets):

```sql
CREATE ROLE community_service_app LOGIN PASSWORD 'replace-with-app-password' NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT;
GRANT CONNECT ON DATABASE community_service TO community_service_app;
GRANT USAGE, CREATE ON SCHEMA public TO community_service_app;

CREATE ROLE community_service_analytics LOGIN PASSWORD 'replace-with-64-hex-characters' NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT;
GRANT CONNECT ON DATABASE community_service TO community_service_analytics;
GRANT USAGE ON SCHEMA public TO community_service_analytics;
GRANT SELECT ON analytics_population_summary TO community_service_analytics;
```

Set `DATABASE_URL` for Rust to use this role. Do not grant it direct access to source tables. Laravel uses a separate write-capable role.

## Secrets

- `APP_KEY`: Laravel authenticated-encryption key. Do not rotate casually; encrypted NIK, KK numbers, passport/KITAP identifiers, family-card addresses, and survey payloads rely on it.
- `NIK_HASH_KEY`: stable HMAC key for deterministic NIK lookup hashes. Keep separately backed up and restricted.
- `KK_HASH_KEY`: a separate stable HMAC key for deterministic family-card number lookup hashes.
- `RUST_ANALYTICS_TOKEN`: shared secret between Laravel and the internal Rust service. Use at least 32 random bytes.
- `RUST_DB_PASSWORD`: unique 64-character hexadecimal password for the read-only analytics role. A hex-only password avoids URL-encoding ambiguity in the Rust PostgreSQL connection string.
- `DB_PASSWORD`: unique password for the Laravel non-superuser login.
- `POSTGRES_ADMIN_PASSWORD`: bootstrap administrator password; do not use this account in application configuration.

Never commit `.env`, backups, CSV exports, real resident samples, production tokens, or database connection strings. Back up `APP_KEY`, `NIK_HASH_KEY`, and `KK_HASH_KEY` securely; loss of any of these has different data-recovery consequences.

## Deployment sequence

1. Build and test the release in CI. Generate and commit `composer.lock` and `package-lock.json` before production deployment.
2. Provision PostgreSQL and distinct Laravel/analytics database credentials. For Docker, the analytics role is created only when the Postgres data volume is first initialized.
3. Deploy app and analytics images to a private network. Expose only the HTTPS reverse proxy.
4. Run `php artisan migrate --force` as a controlled release step. Confirm `analytics_population_summary` exists and the analytics role can select it.
5. Run `php artisan config:cache`, `php artisan route:cache`, and `php artisan view:cache` after environment values are set.
6. Create the first super admin once, then remove bootstrap environment credentials.
7. Verify the `/up` Laravel health route, internal Rust `/healthz`, dashboard fallback behavior, login, authorization, and PostgreSQL backups.

Do not publish port 8090 or expose the internal Rust endpoint to the internet. Use a private service network and keep the bearer token out of logs.

## Backups and privacy

Use encrypted PostgreSQL backups and test restoration. Set a retention schedule for resident and survey data, restrict database/backup access, log administrator access and mutations, and define a documented process for data corrections and account deactivation. Review the village's legal basis, privacy notice, retention rules, and access matrix before loading production personal data.
