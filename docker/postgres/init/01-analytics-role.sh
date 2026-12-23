#!/bin/sh
set -eu

: "${RUST_DB_PASSWORD:?RUST_DB_PASSWORD must be set for the analytics database role}"
case "$RUST_DB_PASSWORD" in
    *[!a-fA-F0-9]*) echo "RUST_DB_PASSWORD must be a hex-only secret generated with: openssl rand -hex 32" >&2; exit 1 ;;
esac
if [ "${#RUST_DB_PASSWORD}" -lt 64 ]; then
    echo "RUST_DB_PASSWORD must be at least 64 hexadecimal characters." >&2
    exit 1
fi

psql --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" --set=ON_ERROR_STOP=1 \
    --set=analytics_password="$RUST_DB_PASSWORD" <<'SQL'
SELECT format('CREATE ROLE community_service_analytics LOGIN PASSWORD %L', :'analytics_password')
WHERE NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'community_service_analytics')\gexec
SELECT format('ALTER ROLE community_service_analytics WITH LOGIN PASSWORD %L NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT NOBYPASSRLS', :'analytics_password')\gexec
SELECT format('GRANT CONNECT ON DATABASE %I TO community_service_analytics', current_database())\gexec
GRANT USAGE ON SCHEMA public TO community_service_analytics;
SQL
