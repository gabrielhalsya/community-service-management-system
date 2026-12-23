<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('family_card_id')->nullable()->constrained()->restrictOnDelete();
            $table->text('nik_encrypted')->nullable();
            $table->char('nik_hash', 64)->nullable()->unique();
            $table->string('full_name', 160);
            $table->string('gender', 16)->nullable()->index();
            $table->string('birth_place', 120)->nullable();
            $table->date('birth_date')->nullable()->index();
            $table->string('religion', 40)->nullable();
            $table->string('education', 100)->nullable();
            $table->string('occupation', 120)->nullable();
            $table->string('blood_type', 4)->nullable();
            $table->string('marital_status', 40)->nullable();
            $table->date('marriage_date')->nullable();
            $table->string('family_relationship', 60)->nullable();
            $table->string('nationality', 80)->default('WNI');
            $table->text('passport_number_encrypted')->nullable();
            $table->text('kitap_number_encrypted')->nullable();
            $table->string('father_name', 160)->nullable();
            $table->string('mother_name', 160)->nullable();
            $table->unsignedSmallInteger('child_order')->nullable();
            $table->string('ethnicity', 80)->nullable();
            $table->boolean('is_household_head')->default(false)->index();
            $table->string('record_status', 24)->default('active')->index();
            $table->unsignedBigInteger('legacy_source_id')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['family_card_id', 'full_name']);
            $table->index(['gender', 'birth_date']);
        });

        DB::statement("CREATE UNIQUE INDEX residents_one_household_head_idx ON residents (family_card_id) WHERE is_household_head = TRUE AND deleted_at IS NULL AND family_card_id IS NOT NULL");
        DB::statement("ALTER TABLE residents ADD CONSTRAINT residents_gender_chk CHECK (gender IS NULL OR gender IN ('male', 'female', 'other'))");
        DB::statement("ALTER TABLE residents ADD CONSTRAINT residents_nik_pair_chk CHECK ((nik_encrypted IS NULL AND nik_hash IS NULL) OR (nik_encrypted IS NOT NULL AND nik_hash IS NOT NULL))");
        DB::statement("ALTER TABLE residents ADD CONSTRAINT residents_child_order_chk CHECK (child_order IS NULL OR child_order BETWEEN 1 AND 99)");
        DB::statement("ALTER TABLE residents ADD CONSTRAINT residents_status_chk CHECK (record_status IN ('active', 'moved', 'deceased', 'inactive'))");
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS residents_one_household_head_idx');
        Schema::dropIfExists('residents');
    }
};
