# Legacy data migration map

This document is based on the supplied legacy source and its migrations. The upload did not include an actual MySQL database dump, so the migration command is prepared but has not been run against real records.

## Source-to-target mapping

| Legacy source | New target | Mapping |
|---|---|---|
| `kk` | `family_cards` | `no_kk` → encrypted `kk_number`; `alamat` → `address`; `kd_pos` → `postal_code`; `rtrw` → `neighborhoods.code`; `nik_kepala` → keyed NIK hash for head matching; village/district/regency/province fields retained |
| `penduduk` | `residents` | NIK, name, household link, gender, birth details, religion, education, occupation, blood type, marital status, nationality, passport/KITAP and parent details |
| `individu` | `survey_records` | Survey type `individual`; link by NIK hash when possible; all non-key legacy columns retained inside encrypted payload |
| `keluarga` | `survey_records` | Survey type `household`; link by KK number when possible; all non-key legacy columns retained inside encrypted payload |
| `peta` | Not imported | The uploaded repository has a `PetaController`, but no `peta` migration or table definition. The new `map_locations` module starts clean. |
| `calon_siswa` and related tables | Not imported | `CalonSiswaController` references tables that are not defined in the supplied migration set and the routes do not expose it. No schema is inferred. |

## Known legacy inconsistencies

1. The `kk` migration creates its primary key with `$table->id()`, while `KkController` queries and deletes by `id_kk`. The importer uses the actual migration column `id` and the business key `no_kk`.
2. The `keluarga` table is a wide household survey, not a normalized RT/RW master table. Its `rtrw` value is used only to seed a neighborhood code when present.
3. The `individu` and `keluarga` tables contain many mostly nullable text fields. Their semantics and code sets are not fully documented. The importer does not coerce these values into guessed enums or split them into guessed domain tables.
4. The old `tanggal_lahir` and `tanggal_kawin` values are text. Known common date formats are parsed; unparseable values are retained in the encrypted survey payload and the normalized date field remains null.
5. Rows without a usable NIK or KK number are retained as reviewable encrypted survey records where possible. Review them before treating imported data as authoritative.

## Safe import procedure

1. Take verified backups of the old MySQL database and the new PostgreSQL database.
2. Create a read-only MySQL user for the import connection.
3. Configure `LEGACY_DB_*` in the Laravel environment and ensure `pdo_mysql` is installed.
4. Run `php artisan legacy:import` without `--commit`. This is read-only dry-run mode and reports supported table counts.
5. Run a small test import with `php artisan legacy:import --commit --limit=100`.
6. Inspect duplicate NIKs, unresolved family links, date fields, survey records, and `needs_review` rows.
7. After validating the sample, run the full import.
8. Verify counts and samples against the source database before cutover.

The command never deletes or modifies rows in the old MySQL database. Target writes occur in PostgreSQL in batches. Re-running is idempotent for records keyed by source table and source ID, or by NIK/KK business key for normalized records. Completed earlier batches are not globally rolled back if a later batch fails.

## Sensitive data handling

- NIK is encrypted before storage in `residents.nik_encrypted`; a keyed HMAC (`NIK_HASH_KEY`) supports uniqueness and exact lookup without a plaintext NIK index.
- KK numbers are encrypted before storage in `family_cards.kk_number_encrypted`; a separate keyed HMAC (`KK_HASH_KEY`) supports uniqueness and exact lookup without a plaintext KK index.
- The legacy `kk.nik_kepala` value is converted into a NIK HMAC to link the household head after resident rows are imported. Plaintext NIK is not copied into the family-card table.
- Legacy survey payloads are stored using Laravel's authenticated encryption cast (`encrypted:array`).
- The Rust analytics service does not read NIK or survey payloads; its queries use aggregate counts only.
- Keep `NIK_HASH_KEY` and `KK_HASH_KEY` stable. Rotating either requires a controlled reindex of its corresponding HMAC values while the old key remains available for lookup.


Re-importing an already imported source identifier restores matching soft-deleted target rows before updating them. This prevents unique NIK/KK and source-ID constraints from causing duplicate-import failures.
