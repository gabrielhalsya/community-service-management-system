<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('family_cards', function (Blueprint $table): void {
            $table->id();
            $table->text('kk_number_encrypted');
            $table->char('kk_number_hash', 64)->unique();
            $table->char('household_head_nik_hash', 64)->nullable()->index();
            $table->foreignId('neighborhood_id')->nullable()->constrained()->restrictOnDelete();
            $table->text('address_encrypted')->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('village_name', 100)->nullable();
            $table->string('district_name', 100)->nullable();
            $table->string('regency_name', 120)->nullable();
            $table->string('province_name', 120)->nullable();
            $table->string('record_status', 24)->default('active')->index();
            $table->unsignedBigInteger('legacy_source_id')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index('neighborhood_id');
        });

        DB::statement("ALTER TABLE family_cards ADD CONSTRAINT family_cards_number_pair_chk CHECK (kk_number_encrypted <> '' AND kk_number_hash ~ '^[0-9a-f]{64}$')");
        DB::statement("ALTER TABLE family_cards ADD CONSTRAINT family_cards_status_chk CHECK (record_status IN ('active', 'inactive'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('family_cards');
    }
};
