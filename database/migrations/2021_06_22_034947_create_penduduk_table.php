<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendudukTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penduduk', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->text('nama');
            $table->string('nik',16);
            $table->string('no_kk',16);
            $table->text('jekkel')->nullable($value = true);
            $table->text('tempat_lahir')->nullable($value = true);
            $table->text('tanggal_lahir')->nullable($value = true);
            $table->text('agama')->nullable($value = true);
            $table->text('pendidikan')->nullable($value = true);
            $table->text('jenis_pekerjaan')->nullable($value = true);
            $table->text('darah')->nullable($value = true);
            $table->text('status_kawin')->nullable($value = true);
            $table->text('tanggal_kawin')->nullable($value = true);
            $table->text('status_hub')->nullable($value = true);
            $table->text('kewarganegaraan')->nullable($value = true);
            $table->text('no_paspor')->nullable($value = true);
            $table->text('no_kitap')->nullable($value = true);
            $table->text('nama_ayah')->nullable($value = true);
            $table->text('nama_ibu')->nullable($value = true);
            $table->text('anakke')->nullable($value = true);
            $table->text('suku')->nullable($value = true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('penduduk');
    }
}
