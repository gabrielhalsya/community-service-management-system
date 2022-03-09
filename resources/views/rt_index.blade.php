@extends('home')

@section('title','Profil Rukun Tetangga')

@section('content')
<div class="container-fluid mt-4">
    <!-- Data KK-->
    <div class="card border-left-primary shadow mb-4 container">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="h3 mb-2 text-gray-800">Profil Rumah Tangga</h1>
                    <p class="mb-4">Lakukan pembaruan dan lihat profil keluarga Nagari Pakandangan disini</p>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-primary btn mb-3 float-right" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                        <i class="fas fa-plus fa-sm text-white-50"></i>
                        Tambah Profil RT Baru
                    </a>
                </div>
            </div>
            
            <!-- Collapse Input-->
            <div class="collapse card p-4 mb-4 text-gray-900" id="collapseExample">
                <form action="/rt/store" method="POST">
                    {{ csrf_field() }}
                    <p class="h5 mb-4 text-gray-900"> <strong>Data enumerator</strong></p>
                    <div class="form-row mb-4">
                        <div class="col-sm-4">
                            <label for="">Nama</label>
                            <input type="text" class="form-control" name="enum_nama" required>
                        </div>
                        <div class="col-sm-4">
                            <label for="alamatenum">Alamat</label>
                            <input type="text" class="form-control" name="enum_alamat" id="alamatenum"></div>
                        <div class="col-sm-4">
                            <label for="">Nomer HP</label>
                            <input type="text" class="form-control" name="enum_no_hp">
                        </div>
                    </div><hr>
                    <p class="h5 mb-4 text-gray-900"> <strong>Data Keluarga</strong></p>
                    <div class="form-row mb-3">
                        <div class="col mb-3"><label for="">Provinsi</label><input type="text" class="form-control" name="prov" value="Provinsi Sumatera Barat" placeholder="Provinsi"></div>
                        <div class="col mb-3"><label for="">Kabupaten/Kota</label><input type="text" class="form-control" name="kab" value="Kabupaten Padang Pariaman" placeholder="Kab/Kota"></div>
                        <div class="col mb-3"><label for="">Kecamatan</label><input type="text" class="form-control" name="kec" value="Kecamatan Enam Lingkung" placeholder="Kecamatan"></div>
                        <div class="col mb-3"><label for="">Kelurahan/Desa</label><input type="text" class="form-control" name="desa" value="Nagari Pakandangan" placeholder="Desa/Keluarahan"></div>
                        <div class="col mb-3"><label for="">RT/RW</label><input type="text" class="form-control" name="rtrw" value="" placeholder="RT/RW"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Nama Kepala Keluarga</label><input type="text" class="form-control" name="nama_kepala" placeholder="Nama Kepala Keluarga"></div>
                        <div class="col-sm mb-3"><label for="">NIK Kepala Keluarga</label><input type="text" class="form-control" name="nik_kepala" placeholder="Nik Kepala Keluarga"></div>
                        <div class="col-sm mb-3"><label for="">No KK</label><input type="text" class="form-control" name="no_kk" placeholder="Nik Kepala Keluarga"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm"><label for="">Alamat Lengkap</label><input type="text" class="form-control" name="alamat" placeholder="Alamat"></div>
                        <div class="col-sm-3 mb-3"><label for="">Nomor HP</label><input type="text" class="form-control" name="no_hp" placeholder="08XXXXXXX"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm-3 mb-3"><label for="">Status Tempat Tinggal</label><input type="text" class="form-control" name="status_tempat_tinggal"  placeholder="Kontrak,Dinas,Milik Sendiri,dsb" placeholder=""></div>
                        <div class="col-sm-3 mb-3"><label for="">Status Lahan Tempat Tinggal</label><input type="text" class="form-control" name="status_lahan" placeholder="Milik Sendiri/Org Lain/Tanah Negara"></div>
                        <div class="col-sm mb-3">
                            <label for="">Luas Lantai(m2)</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="luas_lantai" placeholder="">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2">m2</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm mb-3">
                            <label for="">Luas Lahan(m2)</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="luas_lahan" placeholder="">
                                <div class="input-group-append">
                                    <span class="input-group-text" id="basic-addon2">m2</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm-3 mb-3"><label for="">Jenis Lantai</label><input type="text" class="form-control" placeholder="Keramik/granit/kayu/Tanah,Dsb" name="jenis_lantai" ></div>
                        <div class="col-sm-3 mb-3"><label for="">Bahan Dinding</label><input type="text" class="form-control" name="dinding" placeholder="Semen/Beton/Kayu Kualitas tinggi, Kayu kualitas rendah/bambu"></div>
                        <div class="col-sm mb-3"><label for="">Jendela</label><input type="text" class="form-control" name="jendela" placeholder="Ada/Tidak, Berfungsi/Tidak"></div>
                        <div class="col-sm mb-3"><label for="">Bahan Atap</label><input type="text" class="form-control" name="atap" placeholder="Genteng/Kayu/Jerami"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Penerangan Rumah</label><input type="text" class="form-control" name="penerangan" placeholder="PLN/Non PLN/Lampu Minyak/Lilin"></div>
                        <div class="col-sm mb-3"><label for="">Energi Untuk Memasak</label><input type="text" class="form-control" name="energi_masak" placeholder="elpiji/kayu bakar/ dsb"></div>
                        <div class="col-sm mb-3"><label for="">Sumber Kayu(kalau pakai)</label><input type="text" class="form-control" name="sumber_kayu" placeholder="ambil sendiri/beli/dsb"></div>
                        <div class="col-sm mb-3"><label for="">Tempat Pembuangan Sampah</label><input type="text" class="form-control" name="buang_sampah" placeholder="kebun/sungai/drainase/dibakar/diangkut"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Fasilitas MKCK</label><input type="text" class="form-control" name="mck" placeholder="Sendiri/Berkelimpok/Umum"></div>
                        <div class="col-sm mb-3"><label for="">Sumber Air Mandi</label><input type="text" class="form-control" name="sumber_airmandi" placeholder="Ledeng/Perpipaan Berbayar/Sungai dsb"></div>
                        <div class="col-sm mb-3"><label for="">Fasilitas BAB</label><input type="text" class="form-control" name="fasilitas_bab" placeholder="Jamban Sendiri/Bersama/Umum dsb"></div>
                        <div class="col-sm mb-3"><label for="">Sumber Air Minum</label><input type="text" class="form-control" name="sumber_minum" placeholder="Ledeng/Perpipaan/Air Isi Ulang/Kemasan"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm-3 mb-3"><label for="">Tempat Pembuangan Limbah cair</label><input type="text" class="form-control" name="tempatbuang_limbah_cair" placeholder="Tangki/Pengelolaan Limbah/Sawah/Lubang"></div>
                        <div class="col-sm-3 mb-3"><label for="">Rumah Berada di bawah SUTET/SUTT/STTAS</label><input type="text" class="form-control" name="rumah_sutet" placeholder="Ya/Tidak"></div>
                    </div><hr>
                    <p class="h5 mb-4 text-gray-900"> <strong>Akses Lokasi Pendidikan</strong></p>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi PAUD Terdekat</label><input type="text" class="form-control" name="paud" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh PAUD Terdekat</label><input type="text" class="form-control" name="wpaud" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses PAUD Terdekat</label><input type="text" class="form-control" name="apaud" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi TK/RA Terdekat</label><input type="text" class="form-control" name="tk" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh TK/RA Terdekat</label><input type="text" class="form-control" name="wtk" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses TK/RA Terdekat</label><input type="text" class="form-control" name="atk" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi SD/MI Terdekat</label><input type="text" class="form-control" name="sd" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh SD/MI Terdekat</label><input type="text" class="form-control" name="wsd" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses SD/MI Terdekat</label><input type="text" class="form-control" name="asd" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi SMP/MTs Terdekat</label><input type="text" class="form-control" name="smp" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh SMP/MTs Terdekat</label><input type="text" class="form-control" name="wsmp" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses SMP/MTs Terdekat</label><input type="text" class="form-control" name="asmp" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi SMA/MA Terdekat</label><input type="text" class="form-control" name="sma" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh SMA/MA Terdekat</label><input type="text" class="form-control" name="wsma" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses SMA/MA Terdekat</label><input type="text" class="form-control" name="asma" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Perguruan Tinggi Terdekat</label><input type="text" class="form-control" name="perguruan_tinggi" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Perguruan Tinggi Terdekat</label><input type="text" class="form-control" name="wperguruan_tinggi" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Perguruang TInggi Terdekat</label><input type="text" class="form-control" name="aperguruan_tinggi" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Pesantren Terdekat</label><input type="text" class="form-control" name="pesantren" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Pesantren Terdekat</label><input type="text" class="form-control" name="wpesantren" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Pesantren Terdekat</label><input type="text" class="form-control" name="apesantren" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Seminari Terdekat</label><input type="text" class="form-control" name="seminari" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Seminari Terdekat</label><input type="text" class="form-control" name="wseminari" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Semoinari Terdekat</label><input type="text" class="form-control" name="aseminari" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Pendidikan keagamaan Terdekat</label><input type="text" class="form-control" name="pendidikan_keagamaan" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Pendidikan keagamaan Terdekat</label><input type="text" class="form-control" name="wpendidikan_keagamaan" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Pendidikan keagamaan Terdekat</label><input type="text" class="form-control" name="apendidikan_keagamaan" placeholder="mudah/sulit"></div>
                    </div><hr>
                    <p class="h5 mb-4 text-gray-900"> <strong>Akses Lokasi Pelayanan Kesehatan</strong></p>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Rumah Sakit Terdekat</label><input type="text" class="form-control" name="jrs" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Rumah Sakit Terdekat</label><input type="text" class="form-control" name="wrs" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Rumah Sakit Terdekat</label><input type="text" class="form-control" name="ars" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Rumah Sakit Bersalin Terdekat</label><input type="text" class="form-control" name="jrs_bersalin" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Rumah Sakit BersalinTerdekat</label><input type="text" class="form-control" name="wrs_bersalin" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Rumah Sakit Bersalin Terdekat</label><input type="text" class="form-control" name="ars_bersalin" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Poliklinik Terdekat</label>
                            <input type="text" class="form-control" name="jpoliklinik" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Poliklinik Terdekat</label>
                            <input type="text" class="form-control" name="wpoliklinik" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Poliklinik Terdekat</label>
                            <input type="text" class="form-control" name="apoliklinik" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Puskesmas Terdekat</label>
                            <input type="text" class="form-control" name="jpuskesmas" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Puskesmas Terdekat</label>
                            <input type="text" class="form-control" name="wpuskesmas" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Puskesmas Terdekat</label>
                            <input type="text" class="form-control" name="apuskesmas" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Puskesmas Pembantu Terdekat</label><input type="text" class="form-control" name="jpustu" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Puskesmas Pembantu Terdekat</label><input type="text" class="form-control" name="wpustu" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Puskesmas Pembantu Terdekat</label><input type="text" class="form-control" name="apustu" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Polindes Terdekat</label><input type="text" class="form-control" name="jpolindes" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Polindes Terdekat</label><input type="text" class="form-control" name="wpolindes" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Polindes Terdekat</label><input type="text" class="form-control" name="apolindes" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Poskesdes Terdekat</label><input type="text" class="form-control" name="jposkesdes" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Poskesdes Terdekat</label><input type="text" class="form-control" name="wposkesdes" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Poskesdes Terdekat</label><input type="text" class="form-control" name="aposkesdes" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Posyandu Terdekat</label><input type="text" class="form-control" name="jposyandu" placeholder="(km)"></div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Posyandu Terdekat</label><input type="text" class="form-control" name="wposyandu" placeholder="(jam)"></div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Posyandu Terdekat</label><input type="text" class="form-control" name="aposyandu" placeholder="mudah/sulit"></div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Apotik Terdekat</label>
                            <input type="text" class="form-control" name="japotik" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Apotik Terdekat</label>
                            <input type="text" class="form-control" name="wapotik" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Apotik Terdekat</label>
                            <input type="text" class="form-control" name="aapotik" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Toko Obat Terdekat</label>
                            <input type="text" class="form-control" name="jtoko_obat" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Toko Obat Terdekat</label>
                            <input type="text" class="form-control" name="wtoko_obat" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Toko Obat Terdekat</label>
                            <input type="text" class="form-control" name="atoko_obat" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Dokter Spesialis Terdekat</label>
                            <input type="text" class="form-control" name="jdokter_spesialis" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Dokter Spesialis Terdekat</label>
                            <input type="text" class="form-control" name="wdokter_spesialis" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Dokter Spesialis Terdekat</label>
                            <input type="text" class="form-control" name="adokter_spesialis" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Dokter Umum Terdekat</label>
                            <input type="text" class="form-control" name="jdokter_umum" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Dokter Umum Terdekat</label>
                            <input type="text" class="form-control" name="wdokter_umum" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Dokter Umum Terdekat</label>
                            <input type="text" class="form-control" name="adokter_umum" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Bidan Terdekat</label>
                            <input type="text" class="form-control" name="jbidan" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Bidan Terdekat</label>
                            <input type="text" class="form-control" name="wbidan" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Bidan Terdekat</label>
                            <input type="text" class="form-control" name="abidan" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Tenaga Kesehatan Terdekat</label>
                            <input type="text" class="form-control" name="jtenaga_kesehatan" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Tenaga Kesehatan Terdekat</label>
                            <input type="text" class="form-control" name="wtenaga_kesehatan" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Tenaga Kesehatan Terdekat</label>
                            <input type="text" class="form-control" name="atenaga_kesehatan" placeholder="mudah/sulit">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jarak lokasi Dukun Terdekat</label>
                            <input type="text" class="form-control" name="jdukun" placeholder="(km)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Dukun Terdekat</label>
                            <input type="text" class="form-control" name="wdukun" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Dukun Terdekat</label>
                            <input type="text" class="form-control" name="adukun" placeholder="mudah/sulit">
                        </div>
                    </div><hr>
                    <p class="h5 mb-4 text-gray-900"> <strong>Akses Prasarana dan Sarana Transportasi</strong></p>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Lokasi Pekerjaan Utama</label>
                            <input type="text" class="form-control" name="transport_terlama_lokkerja" placeholder="Darat/Air/Udara">
                        </div>
                        <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju Lokasi Pekerjaan Utama</label>
                            <input type="text" class="form-control" name="transport_umum_lokerja" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi Pekerjaan Utama</label>
                            <input type="text" class="form-control" name="waktu_menuju_lokerja" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju Lokasi Pekerjaan Utama</label>
                            <input type="text" class="form-control" name="biaya1x_menuju_lokerja" placeholder="(Rp)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju Lokasi Pekerjaan Utama</label>
                            <input type="text" class="form-control" name="kemudahan_menuju_lokerja" placeholder="(mudah/sulit)">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Lokasi Pertanian yang sedang diusahakan</label>
                            <input type="text" class="form-control" name="transport_terlama_usahatani" placeholder="Darat/Air/Udara">
                        </div>
                        <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju Lokasi Pertanian yang sedang diusahakan</label>
                            <input type="text" class="form-control" name="transport_umum_usahatani" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi Pertanian yang sedang diusahakan</label>
                            <input type="text" class="form-control" name="waktu_menuju_usahatani" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju Lokasi Pertanian yang sedang diusahakan</label>
                            <input type="text" class="form-control" name="biaya1x_menuju_usahatani" placeholder="(Rp)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju Lokasi Pertanian yang sedang diusahakan</label>
                            <input type="text" class="form-control" name="kemudahan_menuju_usahatani" placeholder="(mudah/sulit)">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Sekolah</label>
                            <input type="text" class="form-control" name="transport_terlama_sekolah" placeholder="Darat/Air/Udara">
                        </div>
                        <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju Sekolah</label>
                            <input type="text" class="form-control" name="transport_umum_sekolah" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi Sekolah</label>
                            <input type="text" class="form-control" name="waktu_menuju_sekolah" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju Sekolah</label>
                            <input type="text" class="form-control" name="biaya1x_menuju_sekolah" placeholder="(Rp)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju Sekolah</label>
                            <input type="text" class="form-control" name="kemudahan_menuju_sekolah" placeholder="(mudah/sulit)">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju tempat Berobat</label>
                            <input type="text" class="form-control" name="transport_terlama_berobat" placeholder="Darat/Air/Udara">
                        </div>
                        <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju tempat berobat</label>
                            <input type="text" class="form-control" name="transport_umum_berobat" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi tempat berobat</label>
                            <input type="text" class="form-control" name="waktu_menuju_berobat" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju tempat beobat</label>
                            <input type="text" class="form-control" name="biaya1x_menuju_berobat" placeholder="(Rp)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju tempat berobat</label>
                            <input type="text" class="form-control" name="kemudahan_menuju_berobat" placeholder="(mudah/sulit)">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Tempat ibadah</label>
                            <input type="text" class="form-control" name="transport_terlama_tibadah" placeholder="Darat/Air/Udara">
                        </div>
                        <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju tempat ibadah</label>
                            <input type="text" class="form-control" name="transport_umum_tibadah" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi tmpat ibadah</label>
                            <input type="text" class="form-control" name="waktu_menuju_tibadah" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju tempat ibadah</label>
                            <input type="text" class="form-control" name="biaya1x_menuju_tibadah" placeholder="(Rp)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju tempat ibadah</label>
                            <input type="text" class="form-control" name="kemudahan_menuju_tibadah" placeholder="(mudah/sulit)">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Tempat rekreasi</label>
                            <input type="text" class="form-control" name="transport_terlama_rekreasi" placeholder="Darat/Air/Udara">
                        </div>
                        <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju tempat rekreasi</label>
                            <input type="text" class="form-control" name="transport_umum_rekreasi" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi tmpat rekreasi</label>
                            <input type="text" class="form-control" name="waktu_menuju_rekreasi" placeholder="(jam)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju tempat rekreasi</label>
                            <input type="text" class="form-control" name="biaya1x_menuju_rekreasi" placeholder="(Rp)">
                        </div>
                        <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju tempat rekreasi</label>
                            <input type="text" class="form-control" name="kemudahan_menuju_rekreasi" placeholder="(mudah/sulit)">
                        </div>
                    </div><hr>
                    <p class="h5 mb-4 text-gray-900"> <strong>Pemanfaatan/Penerima Program pemerintah</strong></p>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">BLT Dana Desa</label>
                            <input type="text" class="form-control" name="blt" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Program Keluarga Harapan</label>
                            <input type="text" class="form-control" name="pkh" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Bantuan Sosial Tunai</label>
                            <input type="text" class="form-control" name="bansos_tunai" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Banpres</label>
                            <input type="text" class="form-control" name="banpres" placeholder="Ya/Tidak">
                        </div>
                    </div>
                    <div class="form-row mb-3">
                        <div class="col-sm mb-3"><label for="">Bantuan UMKM</label>
                            <input type="text" class="form-control" name="umkm" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Bantuan Untuk Pekerja</label>
                            <input type="text" class="form-control" name="pekerja" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Bantuan Pendidikan Anak</label>
                            <input type="text" class="form-control" name="pendidikan_anak" placeholder="Ya/Tidak">
                        </div>
                        <div class="col-sm mb-3"><label for="">Bantuan Lainnya</label>
                            <input type="text" class="form-control" name="bantuan_lainnya" placeholder="sebutkan bentuan pemerintah lainnya">
                        </div>
                    </div>
                    <input type="submit" value="Simpan Data" class="btn btn-primary btn-block mt-4">
                </form>
            </div>
            <!-- /.Collapse Input-->
            
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No KK</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No KK</th>
                            <th>Nama Kepala Keluarga</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($keluarga as $p)
                        <tr>
                            <td>{{$p->no_kk}}</td>
                            <td>{{$p->nama_kepala}}</td>
                            <td>{{$p->alamat}}</td>
                            <td>
                                <a href="/rt_detail_{{$p->id}}" class="btn btn-primary">Detail</a>
                                <a href="/rt_edit_{{$p->id}}" class="btn btn-warning" >Ubah</a>
                                <a href="/rt/hapus/{{$p->id}}" class="btn btn-danger">Hapus</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
            </table>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection