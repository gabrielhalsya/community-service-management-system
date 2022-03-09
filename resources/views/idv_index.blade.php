@extends('home')
@section('title','Profil Rukun Tetangga')
@section('content')
<div class="container-fluid mt-4">
    <!-- Data KK-->
    <div class="card border-left-primary shadow mb-4 container">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="h3 mb-2 text-gray-800">Profil Individual</h1>
                    <p class="mb-4">berisi tentang data profil terkait penghasilan, kesehatan, sosial individual masyarakat.
                        Lakukan pembaruan dan lihat profil individu Nagari Pakandangan disini</p>
                </div>
                <div class="col-sm-6">
                    <a class="btn btn-primary btn mb-3 float-right" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                        <i class="fas fa-plus fa-sm text-white-50"></i>
                        Tambah RT Baru
                    </a>
                </div>
            </div>
            
            <!-- Collapse Input-->
            <div class="collapse card mb-4 text-gray-900" id="collapseExample">
                <form action="/individu/store" method="POST">
                    {{ csrf_field() }}
                    
                    <!-- Deskripsi Pribadi -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Deskripsi Pribadi</h6>
                    </div>
                    <div class="card-body">
                        <form action="">
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="">Nomor kartu keluarga</label>
                                    <input type="text" class="form-control" placeholder="" name="no_kk">
                                </div>
                                <div class="col">
                                    <label for="">Nik</label>
                                    <input type="text" class="form-control" placeholder="" name="nik">
                                </div>
                                <div class="col">
                                    <label for="">Nama</label>
                                    <input type="text" class="form-control" placeholder="" name="nama">
                                </div>
                                <div class="col">
                                    <label for="">Jenis Kelamin</label>
                                    <input type="text" class="form-control" placeholder="Laki-laki/Perempuan" name="jekel">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="">Tempat Lahir</label>
                                    <input type="text" class="form-control" placeholder="" name="tempat_lahir">
                                </div>
                                <div class="col">
                                    <label for="">Tanggal Lahir</label>
                                    <input type="text" class="form-control" placeholder="" name="tanggal_lahir">
                                </div>
                                <div class="col">
                                    <label for="Status Pernikahan">Status Perkawinan</label>
                                    <input type="text" class="form-control" placeholder="Kawin/Tidak kawin/Duda,janda" name="status_nikah">
                                </div>
                                <div class="col">
                                    <label for="">Agama</label>
                                    <input type="text" class="form-control" placeholder="" name="agama">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="">Suku Bangsa</label>
                                    <input type="text" class="form-control" placeholder="" name="suku">
                                </div>
                                <div class="col">
                                    <label for="">Warganegara</label>
                                    <input type="text" class="form-control" placeholder="" name="warganegara">
                                </div>
                                <div class="col">
                                    <label for="">Nomor HP</label>
                                    <input type="text" class="form-control" placeholder="" name="no_hp">
                                </div>
                                <div class="col">
                                    <label for="">Nomor Untuk Whatsapp</label>
                                    <input type="text" class="form-control" placeholder="" name="no_wa">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label for="">Alamat Email Pribadi</label>
                                    <input type="text" class="form-control" placeholder="" name="email">
                                </div>
                                <div class="col">
                                    <label for="">Alamat Facebook Pribadi</label>
                                    <input type="text" class="form-control" placeholder="" name="fb">
                                </div>
                                <div class="col">
                                    <label for="">Alamat twitter Pribadi</label>
                                    <input type="text" class="form-control" placeholder="" name="twt">
                                </div>
                                <div class="col">
                                    <label for="">Alamat Intagram Pribadi</label>
                                    <input type="text" class="form-control" placeholder="" name="ig">
                                </div>
                            </div>
                            <input type="submit" value="Simpan Data" class="btn btn-primary btn-block mt-4">
                        </form>
                    </div>
                    <!-- /Deskripsi Pribadi -->
                    
                    <!-- Pekerjaan -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Deskripsi Pekerjaan</h6>
                    </div>
                    <div class="card-body">
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Kondisi Pekerjaan</label>
                                    <input type="text" class="form-control" placeholder="">
                                </div>
                                <div class="col">
                                    <label for="">Pekerjaan Utama</label>
                                    <input type="text" class="form-control" placeholder="">
                                </div>
                                <div class="col">
                                    <label for="">Jaminan Ketenagakerjaan</label>
                                    <input type="text" class="form-control" placeholder="">
                                </div>
                            </div>
                    </div>
                    <!-- /Pekerjaan -->
                    
                    <!-- Penghasilan -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Sumber Penghasilan</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Padi</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Padi Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Padi Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>

                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Palawija</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Plawija Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Plawija Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Hortikultura (buah/sayur/dll)</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Hortikultura Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Hortikultura Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Karet</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Karet Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Karet Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Sawit</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Sawit Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Sawit Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Kopi</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Kopi Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Kopi Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Kakao</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Kakao Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Kakao Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Kelapa</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Kelapa Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Kelapa Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Lada</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Lada Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Lada Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Cengkeh</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Cengkeh Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Cengkeh Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Tembakau</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Tembakau Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Tembakau Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Tebu</label>
                                <input type="text" class="form-control" placeholder="Ton">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Tebu Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Tebu Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Sapi Potong</label>
                                <input type="text" class="form-control" placeholder="ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Sapi Potong Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Sapi Potong Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Susu Sapi</label>
                                <input type="text" class="form-control" placeholder="Liter">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Susu Sapi Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Susu Sapi Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Domba</label>
                                <input type="text" class="form-control" placeholder="Ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Domba Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Domba Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Kuda</label>
                                <input type="text" class="form-control" placeholder="Ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Kuda Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Kuda Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Ternak Besar Lainnya</label>
                                <input type="text" class="form-control" placeholder="Ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Ternak Besar lainnya Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Ternak Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Kerbau</label>
                                <input type="text" class="form-control" placeholder="Ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Kerbau Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Kerbau Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Ayam</label>
                                <input type="text" class="form-control" placeholder="Ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Ayam Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Ayam Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Telur Ayam</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Telur Ayam Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Telur Ayam Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Ternak Kecil</label>
                                <input type="text" class="form-control" placeholder="Ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Ternak Kecil Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Ternak Kecil Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Perikanan</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Perikanan Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Perikanan Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Perikanan Budidaya</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Perikanan Budidaya Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Budidaya Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Bambu</label>
                                <input type="text" class="form-control" placeholder="Batang">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Bambu Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Bambu Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Budidaya tanaman kehutanan (jati, mahoni, sengon, dll)</label>
                                <input type="text" class="form-control" placeholder="Batang">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Budidaya tanaman kehutanan Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Budidaya tanaman kehutanan Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Pemungutan hasil hutan</label>
                                <input type="text" class="form-control" placeholder="Kg">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Pemungutan hasil hutan Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Pemungutan hasil hutan Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Penangkapan Satwa Liar (babi/kijang/dll)</label>
                                <input type="text" class="form-control" placeholder="ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Penangkapan Satwa Liar (babi/kijang/dll) Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Penangkapan Satwa Liar (babi/kijang/dll) Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Penangkaran Satwa Liar (babi/kijang/dll)</label>
                                <input type="text" class="form-control" placeholder="ekor">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Penangkaran Satwa Liar (babi/kijang/dll) Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Penangkaran Satwa Liar (babi/kijang/dll) Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Jasa Pertanian</label>
                                <input type="text" class="form-control" placeholder="Hari">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Jasa Pertanian Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Pertambangan <br> dan Penggalian</label>
                                <input type="text" class="form-control" placeholder="Hari">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Pertambangan dan penggalian Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Penangkapan Hasil Pertambangan dan Penggalian Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Industri Kerajinan</label>
                                <input type="text" class="form-control" placeholder="Bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Industri Kerajinan Setahun</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Penangkapan Hasil Industri Kerajinan Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Produksi Industri Pengolahan </label>
                                <br>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Industri Pengolahan <br></label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col">
                                <label for="">Hasil Industri Pengolahan Di Ekspor</label>
                                <input type="text" class="form-control" placeholder="Semua/Sebagian besar">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Warung dan Rumah Makan</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Warung dan Rumah Makan</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Angkutan</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Angkutan</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Pergudangan</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Pergudangan</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Komunikasi</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Komunikasi</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Industri Pengolahan</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Industri Pengolahan</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Perdagangan</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Perdagangan</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Jasa Di Luar Pertanian</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Jasa Di Luar Pertanian</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Lainnya</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Lainnya</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Karyawan Tetap</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Karyawan Tetap</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Karyawan Tidak Tetap</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Karyawan Tidak Tetap</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">TNI</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan TNI</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">PNS</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan PNS</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">TKI Luar Negeri</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan TKI Luar Negeri</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Sumbangan Dari Keluarga</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Sumbangan dari Keluarga</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Lainnya</label>
                                <input type="text" class="form-control" placeholder="bulan">
                            </div>
                            <div class="col">
                                <label for="">Penghasilan Lainnya</label>
                                <input type="text" class="form-control" placeholder="Rp">
                            </div>
                        </div>
                    </div>
                    <!-- /Penghasilan -->

                    <!-- Kesehatan -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Kesehatan</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Muntaber/Diare</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Demam Berdarah</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Campak</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Malaria</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Flu Burung</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Covid-19</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Hepatitis B</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Hepatitis E</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Difteri</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Chikungunya</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Leptopirosis</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Kolera</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Gizi Buruk</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Jantung</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">TBC Paru-Paru</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Diabetes</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Lumpuh</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                            <div class="col">
                                <label for="">Penyakit Lainnya</label>
                                <input type="text" class="form-control" placeholder="Ya/Tidak">
                            </div>
                        </div>
                    </div>
                    <!-- /Kesehatan -->

                    <!-- Penggunaan Fasilitas Kesehatan -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Fasilitas Kesehatan Didatangkan Dalam Setahun Untuk Berobat/Perawatan</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Rumah Sakit</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Rumah Sakit Bersalin</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Puskesmas Dengan Rawat Inap</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Puskesmas Tampa Rawat Inap</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Puskesmas Pembantu</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Poliklinik/ Balai Pengobatan</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Tempat Praktek Dokter</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Rumah Bersalin</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Tempat Peraktik Bidan</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Poskesdas</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Polindes</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Apotik</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Toko Khusus Obat/Jamu</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Posyandu</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Posbindu</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                            <div class="col">
                                <label for="">Tempat Praktik Dukun Bayi</label>
                                <input type="text" class="form-control" placeholder="jumlah">
                            </div>
                        </div>

                    </div>
                    <!-- /Penggunaan Fasilitas Kesehatan -->

                    <!-- Disabilitas -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Disabilitas</h6>
                    </div>
                    <div class="card-body">

                        <form>
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Tunanetra(buta)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                                <div class="col">
                                    <label for="">Tunarungu(tuli)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                            </div>
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Tunawicara(bisu)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                                <div class="col">
                                    <label for="">Tunarungu-Wicara(tuli-bisu)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                            </div>
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Tunawicara(bisu)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                                <div class="col">
                                    <label for="">Tunarungu-Wicara(tuli-bisu)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                            </div>
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Tunadaksa</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                                <div class="col">
                                    <label for="">Tunagrahita (cacat mental)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                            </div>
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Tunalaras(sakit jiwa)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                                <div class="col">
                                    <label for="">Cacat eks-sakit kusta</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                            </div>
                            <div class="form-row mb-3">
                                <div class="col">
                                    <label for="">Cacad Ganda (cacat fisik-mental)</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                                <div class="col">
                                    <label for="">Dipasung</label>
                                    <input type="text" class="form-control" placeholder="Ya/Tidak">
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- /Disabilitas -->

                    <!-- Pendidikan -->
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Pendidikan</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Pendidikan Terting Yang Ditammatkan</label>
                                <input type="text" class="form-control" placeholder="Tidak Sekolah/SD Sederajat/SMP Sederajat/SMA Sederajat/Diploma 1-3/S1/S2/S3/Pesantren">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Bahasa yang digunakan Di Rumah dan Pemukiman</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col">
                                <label for="">Bahasa yang digunakan Di Lembaga Formal</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col">
                                <label for="">Kerja Bakti Setahun Terakhir</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                        </div>
                        <div class="form-row mb-3">
                            <div class="col">
                                <label for="">Siskamling Setahun Terakhir</label> <br><label></label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col">
                                <label for="">Menolong Warga Yang Mengalami Kematian Keluarga Setahun Terakhir</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                            <div class="col">
                                <label for="">Menolong Warga yang Sedang Sakit Setahun Terakhir</label>
                                <input type="text" class="form-control" placeholder="">
                            </div>
                        </div>
                    </div>
                    <!-- /Pendidikan -->

                 
                </form>
            </div>
            <!-- /.Collapse Input-->
            
            {{-- Table Data --}}
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>Jenis Kelamin</th>
                            <th>Pekerjaan</th>
                            <th>Penghasilan</th>
                            <th>Data Kesehatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>Jenis Kelamin</th>
                            <th>Pekerjaan</th>
                            <th>Penghasilan</th>
                            <th>Data Kesehatan</th>
                            <th>Aksi</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach ($individu as $p)
                        <tr>
                            <td>{{$p->nik}}</td>
                            <td>{{$p->nama}}</td>
                            <td>{{$p->jekel}}</td>
                            <td>{{$p->kondisi_pekerjaan}}</td>
                            <td><a href="/idv_detail_{{$p->id}}" class="btn btn-link">Detail Penghasilan</a></td>
                            <td><a href="/idv_detail_{{$p->id}}" class="btn btn-link">Detail Kesehatan</a></td>
                            <td>
                                <a href="/idv_edit_{{$p->id}}" class="btn btn-warning" >Ubah</a>
                                <a href="/idv/hapus/{{$p->id}}" class="btn btn-danger">Hapus</a>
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