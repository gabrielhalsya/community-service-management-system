<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKeluargaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('keluarga', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->text('enum_nama')->nullable($value = true);
            $table->text('enum_alamat')->nullable($value = true);
            $table->text('enum_no_hp')->nullable($value = true);
            $table->text('prov')->default('Sumatera Barat');
            $table->text('kab')->default('Kabupaten Padang Pariaman');
            $table->text('kec')->default('Enam Lingkung');
            $table->text('desa')->default('Pakandangan');
            $table->text('rtrw')->nullable($value = true);
            $table->text('nama_kepala')->nullable($value = true);
            $table->text('alamat')->nullable($value = true);
            $table->text('no_hp')->nullable($value = true);
            $table->text('no_telp')->nullable($value = true);
            $table->string('no_kk',16);
            $table->string('nik_kepala',16);
            $table->text('status_tempat_tinggal')->nullable($value = true);
            $table->text('status_lahan')->nullable($value = true);
            $table->text('luas_lantai')->nullable($value = true);
            $table->text('luas_lahan')->nullable($value = true);
            $table->text('jenis_lantai')->nullable($value = true);
            $table->text('dinding')->nullable($value = true);
            $table->text('jendela')->nullable($value = true);
            $table->text('atap')->nullable($value = true);
            $table->text('penerangan')->nullable($value = true);
            $table->text('energi_masak')->nullable($value = true);
            $table->text('sumber_kayu')->nullable($value = true);
            $table->text('buang_sampah')->nullable($value = true);
            $table->text('mck')->nullable($value = true);
            $table->text('sumber_airmandi')->nullable($value = true);
            $table->text('fasilitas_bab')->nullable($value = true);
            $table->text('sumber_minum')->nullable($value = true);
            $table->text('tempatbuang_limbah_cair')->nullable($value = true);
            $table->text('rumah_sutet')->nullable($value = true);
            $table->text('paud')->nullable($value = true);//jarak
            $table->text('wpaud')->nullable($value = true);//waktu tempuh
            $table->text('apaud')->nullable($value = true);//kemudahan akses
            $table->text('tk')->nullable($value = true);
            $table->text('wtk')->nullable($value = true);
            $table->text('atk')->nullable($value = true);
            $table->text('sd')->nullable($value = true);
            $table->text('wsd')->nullable($value = true);
            $table->text('asd')->nullable($value = true);
            $table->text('smp')->nullable($value = true);
            $table->text('wsmp')->nullable($value = true);
            $table->text('asmp')->nullable($value = true);
            $table->text('sma')->nullable($value = true);
            $table->text('wsma')->nullable($value = true);
            $table->text('asma')->nullable($value = true);
            $table->text('perguruan_tinggi')->nullable($value = true);
            $table->text('wperguruan_tinggi')->nullable($value = true);
            $table->text('aperguruan_tinggi')->nullable($value = true);
            $table->text('pesantren')->nullable($value = true);
            $table->text('wpesantren')->nullable($value = true);
            $table->text('apesantren')->nullable($value = true);
            $table->text('seminari')->nullable($value = true);
            $table->text('wseminari')->nullable($value = true);
            $table->text('aseminari')->nullable($value = true);
            $table->text('pendidikan_keagamaan')->nullable($value = true);
            $table->text('wpendidikan_keagamaan')->nullable($value = true);
            $table->text('apendidikan_keagamaan')->nullable($value = true);
            $table->text('jrs')->nullable($value = true);//jarak(km)
            $table->text('wrs')->nullable($value = true);//waktu tempuh(jam)
            $table->text('ars')->nullable($value = true);//kemudahan akses(mudah/sulit)
            $table->text('jrs_bersalin')->nullable($value = true);
            $table->text('wrs_bersalin')->nullable($value = true);
            $table->text('ars_bersalin')->nullable($value = true);
            $table->text('jpoliklinik')->nullable($value = true);
            $table->text('wpoliklinik')->nullable($value = true);
            $table->text('apoliklinik')->nullable($value = true);
            $table->text('jpuskesmas')->nullable($value = true);
            $table->text('wpuskesmas')->nullable($value = true);
            $table->text('apuskesmas')->nullable($value = true);
            $table->text('jpustu')->nullable($value = true);
            $table->text('wpustu')->nullable($value = true);
            $table->text('apustu')->nullable($value = true);
            $table->text('jpolindes')->nullable($value = true);
            $table->text('wpolindes')->nullable($value = true);
            $table->text('apolindes')->nullable($value = true);
            $table->text('jposkesdes')->nullable($value = true);
            $table->text('wposkesdes')->nullable($value = true);
            $table->text('aposkesdes')->nullable($value = true);
            $table->text('jposyandu')->nullable($value = true);
            $table->text('wposyandu')->nullable($value = true);
            $table->text('aposyandu')->nullable($value = true);
            $table->text('japotik')->nullable($value = true);
            $table->text('wapotik')->nullable($value = true);
            $table->text('aapotik')->nullable($value = true);
            $table->text('jtoko_obat')->nullable($value = true);
            $table->text('wtoko_obat')->nullable($value = true);
            $table->text('atoko_obat')->nullable($value = true);
            $table->text('jdokter_spesialis')->nullable($value = true);
            $table->text('wdokter_spesialis')->nullable($value = true);
            $table->text('adokter_spesialis')->nullable($value = true);
            $table->text('jdokter_umum')->nullable($value = true);
            $table->text('wdokter_umum')->nullable($value = true);
            $table->text('adokter_umum')->nullable($value = true);
            $table->text('jbidan')->nullable($value = true);
            $table->text('wbidan')->nullable($value = true);
            $table->text('abidan')->nullable($value = true);
            $table->text('jtenaga_kesehatan')->nullable($value = true);
            $table->text('wtenaga_kesehatan')->nullable($value = true);
            $table->text('atenaga_kesehatan')->nullable($value = true);
            $table->text('jdukun')->nullable($value = true);
            $table->text('wdukun')->nullable($value = true);
            $table->text('adukun')->nullable($value = true);
            $table->text('transport_terlama_lokkerja')->nullable($value = true);//darat/air/udara menuju lokasi kerja utama
            $table->text('transport_umum_lokerja')->nullable($value = true);//penggunaan transportasi umum(ya/tidak) menuju lokasi kerja utama
            $table->text('waktu_menuju_lokerja')->nullable($value = true);//wajtu tempuh menuju lokasi kerja utama
            $table->text('biaya1x_menuju_lokerja')->nullable($value = true);//biaya sekali jalan menuju lokasi kerja utama
            $table->text('kemudahan_menuju_lokerja')->nullable($value = true);//kemudahan akses menuju lokasi kerja utama
            $table->text('transport_terlama_usahatani')->nullable($value = true);
            $table->text('transport_umum_usahatani')->nullable($value = true);
            $table->text('waktu_menuju_usahatani')->nullable($value = true);
            $table->text('biaya1x_menuju_usahatani')->nullable($value = true);
            $table->text('kemudahan_menuju_usahatani')->nullable($value = true);
            $table->text('transport_terlama_sekolah')->nullable($value = true);
            $table->text('transport_umum_sekolah')->nullable($value = true);
            $table->text('waktu_menuju_sekolah')->nullable($value = true);
            $table->text('biaya1x_menuju_sekolah')->nullable($value = true);
            $table->text('kemudahan_menuju_sekolah')->nullable($value = true);
            $table->text('transport_terlama_berobat')->nullable($value = true);
            $table->text('transport_umum_berobat')->nullable($value = true);
            $table->text('waktu_menuju_berobat')->nullable($value = true);
            $table->text('biaya1x_menuju_berobat')->nullable($value = true);
            $table->text('kemudahan_menuju_berobat')->nullable($value = true);
            $table->text('transport_terlama_tibadah')->nullable($value = true);
            $table->text('transport_umum_tibadah')->nullable($value = true);
            $table->text('waktu_menuju_tibadah')->nullable($value = true);
            $table->text('biaya1x_menuju_tibadah')->nullable($value = true);
            $table->text('kemudahan_menuju_tibadah')->nullable($value = true);
            $table->text('transport_terlama_rekreasi')->nullable($value = true);
            $table->text('transport_umum_rekreasi')->nullable($value = true);
            $table->text('waktu_menuju_rekreasi')->nullable($value = true);
            $table->text('biaya1x_menuju_rekreasi')->nullable($value = true);
            $table->text('kemudahan_menuju_rekreasi')->nullable($value = true);
            $table->text('blt')->nullable($value = true);
            $table->text('pkh')->nullable($value = true);
            $table->text('bansos_tunai')->nullable($value = true);
            $table->text('banpres')->nullable($value = true);
            $table->text('umkm')->nullable($value = true);
            $table->text('pekerja')->nullable($value = true);
            $table->text('pendidikan_anak')->nullable($value = true);
            $table->text('bantuan_lainnya')->nullable($value = true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('keluarga');
    }
}
