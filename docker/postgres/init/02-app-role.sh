#!/bin/sh
set -eu

: "${DB_USERNAME:?DB_USERNAME must be set for the Laravel database role}"
: "${DB_PASSWORD:?DB_PASSWORD must be set for the Laravel database role}"

if [ "$DB_USERNAME" = "$POSTGRES_USER" ]; then
    echo "DB_USERNAME must differ from POSTGRES_USER; Laravel must not use the PostgreSQL bootstrap administrator." >&2
    exit 1
fi

case "$DB_USERNAME" in
    ''|*[!a-zA-Z0-9_]*)
        echo "DB_USERNAME may contain only ASCII letters, digits, and underscores." >&2
        exit 1
        ;;
esac

if [ "${#DB_USERNAME}" -gt 63 ]; then
    echo "DB_USERNAME must be at most 63 characters." >&2
    exit 1
fi

psql --username "$POSTGRES_USER" --dbname "$POSTGRES_DB" --set=ON_ERROR_STOP=1 \
    --set=app_username="$DB_USERNAME" \
    --set=app_password="$DB_PASSWORD" <<'SQL'
SELECT format(
    'CREATE ROLE %I WITH LOGIN PASSWORD %L NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT',
    :'app_username', :'app_password'
)
WHERE NOT EXISTS (SELECT 1 FROM pg_roles WHERE rolname = :'app_username')\gexec

SELECT format(
    'ALTER ROLE %I WITH LOGIN PASSWORD %L NOSUPERUSER NOCREATEDB NOCREATEROLE NOINHERIT',
    :'app_username', :'app_password'
)\gexec

SELECT format('GRANT CONNECT ON DATABASE %I TO %I', current_database(), :'app_username')\gexec
SELECT format('GRANT USAGE, CREATE ON SCHEMA public TO %I', :'app_username')\gexec
SQL
