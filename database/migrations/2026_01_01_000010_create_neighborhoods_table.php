<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('neighborhoods', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('rt_number', 8)->nullable();
            $table->string('rw_number', 8)->nullable();
            $table->string('leader_name', 120)->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestampsTz();
            $table->softDeletesTz();
            $table->index(['rw_number', 'rt_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('neighborhoods');
    }
};
