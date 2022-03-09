<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKkTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kk', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('no_kk',16);
            $table->text('alamat')->nullable($value = true);
            $table->text('rtrw')->nullable($value = true);
            $table->text('kd_pos')->nullable($value = true);
            $table->string('nik_kepala',16);
            $table->text('desa')->default('Pakandangan');
            $table->text('kec')->default('Enam Lingkung');
            $table->text('kab')->default('Padang Pariaman');
            $table->text('prov')->default('Sumatera Barat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kk');
    }
}
