<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('survey_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('resident_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('family_card_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('survey_type', 40)->index();
            $table->date('surveyed_at')->nullable()->index();
            $table->string('enumerator_name', 120)->nullable();
            $table->text('payload')->nullable();
            $table->boolean('needs_review')->default(false)->index();
            $table->string('review_note', 500)->nullable();
            $table->string('source_table', 64)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->unique(['source_table', 'source_id']);
            $table->index(['family_card_id', 'survey_type', 'surveyed_at']);
            $table->index(['resident_id', 'survey_type', 'surveyed_at']);
        });

        DB::statement('ALTER TABLE survey_records ADD CONSTRAINT survey_records_single_owner_chk CHECK (resident_id IS NULL OR family_card_id IS NULL)');
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_records');
    }
};
