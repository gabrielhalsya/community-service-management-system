<?php

namespace App\Console\Commands;

use App\Models\FamilyCard;
use App\Models\Neighborhood;
use App\Models\Resident;
use App\Models\SurveyRecord;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class ImportLegacyCommunityData extends Command
{
    protected $signature = 'legacy:import
        {--commit : Write imported rows to PostgreSQL. Without this flag, only report source counts.}
        {--limit=0 : Maximum rows to process per legacy table; 0 means all rows.}';

    protected $description = 'Safely import the original MySQL population and survey data into PostgreSQL.';

    private int $processed = 0;
    private int $review = 0;

    public function handle(): int
    {
        if (! extension_loaded('pdo_mysql')) {
            $this->error('The pdo_mysql PHP extension is required for the legacy source connection.');
            return self::FAILURE;
        }

        try {
            $source = DB::connection('legacy_mysql');
            $schema = $source->getSchemaBuilder();
            $tables = ['kk', 'penduduk', 'individu', 'keluarga'];
            $this->newLine();
            $this->info($this->option('commit') ? 'LEGACY IMPORT — WRITE MODE' : 'LEGACY IMPORT — DRY RUN');

            foreach ($tables as $table) {
                if (! $schema->hasTable($table)) {
                    $this->warn("Missing legacy table: {$table} (skipped)");
                    continue;
                }

                $count = $source->table($table)->count();
                $this->line(str_pad($table, 14).number_format($count).' rows');
            }

            if (! $this->option('commit')) {
                $this->newLine();
                $this->comment('No data was changed. Re-run with --commit only after backing up both databases and reviewing docs/LEGACY_MIGRATION.md.');
                return self::SUCCESS;
            }

            if (! $schema->hasTable('kk') && ! $schema->hasTable('penduduk') && ! $schema->hasTable('individu') && ! $schema->hasTable('keluarga')) {
                $this->error('No supported legacy tables were found.');
                return self::FAILURE;
            }

            $this->importTable('kk', fn (object $row) => $this->importFamilyCard($row));
            $this->importTable('penduduk', fn (object $row) => $this->importResident($row));
            $this->importTable('individu', fn (object $row) => $this->importIndividualSurvey($row));
            $this->importTable('keluarga', fn (object $row) => $this->importHouseholdSurvey($row));

            $this->newLine();
            $this->info("Import finished. Processed: {$this->processed}; needs review: {$this->review}.");
            $this->comment('The source database was read only. Check survey_records.needs_review before relying on imported relationships.');

            return self::SUCCESS;
        } catch (Throwable $exception) {
            report($exception);
            $this->error('Import failed: '.$exception->getMessage());
            $this->comment('No automatic rollback is performed across completed chunks. Re-running is idempotent for mapped source table/ID pairs.');
            return self::FAILURE;
        }
    }

    private function importTable(string $table, callable $import): void
    {
        $source = DB::connection('legacy_mysql');

        if (! $source->getSchemaBuilder()->hasTable($table)) {
            return;
        }

        $query = $source->table($table)->orderBy('id');
        $limit = max(0, (int) $this->option('limit'));

        if ($limit > 0) {
            $rows = $query->limit($limit)->get();
            DB::transaction(function () use ($rows, $import): void {
                foreach ($rows as $row) {
                    $import($row);
                    $this->processed++;
                }
            });
        } else {
            $query->chunkById(250, function ($rows) use ($import): void {
                DB::transaction(function () use ($rows, $import): void {
                    foreach ($rows as $row) {
                        $import($row);
                        $this->processed++;
                    }
                });
            }, 'id');
        }
    }

    private function importFamilyCard(object $row): void
    {
        $number = $this->digits($row->no_kk ?? null);

        if (! preg_match('/^\d{16}$/', $number)) {
            $this->storeUnlinkedSurvey('kk', $row, 'Legacy family card has no valid KK number.');
            return;
        }

        $neighborhood = $this->neighborhood($row->rtrw ?? null);
        $headNik = $this->digits($row->nik_kepala ?? null);

        $familyCard = FamilyCard::withTrashed()->updateOrCreate(
            ['kk_number_hash' => FamilyCard::hashKkNumber($number)],
            [
                'kk_number' => $number,
                'neighborhood_id' => $neighborhood?->id,
                'address' => $this->nullableString($row->alamat ?? null),
                'postal_code' => $this->nullableString($row->kd_pos ?? null),
                'village_name' => $this->nullableString($row->desa ?? null) ?: config('community.location.village'),
                'district_name' => $this->nullableString($row->kec ?? null) ?: config('community.location.district'),
                'regency_name' => $this->nullableString($row->kab ?? null) ?: config('community.location.regency'),
                'province_name' => $this->nullableString($row->prov ?? null) ?: config('community.location.province'),
                'household_head_nik_hash' => preg_match('/^\d{16}$/', $headNik) ? Resident::hashNik($headNik) : null,
                'record_status' => 'active',
                'legacy_source_id' => $row->id ?? null,
            ],
        );

        if ($familyCard->trashed()) {
            $familyCard->restore();
        }
    }

    private function importResident(object $row): void
    {
        $nik = $this->digits($row->nik ?? null);

        if (! preg_match('/^\d{16}$/', $nik)) {
            $this->storeUnlinkedSurvey('penduduk', $row, 'Legacy resident has no valid 16-digit NIK.');
            return;
        }

        $familyCard = $this->familyCard($row->no_kk ?? null);
        $resident = Resident::withTrashed()->where('nik_hash', Resident::hashNik($nik))->first() ?? new Resident();

        if ($resident->trashed()) {
            $resident->restore();
        }
        $resident->fill([
            'nik' => $nik,
            'full_name' => $this->nullableString($row->nama ?? null) ?: 'Nama belum diisi',
            'family_card_id' => $familyCard?->id,
            'gender' => $this->gender($row->jekkel ?? null),
            'birth_place' => $this->nullableString($row->tempat_lahir ?? null),
            'birth_date' => $this->date($row->tanggal_lahir ?? null),
            'religion' => $this->nullableString($row->agama ?? null),
            'education' => $this->nullableString($row->pendidikan ?? null),
            'occupation' => $this->nullableString($row->jenis_pekerjaan ?? null),
            'blood_type' => $this->nullableString($row->darah ?? null),
            'marital_status' => $this->nullableString($row->status_kawin ?? null),
            'marriage_date' => $this->date($row->tanggal_kawin ?? null),
            'family_relationship' => $this->nullableString($row->status_hub ?? null),
            'nationality' => $this->nullableString($row->kewarganegaraan ?? null) ?: 'WNI',
            'passport_number' => $this->nullableString($row->no_paspor ?? null),
            'kitap_number' => $this->nullableString($row->no_kitap ?? null),
            'father_name' => $this->nullableString($row->nama_ayah ?? null),
            'mother_name' => $this->nullableString($row->nama_ibu ?? null),
            'child_order' => is_numeric($row->anakke ?? null) && (int) $row->anakke >= 1 && (int) $row->anakke <= 99 ? (int) $row->anakke : null,
            'ethnicity' => $this->nullableString($row->suku ?? null),
            'record_status' => 'active',
            'legacy_source_id' => $row->id ?? null,
        ]);
        $resident->is_household_head = $familyCard !== null
            && $familyCard->household_head_nik_hash !== null
            && hash_equals($familyCard->household_head_nik_hash, Resident::hashNik($nik));
        $resident->save();
    }

    private function importIndividualSurvey(object $row): void
    {
        $nik = $this->digits($row->nik ?? null);
        $resident = preg_match('/^\d{16}$/', $nik)
            ? Resident::withTrashed()->where('nik_hash', Resident::hashNik($nik))->first()
            : null;

        if ($resident?->trashed()) {
            $resident->restore();
        }

        $familyCard = $this->familyCard($row->no_kk ?? null);
        $payload = $this->payload($row);

        $this->upsertSurveyRecord(
            ['source_table' => 'individu', 'source_id' => $row->id ?? null],
            [
                'resident_id' => $resident?->id,
                'family_card_id' => $resident ? null : $familyCard?->id,
                'survey_type' => 'individual',
                'surveyed_at' => $this->date($row->created_at ?? null),
                'enumerator_name' => null,
                'payload' => $payload,
                'needs_review' => $resident === null,
                'review_note' => $resident ? null : 'Survey could not be linked to a resident by NIK.',
            ],
        );

        if (! $resident) {
            $this->review++;
        }
    }

    private function importHouseholdSurvey(object $row): void
    {
        $familyCard = $this->familyCard($row->no_kk ?? null);

        $this->upsertSurveyRecord(
            ['source_table' => 'keluarga', 'source_id' => $row->id ?? null],
            [
                'family_card_id' => $familyCard?->id,
                'resident_id' => null,
                'survey_type' => 'household',
                'surveyed_at' => $this->date($row->created_at ?? null),
                'enumerator_name' => $this->nullableString($row->enum_nama ?? null),
                'payload' => $this->payload($row),
                'needs_review' => $familyCard === null,
                'review_note' => $familyCard ? null : 'Survey could not be linked to a family card by KK number.',
            ],
        );

        if (! $familyCard) {
            $this->review++;
        }
    }

    private function storeUnlinkedSurvey(string $sourceTable, object $row, string $reason): void
    {
        $this->upsertSurveyRecord(
            ['source_table' => $sourceTable, 'source_id' => $row->id ?? null],
            [
                'survey_type' => 'legacy_unmapped',
                'surveyed_at' => $this->date($row->created_at ?? null),
                'payload' => $this->payload($row),
                'needs_review' => true,
                'review_note' => $reason,
            ],
        );
        $this->review++;
    }

    private function upsertSurveyRecord(array $identity, array $attributes): SurveyRecord
    {
        $survey = SurveyRecord::withTrashed()->updateOrCreate($identity, $attributes);

        if ($survey->trashed()) {
            $survey->restore();
        }

        return $survey;
    }

    private function familyCard(mixed $number): ?FamilyCard
    {
        $number = $this->digits($number);

        if (! preg_match('/^\d{16}$/', $number)) {
            return null;
        }

        $familyCard = FamilyCard::withTrashed()->firstOrCreate(
            ['kk_number_hash' => FamilyCard::hashKkNumber($number)],
            ['kk_number' => $number, 'record_status' => 'active'],
        );

        if ($familyCard->trashed()) {
            $familyCard->restore();
        }

        return $familyCard;
    }

    private function neighborhood(mixed $code): ?Neighborhood
    {
        $code = trim((string) $code);

        if ($code === '') {
            return null;
        }

        $neighborhood = Neighborhood::withTrashed()->firstOrCreate(
            ['code' => mb_substr($code, 0, 30)],
            ['is_active' => true],
        );

        if ($neighborhood->trashed()) {
            $neighborhood->restore();
        }

        return $neighborhood;
    }

    private function payload(object $row): array
    {
        $data = (array) $row;
        unset($data['id'], $data['created_at'], $data['updated_at']);

        return $data;
    }

    private function digits(mixed $value): string
    {
        return preg_replace('/\D+/', '', (string) $value) ?? '';
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    private function gender(mixed $value): ?string
    {
        $value = mb_strtolower(trim((string) $value));

        return match ($value) {
            'l', 'lk', 'laki-laki', 'male', 'pria' => 'male',
            'p', 'pr', 'perempuan', 'female', 'wanita' => 'female',
            '' => null,
            default => 'other',
        };
    }

    private function date(mixed $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        foreach (['Y-m-d', 'd-m-Y', 'd/m/Y', 'm/d/Y', 'Y/m/d'] as $format) {
            try {
                $parsed = CarbonImmutable::createFromFormat('!'.$format, $value);
                if ($parsed !== false) {
                    return $parsed->toDateString();
                }
            } catch (Throwable) {
                // Try the next known legacy date format.
            }
        }

        try {
            return CarbonImmutable::parse($value)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }
}
