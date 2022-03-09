<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIndividuTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('individu', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('no_kk',16);
            $table->string('nik',16);
            $table->text('nama')->nullable($value = true);
            $table->text('jekel')->nullable($value = true);
            $table->text('tempat_lahir')->nullable($value = true);
            $table->text('tanggal_lahir')->nullable($value = true);
            $table->text('status_nikah')->nullable($value = true);
            $table->text('agama')->nullable($value = true);
            $table->text('suku')->nullable($value = true);
            $table->text('warganegara')->nullable($value = true);
            $table->text('no_hp')->nullable($value = true);
            $table->text('no_wa')->nullable($value = true);
            $table->text('email')->nullable($value = true);
            $table->text('fb')->nullable($value = true);
            $table->text('twt')->nullable($value = true);
            $table->text('ig')->nullable($value = true);
            $table->text('kondisi_pekerjaan')->nullable($value = true);
            $table->text('pekerjaan')->nullable($value = true);
            $table->text('jamsos_kerja')->nullable($value = true);
            $table->text('padi')->nullable($value = true);
            $table->text('ppadi')->nullable($value = true);
            $table->text('epadi')->nullable($value = true);
            $table->text('palawija')->nullable($value = true);
            $table->text('pepalawija')->nullable($value = true);
            $table->text('epalawija')->nullable($value = true);
            $table->text('hortikultura')->nullable($value = true);
            $table->text('phortikultura')->nullable($value = true);
            $table->text('ehortikultura')->nullable($value = true);
            $table->text('karet')->nullable($value = true);
            $table->text('pkaret')->nullable($value = true);
            $table->text('ekaret')->nullable($value = true);
            $table->text('ksawit')->nullable($value = true);
            $table->text('pksawit')->nullable($value = true);
            $table->text('eksawit')->nullable($value = true);
            $table->text('kopi')->nullable($value = true);
            $table->text('pkopi')->nullable($value = true);
            $table->text('ekopi')->nullable($value = true);
            $table->text('kakao')->nullable($value = true);
            $table->text('pkakao')->nullable($value = true);
            $table->text('ekakao')->nullable($value = true);
            $table->text('kelapa')->nullable($value = true);
            $table->text('pkelapa')->nullable($value = true);
            $table->text('ekelapa')->nullable($value = true);
            $table->text('lada')->nullable($value = true);
            $table->text('plada')->nullable($value = true);
            $table->text('elada')->nullable($value = true);
            $table->text('cengkeh')->nullable($value = true);
            $table->text('pcengkeh')->nullable($value = true);
            $table->text('ecengkeh')->nullable($value = true);
            $table->text('tembakau')->nullable($value = true);
            $table->text('ptembakau')->nullable($value = true);
            $table->text('etembakau')->nullable($value = true);
            $table->text('tebu')->nullable($value = true);
            $table->text('ptebu')->nullable($value = true);
            $table->text('etebu')->nullable($value = true);
            $table->text('sapipotong')->nullable($value = true);
            $table->text('psapipotong')->nullable($value = true);
            $table->text('esapipotong')->nullable($value = true);
            $table->text('sususapi')->nullable($value = true);
            $table->text('psususapi')->nullable($value = true);
            $table->text('esususapi')->nullable($value = true);
            $table->text('domba')->nullable($value = true);
            $table->text('pdomba')->nullable($value = true);
            $table->text('edomba')->nullable($value = true);
            $table->text('kuda')->nullable($value = true);
            $table->text('pkuda')->nullable($value = true);
            $table->text('ekuda')->nullable($value = true);
            $table->text('kerbau')->nullable($value = true);
            $table->text('pkerbau')->nullable($value = true);
            $table->text('ekerbau')->nullable($value = true);
            $table->text('ternakbesarlain')->nullable($value = true);
            $table->text('pternakbesarlain')->nullable($value = true);
            $table->text('eternakbesarlain')->nullable($value = true);
            $table->text('ayampedaging')->nullable($value = true);
            $table->text('payampedaging')->nullable($value = true);
            $table->text('eayampedaging')->nullable($value = true);
            $table->text('telurayam')->nullable($value = true);
            $table->text('ptelurayam')->nullable($value = true);
            $table->text('etelurayam')->nullable($value = true);
            $table->text('ternakkecillain')->nullable($value = true);
            $table->text('pternakkecillain')->nullable($value = true);
            $table->text('eternakkecillain')->nullable($value = true);
            $table->text('perikanantangkap')->nullable($value = true);
            $table->text('pperikanantangkap')->nullable($value = true);
            $table->text('eperikanantangkap')->nullable($value = true);
            $table->text('perikananbudidaya')->nullable($value = true);
            $table->text('pperikananbudidaya')->nullable($value = true);
            $table->text('eperikananbudidaya')->nullable($value = true);
            $table->text('bambu')->nullable($value = true);
            $table->text('pbambu')->nullable($value = true);
            $table->text('ebambu')->nullable($value = true);
            $table->text('tanamanhutan')->nullable($value = true);
            $table->text('ptanamanhutan')->nullable($value = true);
            $table->text('etanamanhutan')->nullable($value = true);
            $table->text('hasilhutan')->nullable($value = true);
            $table->text('phasilhutan')->nullable($value = true);
            $table->text('ehasilhutan')->nullable($value = true);
            $table->text('satwa_liar')->nullable($value = true);
            $table->text('psatwa_liar')->nullable($value = true);
            $table->text('esatwa_liar')->nullable($value = true);
            $table->text('penangkaran_satwaliar')->nullable($value = true);
            $table->text('ppenangkaran_satwaliar')->nullable($value = true);
            $table->text('epenangkaran_satwaliar')->nullable($value = true);
            $table->text('jasa_pertanian')->nullable($value = true);
            $table->text('pjasa_pertanian')->nullable($value = true);
            $table->text('ejasa_pertanian')->nullable($value = true);
            $table->text('pertambangan')->nullable($value = true);
            $table->text('ppertambangan')->nullable($value = true);
            $table->text('epertambangan')->nullable($value = true);
            $table->text('kerajinan')->nullable($value = true);
            $table->text('pkerajinan')->nullable($value = true);
            $table->text('ekerajinan')->nullable($value = true);
            $table->text('pengolahan')->nullable($value = true);
            $table->text('ppengolahan')->nullable($value = true);
            $table->text('epengolahan')->nullable($value = true);
            $table->text('warung_rm')->nullable($value = true);
            $table->text('pwarung_rm')->nullable($value = true);
            $table->text('angkutan')->nullable($value = true);
            $table->text('pangkutan')->nullable($value = true);
            $table->text('pergudangan')->nullable($value = true);
            $table->text('ppergudangan')->nullable($value = true);
            $table->text('komunikasi')->nullable($value = true);
            $table->text('pkomunikasi')->nullable($value = true);
            $table->text('industri_pengolahan')->nullable($value = true);
            $table->text('perdagangan')->nullable($value = true);
            $table->text('pperdagangan')->nullable($value = true);
            $table->text('jasa_diluar_pertanian')->nullable($value = true);
            $table->text('pjasa_diluar_pertanian')->nullable($value = true);
            $table->text('jlainnya')->nullable($value = true);
            $table->text('pjlainnya')->nullable($value = true);
            $table->text('karyawantetap')->nullable($value = true);
            $table->text('pkaryawantetap')->nullable($value = true);
            $table->text('karyawantidaktetap')->nullable($value = true);
            $table->text('pkaryawantidaktetap')->nullable($value = true);
            $table->text('tni')->nullable($value = true);
            $table->text('ptni')->nullable($value = true);
            $table->text('pns')->nullable($value = true);
            $table->text('ppns')->nullable($value = true);
            $table->text('tki_luar')->nullable($value = true);
            $table->text('ptki_luar')->nullable($value = true);
            $table->text('sumbangan')->nullable($value = true);
            $table->text('psumbangan')->nullable($value = true);
            $table->text('penghasilan_lainnya')->nullable($value = true);
            $table->text('pendapatan_lainnya')->nullable($value = true);
            $table->text('muntaber')->nullable($value = true);
            $table->text('dbd')->nullable($value = true);
            $table->text('campak')->nullable($value = true);
            $table->text('malaria')->nullable($value = true);
            $table->text('fluburung')->nullable($value = true);
            $table->text('covid-19')->nullable($value = true);
            $table->text('hepatitsb')->nullable($value = true);
            $table->text('hepatitse')->nullable($value = true);
            $table->text('difteri')->nullable($value = true);
            $table->text('chikungunya')->nullable($value = true);
            $table->text('leptospirosis')->nullable($value = true);
            $table->text('kolera')->nullable($value = true);
            $table->text('gizi_buruk')->nullable($value = true);
            $table->text('jantung')->nullable($value = true);
            $table->text('tbc')->nullable($value = true);
            $table->text('diabetes_kencing_gula')->nullable($value = true);
            $table->text('lumpuh')->nullable($value = true);
            $table->text('sakit_lainnya')->nullable($value = true);
            $table->text('rs')->nullable($value = true);
            $table->text('rs_bersalin')->nullable($value = true);
            $table->text('puskesmas_rawat_inap')->nullable($value = true);
            $table->text('puskesmas_tidak_inap')->nullable($value = true);
            $table->text('puskesmas_pembantu')->nullable($value = true);
            $table->text('poliklinik')->nullable($value = true);
            $table->text('praktik_dokter')->nullable($value = true);
            $table->text('rumah_bersalin')->nullable($value = true);
            $table->text('poskesdes')->nullable($value = true);
            $table->text('polindes')->nullable($value = true);
            $table->text('apotik')->nullable($value = true);
            $table->text('toko_khusus_obat_jamu')->nullable($value = true);
            $table->text('posyandu')->nullable($value = true);
            $table->text('posbindu')->nullable($value = true);
            $table->text('dukun_bayi')->nullable($value = true);
            $table->text('jamsoskes')->nullable($value = true);
            $table->text('tunanetra')->nullable($value = true);
            $table->text('tunarungu')->nullable($value = true);
            $table->text('tunawicara')->nullable($value = true);
            $table->text('tunarunguwucara')->nullable($value = true);
            $table->text('tunadaksa')->nullable($value = true);
            $table->text('tunagrahita')->nullable($value = true);
            $table->text('tunalaras')->nullable($value = true);
            $table->text('cacatkusta')->nullable($value = true);
            $table->text('cacat_ganda')->nullable($value = true);
            $table->text('dipasung')->nullable($value = true);
            $table->text('pendidikan')->nullable($value = true);
            $table->text('bahasa_sehari2')->nullable($value = true);
            $table->text('bahasa_formal')->nullable($value = true);
            $table->text('kerja_bakti')->nullable($value = true);
            $table->text('siskamling')->nullable($value = true);
            $table->text('menyelenggarakan_jenazah')->nullable($value = true);
            $table->text('menolong_warga_sakit')->nullable($value = true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('individu');
    }
}
