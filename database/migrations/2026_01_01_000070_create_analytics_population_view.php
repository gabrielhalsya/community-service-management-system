<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::statement(<<<'SQL'
            CREATE VIEW analytics_population_summary AS
            SELECT
                (SELECT COUNT(*) FROM residents WHERE deleted_at IS NULL AND record_status = 'active') AS total_residents,
                (SELECT COUNT(*) FROM residents WHERE deleted_at IS NULL AND record_status = 'active' AND gender = 'male') AS male_residents,
                (SELECT COUNT(*) FROM residents WHERE deleted_at IS NULL AND record_status = 'active' AND gender = 'female') AS female_residents,
                (SELECT COUNT(*) FROM family_cards WHERE deleted_at IS NULL AND record_status = 'active') AS total_family_cards,
                (SELECT COUNT(*) FROM neighborhoods WHERE deleted_at IS NULL AND is_active = TRUE) AS total_neighborhoods,
                (SELECT COUNT(*) FROM survey_records WHERE deleted_at IS NULL) AS total_surveys
        SQL);

        DB::statement(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_roles WHERE rolname = 'community_service_analytics') THEN
                    EXECUTE 'GRANT SELECT ON analytics_population_summary TO community_service_analytics';
                END IF;
            END;
            $$
        SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS analytics_population_summary');
    }
};
