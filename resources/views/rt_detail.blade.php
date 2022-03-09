@extends('home')
@section('title','Data Detail Penduduk')
@section('content')
<div class="container-xl mt-4">
    <div class="row">
        <div class="col-sm-6">
            <!-- card tabel keluarga -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    @foreach ($keluarga as $p)
                    <h1 class="h3 ml-2 mb-4 text-gray-800">
                        Data Keluarga
                        <a href="/rt_edit_{{$p->id}}" class="btn btn-warning float-right">Ubah Data</a></h1>
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm text-gray-800">
                            <tr>
                                <td>Nama Kepala Keluarga</td>
                                <td>{{$p->nama_kepala}}</td>
                            </tr>
                            <tr>
                                <td>NIK Kepala Keluarga</td>
                                <td>{{$p->nik_kepala}}</td>
                            </tr>
                            <tr>
                                <td>No KK</td>
                                <td>{{$p->no_kk}}</td>
                            </tr>
                            <tr>
                                <td>Alamat Keluarga</td>
                                <td>{{$p->alamat}}<br>
                                    {{$p->kab}}, {{$p->kec}}, {{$p->prov}}, 
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <!-- pemanfaat progam pemerintah -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-gray-800"> Pemanfaat/Penerima Program Pemerintah</h1>
                    <div class="table-responsive table-sm">
                        <table class="table table-striped text-gray-800">
                            <thead>
                                <tr>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>BLT Dana Desa</td>
                                    <td>{{$p->blt}}</td>
                                </tr>
                                <tr>
                                    <td>Program Keluarga Harapan</td>
                                    <td>{{$p->pkh}}</td>
                                </tr>
                                <tr>
                                    <td>Bansos Tunai</td>
                                    <td>{{$p->bansos_tunai}}</td>
                                </tr>
                                <tr>
                                    <td>Bantuan Presiden</td>
                                    <td>{{$p->banpres}}</td>
                                </tr>
                                <tr>
                                    <td>UMKM</td>
                                    <td>{{$p->umkm}}</td>
                                </tr>
                                <tr>
                                    <td>Bantuan Untuk Pekerja</td>
                                    <td>{{$p->pekerja}}</td>
                                </tr>
                                <tr>
                                    <td>Bantuan Pendidikan Anak</td>
                                    <td>{{$p->pendidikan_anak}}</td>
                                </tr>
                                <tr>
                                    <td>Bantuan Lainnya</td>
                                    <td>{{$p->bantuan_lainnya}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- tabel akses tenkes -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-gray-800"> Akses Tenaga Kesehtatan Terdekat
                        <!-- <a href="/penduduk_edit_{{$p->id}}" class="btn btn-warning float-right">Ubah Data</a> -->
                    </h1>
                    <div class="table-responsive table-sm">
                        <table class="table table-striped text-gray-800">
                            <tr>
                                <td>Fasilitas</td>
                                <td>Jarak</td>
                                <td>Waktu Tempuh</td>
                                <td>Kemudahan AKses</td>
                            </tr>
                            <tr>
                                <td>Dokter Spesialis</td>
                                <td>{{$p->jdokter_spesialis}}</td>
                                <td>{{$p->wdokter_spesialis}}</td>
                                <td>{{$p->adokter_spesialis}}</td>
                            </tr>
                            <tr>
                                <td>Dokter Umum</td>
                                <td>{{$p->jdokter_umum}}</td>
                                <td>{{$p->wdokter_umum}}</td>
                                <td>{{$p->adokter_umum}}</td>
                            </tr>
                            <tr>
                                <td>Bidan</td>
                                <td>{{$p->jbidan}}</td>
                                <td>{{$p->wbidan}}</td>
                                <td>{{$p->abidan}}</td>
                            </tr>
                            <tr>
                                <td>Tenaga Kesehatan</td>
                                <td>{{$p->jtenaga_kesehatan}}</td>
                                <td>{{$p->wtenaga_kesehatan}}</td>
                                <td>{{$p->atenaga_kesehatan}}</td>
                            </tr>
                            <tr>
                                <td>Dukun</td>
                                <td>{{$p->jdukun}}</td>
                                <td>{{$p->wdukun}}</td>
                                <td>{{$p->adukun}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <!-- tabel akses kesehatah -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-gray-800"> Akses Fasilitas Kesehatan Terdekat
                        <!-- <a href="/penduduk_edit_{{$p->id}}" class="btn btn-warning float-right">Ubah Data</a> -->
                    </h1>
                    <div class="table-responsive table-sm">
                        <table class="table table-striped text-gray-800">
                            <tr>
                                <td>Fasilitas</td>
                                <td>Jarak</td>
                                <td>Waktu Tempuh</td>
                                <td>Kemudahan AKses</td>
                            </tr>
                            <tr>
                                <td>Rumah Sakit</td>
                                <td>{{$p->jrs}}</td>
                                <td>{{$p->wrs}}</td>
                                <td>{{$p->ars}}</td>
                            </tr>
                            <tr>
                                <td>Rumah Sakit Bersalin</td>
                                <td>{{$p->jrs_bersalin}}</td>
                                <td>{{$p->wrs_bersalin}}</td>
                                <td>{{$p->ars_bersalin}}</td>
                            </tr>
                            <tr>
                                <td>Poliklinik</td>
                                <td>{{$p->jpoliklinik}}</td>
                                <td>{{$p->wpoliklinik}}</td>
                                <td>{{$p->apoliklinik}}</td>
                            </tr>
                            <tr>
                                <td>Puskesmas</td>
                                <td>{{$p->jpuskesmas}}</td>
                                <td>{{$p->wpuskesmas}}</td>
                                <td>{{$p->apuskesmas}}</td>
                            </tr>
                            <tr>
                                <td>Puskesmas Pembantu</td>
                                <td>{{$p->jpustu}}</td>
                                <td>{{$p->wpustu}}</td>
                                <td>{{$p->apustu}}</td>
                            </tr>
                            <tr>
                                <td>Polindes</td>
                                <td>{{$p->jpolindes}}</td>
                                <td>{{$p->wpolindes}}</td>
                                <td>{{$p->apolindes}}</td>
                            </tr>
                            <tr>
                                <td>Poskesdes</td>
                                <td>{{$p->jposkesdes}}</td>
                                <td>{{$p->wposkesdes}}</td>
                                <td>{{$p->aposkesdes}}</td>
                            </tr>
                            <tr>
                                <td>Posyandu</td>
                                <td>{{$p->jposyandu}}</td>
                                <td>{{$p->wposyandu}}</td>
                                <td>{{$p->aposyandu}}</td>
                            </tr>
                            <tr>
                                <td>Apotik</td>
                                <td>{{$p->japotik}}</td>
                                <td>{{$p->wapotik}}</td>
                                <td>{{$p->aapotik}}</td>
                            </tr>
                            <tr>
                                <td>Toko Obat</td>
                                <td>{{$p->jtoko_obat}}</td>
                                <td>{{$p->wtoko_obat}}</td>
                                <td>{{$p->atoko_obat}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <!-- enumerator -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 ml-2 mb-4 text-gray-800">
                        Enumerator</h1>
                    <div class="table-responsive">
                        <table class="table table-borderless table-sm text-gray-800">
                            <tr>
                                <td>Nama</td>
                                <td>{{$p->enum_nama}}</td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td>{{$p->enum_nama}}</td>
                            </tr>
                            <tr>
                                <td>No Telp</td>
                                <td>{{$p->enum_no_hp}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6">
            <!-- card tabel pemukiman -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-gray-800"> Data Permukiman<!-- <a href="/penduduk_edit_{{$p->id}}" class="btn btn-warning float-right">Ubah Data</a> --></h1>
                    <div class="table-responsive">
                        <table class="table table-borderless table-striped table-hover table-sm text-gray-800">
                            <tr>
                                <td>Tempat tinggal yang ditempati</td>
                                <td>{{$p->status_tempat_tinggal}}</td>
                            </tr>
                            <tr>
                                <td>Status Lahan tempat tinggal yang ditempati</td>
                                <td>{{$p->status_lahan}}</td>
                            </tr>
                            <tr>
                                <td>Luas lantai terluas tempat tinggal </td>
                                <td>{{$p->luas_lantai}} m2</td>
                            </tr>
                            <tr>
                                <td>Luas lahan yang ditempati</td>
                                <td>{{$p->luas_lahan}} m2</td>
                            </tr>
                            <tr>
                                <td>Jenis Lantai terluas di tempat tinggal</td>
                                <td>{{$p->jenis_lantai}}</td>
                            </tr>
                            <tr>
                                <td>Dinding sebagian besar rumah</td>
                                <td>{{$p->dinding}}</td>
                            </tr>
                            <tr>
                                <td>Jendela</td>
                                <td>{{$p->jendela}}</td>
                            </tr>
                            <tr>
                                <td>Atap</td>
                                <td>{{$p->atap}}</td>
                            </tr>
                            <tr>
                                <td>Penerangan Rumah</td>
                                <td>{{$p->penerangan}}</td>
                            </tr>
                            <tr>
                                <td>Energi untuk memasak</td>
                                <td>{{$p->energi_masak}}</td>
                            </tr>
                            <tr>
                                <td>Sumber penggunaan kayu bakar
                                    <br>(Jika menggunakan kayu bakar))
                                </td>
                                <td>{{$p->sumber_kayu}}</td>
                            </tr>
                            <tr>
                                <td>Tempat pembuangan sampah akhir</td>
                                <td>{{$p->buang_sampah}}</td>
                            </tr>
                            <tr>
                                <td>Fasilitas MCK</td>
                                <td>{{$p->mck}}</td>
                            </tr>
                            <tr>
                                <td>Sumber air mandi terbanyak dari</td>
                                <td>{{$p->sumber_airmandi}}</td>
                            </tr>
                            <tr>
                                <td>Fasilitas BAB</td>
                                <td>{{$p->fasilitas_bab}}</td>
                            </tr>
                            <tr>
                                <td>Sumber air minum
                                    <br>terbanyak dari
                                </td>
                                <td>{{$p->sumber_minum}}</td>
                            </tr>
                            <tr>
                                <td>Tempat pembuangan limbah cair</td>
                                <td>{{$p->tempatbuang_limbah_cair}}</td>
                            </tr>
                            <tr>
                                <td>Rumah berada dibawah SUTET/SUTT/SUTTAS</td>
                                <td>{{$p->rumah_sutet}}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <!-- tabel akses pendidikan -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-gray-800"> Akses Fasilitas Pendidikan Terdekat
                        <!-- <a href="/penduduk_edit_{{$p->id}}" class="btn btn-warning float-right">Ubah Data</a> -->
                    </h1>
                    <div class="table-responsive table">
                        <table class="table table-sm table-striped text-gray-800">
                            <thead>
                                <tr>
                                    <td scope="col">Fasilitas</td>
                                    <td scope="col">Jarak(KM)</td>
                                    <td scope="col">Waktu Tempuh(Jam)</td>
                                    <td scope="col">Kemudahan Akses</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Paud</td>
                                    <td>{{$p->paud}}</td>
                                    <td>{{$p->wpaud}}</td>
                                    <td>{{$p->apaud}}</td>
                                </tr>
                                <tr>
                                    <td>TK/RA</td>
                                    <td>{{$p->tk}}</td>
                                    <td>{{$p->wtk}}</td>
                                    <td>{{$p->atk}}</td>
                                </tr>
                                <tr>
                                    <td>SD/MI</td>
                                    <td>{{$p->sd}}</td>
                                    <td>{{$p->wsd}}</td>
                                    <td>{{$p->asd}}</td>
                                </tr>
                                <tr>
                                    <td>SMP/Mts atau sederajat</td>
                                    <td>{{$p->smp}}</td>
                                    <td>{{$p->wsmp}}</td>
                                    <td>{{$p->asmp}}</td>
                                </tr>
                                <tr>
                                    <td>SMA/MA atau sederajat</td>
                                    <td>{{$p->sma}}</td>
                                    <td>{{$p->wsma}}</td>
                                    <td>{{$p->asma}}</td>
                                </tr>
                                <tr>
                                    <td>Perguruan Tinggi</td>
                                    <td>{{$p->perguruan_tinggi}}</td>
                                    <td>{{$p->wperguruan_tinggi}}</td>
                                    <td>{{$p->aperguruan_tinggi}}</td>
                                </tr>
                                <tr>
                                    <td>Pesantren</td>
                                    <td>{{$p->pesantren}}</td>
                                    <td>{{$p->wpesantren}}</td>
                                    <td>{{$p->apesantren}}</td>
                                </tr>
                                <tr>
                                    <td>Seminari</td>
                                    <td>{{$p->seminari}}</td>
                                    <td>{{$p->wseminari}}</td>
                                    <td>{{$p->aseminari}}</td>
                                </tr>
                                <tr>
                                    <td>Pendidikan Keagamaan Lain</td>
                                    <td>{{$p->pendidikan_keagamaan}}</td>
                                    <td>{{$p->wpendidikan_keagamaan}}</td>
                                    <td>{{$p->apendidikan_keagamaan}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <!-- sarana transportasi -->
            <div class="card shadow m-4">
                <div class="card-body p-4">
                    <h1 class="h3 mb-4 text-gray-800"> Akses Sarana Dan Prasarana Transportasi</h1>
                    <div class="table-responsive table-sm">
                        <table class="table table-striped table-hovered table-sm text-gray-800">
                            <thead>
                                <tr>
                                    <td scope="col">Tujuan</td>
                                    <td scope="col">Jenis Transportasi<br>
                                        terlama
                                    </td>
                                    <td scope="col">Penggunaan <br>
                                    tansportasi umum</td>
                                    <td scope="col">Waktu <br> brtempuh(jam)</td>
                                    <td scope="col">Biaya Sekali <br>Jalan</td>
                                    <td scope="col">Kemudahan<br>akses</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Lokasi Pekerjaan Utama</td>
                                    <td>{{$p->transport_terlama_lokkerja}}</td>
                                    <td>{{$p->transport_umum_lokerja}}</td>
                                    <td>{{$p->waktu_menuju_lokerja}}</td>
                                    <td>{{$p->biaya1x_menuju_lokerja}}</td>
                                    <td>{{$p->kemudahan_menuju_lokerja}}</td>
                                </tr>
                                <tr>
                                    <td>Lahan Pertanian 
                                        <br>yang diusahakan</td>
                                    <td>{{$p->transport_terlama_usahatani}}</td>
                                    <td>{{$p->transport_umum_usahatani}}</td>
                                    <td>{{$p->waktu_menuju_usahatani}}</td>
                                    <td>{{$p->biaya1x_menuju_usahatani}}</td>
                                    <td>{{$p->kemudahan_menuju_usahatani}}</td>
                                    </tr>
                                <tr>
                                    <td>Sekolah</td>
                                    <td>{{$p->transport_terlama_sekolah}}</td>
                                    <td>{{$p->transport_umum_sekolah}}</td>
                                    <td>{{$p->waktu_menuju_sekolah}}</td>
                                    <td>{{$p->biaya1x_menuju_sekolah}}</td>
                                    <td>{{$p->kemudahan_menuju_sekolah}}</td>
                                </tr>
                                <tr>
                                    <td>Tempat Berobat</td>
                                    <td>{{$p->transport_terlama_berobat}}</td>
                                    <td>{{$p->transport_umum_berobat}}</td>
                                    <td>{{$p->waktu_menuju_berobat}}</td>
                                    <td>{{$p->biaya1x_menuju_berobat}}</td>
                                    <td>{{$p->kemudahan_menuju_berobat}}</td>
                                </tr>
                                <tr>
                                    <td>Tempat Beribadah
                                        <br>mingguan/bulanan
                                        <br>tahunan
                                    </td>
                                    <td>{{$p->transport_terlama_tibadah}}</td>
                                    <td>{{$p->transport_umum_tibadah}}</td>
                                    <td>{{$p->waktu_menuju_tibadah}}</td>
                                    <td>{{$p->biaya1x_menuju_tibadah}}</td>
                                    <td>{{$p->kemudahan_menuju_tibadah}}</td>
                                </tr>
                                <tr>
                                    <td>Rekreasi Terdekat</td>
                                    <td>{{$p->transport_terlama_rekreasi}}</td>
                                    <td>{{$p->transport_umum_rekreasi}}</td>
                                    <td>{{$p->waktu_menuju_rekreasi}}</td>
                                    <td>{{$p->biaya1x_menuju_rekreasi}}</td>
                                    <td>{{$p->kemudahan_menuju_rekreasi}}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection

