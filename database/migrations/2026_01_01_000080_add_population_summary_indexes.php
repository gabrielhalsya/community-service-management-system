<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement("CREATE INDEX residents_active_summary_idx ON residents (id) WHERE deleted_at IS NULL AND record_status = 'active'");
        DB::statement("CREATE INDEX residents_active_gender_summary_idx ON residents (gender) WHERE deleted_at IS NULL AND record_status = 'active'");
        DB::statement("CREATE INDEX family_cards_active_summary_idx ON family_cards (id) WHERE deleted_at IS NULL AND record_status = 'active'");
        DB::statement('CREATE INDEX survey_records_active_summary_idx ON survey_records (id) WHERE deleted_at IS NULL');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS residents_active_gender_summary_idx');
        DB::statement('DROP INDEX IF EXISTS residents_active_summary_idx');
        DB::statement('DROP INDEX IF EXISTS family_cards_active_summary_idx');
        DB::statement('DROP INDEX IF EXISTS survey_records_active_summary_idx');
    }
};
