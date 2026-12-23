# Architecture

## Request and data flow

```text
Staff browser
    |
    v
Nginx / HTTPS reverse proxy
    |
    v
Laravel 13 + Filament 5
    |-- session authentication and role policies
    |-- CRUD, validation, transactions, audit events
    |-- PostgreSQL write/read access
    |
    +---- internal bearer-authenticated HTTP ----> Rust Axum analytics
                                                    |
                                                    +-- PostgreSQL role can SELECT only
                                                        analytics_population_summary VIEW
```

PostgreSQL is the only system of record. Rust does not own data, apply schema migrations, or accept browser traffic. Laravel can render the dashboard using local SQL aggregates if Rust is unavailable.

## Domain model

- `neighborhoods` represents RT/RW administrative areas.
- `family_cards` represents KK records and belongs to a neighborhood. KK numbers are encrypted at rest and indexed by a separate keyed HMAC.
- `residents` belongs optionally to one family card. NIK is encrypted at rest and indexed by keyed HMAC. A partial unique index enforces at most one active household head per family card.
- `survey_records` attaches to one resident or one family card (or neither when an imported record needs manual reconciliation). The legacy answer payload is encrypted at rest.
- `map_locations` stores named locations with constrained latitude and longitude values.
- `audit_events` records the actor, action, subject, changed field names, request ID, and request metadata. It deliberately does not persist before/after field values.

## Performance choices

- Paginated Filament tables instead of loading complete tables into memory.
- Indexes on NIK HMAC, names, foreign keys, status, and survey date/type.
- Dashboard aggregates use `COUNT(*)` and a 60-second cache instead of loading every record.
- Resource queries eager-load display relationships to avoid common N+1 patterns.
- Rust connection pooling and bounded database connections for aggregate endpoints.
- A least-privilege Rust role can read only an aggregate PostgreSQL view, never resident or survey tables.

## Deliberate non-goals for this iteration

No microservices for each CRUD module, no React SPA, no message broker, no Kubernetes, and no public resident portal. Add those only when deployment scale or verified workflows justify them.
