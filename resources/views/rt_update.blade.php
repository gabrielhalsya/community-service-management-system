@extends('home')
@section('title','Edit Data Rumah Tangga')
@section('content')
<div class="container-fluid mt-4">
    <div class="card border-left-primary shadow mb-4 container">
        <div class="card-body p-4">
            <h1 class="h3 mb-2 text-gray-800">Edit Data</h1>
            @foreach($rt as $p)
            <form action="/rt/update/{{ $p->id }}" method="POST" enctype="multipart/form-data" >
                {{ csrf_field() }}
                <h1 class="h3 mb-4 text-gray-900 align-text-center">Data Enumerator</h1>
                <div class="form-row mb-4">
                    <div class="col-sm-4"><label for="">Nama</label>
                        <input type="text" class="form-control" value="{{$p->enum_nama}}" name="enum_nama" required>
                    </div>
                    <div class="col-sm-4"><label for="alamatenum">Alamat</label>
                        <input type="text" class="form-control" value="{{$p->enum_alamat}}" name="enum_alamat" id="alamatenum">
                    </div>
                    <div class="col-sm-4"><label for="">Nomer HP</label>
                        <input type="text" class="form-control" value="{{$p->enum_no_hp}}"name="enum_no_hp" >
                    </div>
                </div><hr>
                <h1 class="h3 mb-4 text-gray-900 align-text-center">Data Keluarga</h1><br>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Nama Kepala Keluarga</label><input type="text" class="form-control" name="nama_kepala"  value="{{$p->nama_kepala}}"></div>
                    <div class="col-sm mb-3"><label for="">NIK Kepala Keluarga</label><input type="text" class="form-control" name="nik_kepala" value="{{$p->nik_kepala}}"></div>
                    <div class="col-sm mb-3"><label for="">No KK Keluarga</label><input type="text" class="form-control" name="no_kk" value="{{$p->no_kk}}"></div>
                    <div class="col-sm-2 mb-3"><label for="">Alamat</label><input type="text" class="form-control" name="alamat" value="{{$p->alamat}}"></div>
                    <div class="col-sm-2 mb-3"><label for="">Nomor HP</label><input type="text" class="form-control" name="no_hp" value="{{$p->no_hp}}" ></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col mb-3"><label for="">Provinsi</label><input type="text" class="form-control" name="prov" value="{{$p->prov}}"></div>
                    <div class="col mb-3"><label for="">Kabupaten/Kota</label><input type="text" class="form-control" name="kab" value="{{$p->kab}}"></div>
                    <div class="col mb-3"><label for="">Kecamatan</label><input type="text" class="form-control" name="kec" value="{{$p->kec}}"></div>
                    <div class="col mb-3"><label for="">Kelurahan/Desa</label><input type="text" class="form-control" name="desa" value="{{$p->desa}}"></div>
                    <div class="col mb-3"><label for="">RT/RW</label><input type="text" class="form-control" name="rtrw" value="{{$p->rtrw}}" ></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm-3 mb-3"><label for="">Status Tempat Tinggal</label><input type="text" class="form-control" name="status_tempat_tinggal" value="{{$p->status_tempat_tinggal}}"></div>
                    <div class="col-sm-3 mb-3"><label for="">Status Lahan Tempat Tinggal</label><input type="text" class="form-control" name="status_lahan" value="{{$p->status_lahan}}"></div>
                    <div class="col-sm mb-3"><label for="">Luas Lantai(m2)</label><input type="text" class="form-control" name="luas_lantai" value="{{$p->luas_lantai}}"></div>
                    <div class="col-sm mb-3"><label for="">Luas Lahan(m2)</label><input type="text" class="form-control" name="luas_lahan" value="{{$p->luas_lahan}}"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm-3 mb-3"><label for="">Jenis Lantai</label><input type="text" class="form-control" name="jenis_lantai" value="{{$p->jenis_lantai}}"></div>
                    <div class="col-sm-3 mb-3"><label for="">Bahan Dinding</label><input type="text" class="form-control" name="dinding" value="{{$p->dinding}}"></div>
                    <div class="col-sm mb-3"><label for="">Jendela</label><input type="text" class="form-control" name="jendela" value="{{$p->jendela}}"></div>
                    <div class="col-sm mb-3"><label for="">Bahan Atap</label><input type="text" class="form-control" name="atap" value="{{$p->atap}}"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Penerangan Rumah</label><input type="text" class="form-control" name="penerangan" value="{{$p->penerangan}}"></div>
                    <div class="col-sm mb-3"><label for="">Energi Untuk Memasak</label><input type="text" class="form-control" name="energi_masak" value="{{$p->energi_masak}}"></div>
                    <div class="col-sm mb-3"><label for="">Sumber Kayu(kalau pakai)</label><input type="text" class="form-control" name="sumber_kayu" value="{{$p->sumber_kayu}}" ></div>
                    <div class="col-sm mb-3"><label for="">Tempat Pembuangan Sampah</label><input type="text" class="form-control" name="buang_sampah" value="{{$p->buang_sampah}}" ></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Fasilitas MKCK</label><input type="text" class="form-control" name="mck" value="{{$p->mck}}"></div>
                    <div class="col-sm mb-3"><label for="">Sumber Air Mandi</label><input type="text" class="form-control" name="sumber_airmandi" value="{{$p->sumber_airmandi}}"></div>
                    <div class="col-sm mb-3"><label for="">Fasilitas BAB</label><input type="text" class="form-control" name="fasilitas_bab" value="{{$p->fasilitas_bab}}"></div>
                    <div class="col-sm mb-3"><label for="">Sumber Air Minum</label><input type="text" class="form-control" name="sumber_minum" value="{{$p->sumber_minum}}"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm-3 mb-3"><label for="">Tempat Pembuangan Limbah Cair</label>
                        <input type="text" class="form-control" value="{{$p->tempatbuang_limbah_cair}}" name="tempatbuang_limbah_cair" placeholder="Tangki/Pengelolaan Limbah/Sawah/Lubang">
                    </div>
                    <div class="col-sm-3 mb-3"><label for="">Rumah Berada di bawah SUTET/SUTT/STTAS</label>
                        <input type="text" class="form-control" value="{{$p->rumah_sutet}}" name="rumah_sutet" placeholder="Ya/Tidak"></div>
                </div><hr>
                <h1 class="h3 mb-4 text-gray-700 align-text-center">Data Jarak Lokasi Pendidikan</h1><br>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi PAUD Terdekat</label><input type="text" class="form-control" name="paud" value="{{$p->paud}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh PAUD Terdekat</label><input type="text" class="form-control" name="wpaud" value="{{$p->wpaud}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses PAUD Terdekat</label><input type="text" class="form-control" name="apaud" value="{{$p->apaud}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi TK/RA Terdekat</label><input type="text" class="form-control" name="tk" value="{{$p->tk}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh TK/RA Terdekat</label><input type="text" class="form-control" name="wtk" value="{{$p->wtk}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses TK/RA Terdekat</label><input type="text" class="form-control" name="atk" value="{{$p->atk}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi SD/MI Terdekat</label><input type="text" class="form-control" name="sd" value="{{$p->sd}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh SD/MI Terdekat</label><input type="text" class="form-control" name="wsd" value="{{$p->wsd}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses SD/MI Terdekat</label><input type="text" class="form-control" name="asd" value="{{$p->asd}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi SMP/MTs Terdekat</label><input type="text" class="form-control" name="smp" value="{{$p->smp}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh SMP/MTs Terdekat</label><input type="text" class="form-control" name="wsmp" value="{{$p->wsmp}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses SMP/MTs Terdekat</label><input type="text" class="form-control" name="asmp" value="{{$p->asmp}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi SMA/MA Terdekat</label><input type="text" class="form-control" name="sma" value="{{$p->sma}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh SMA/MA Terdekat</label><input type="text" class="form-control" name="wsma" value="{{$p->wsma}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses SMA/MA Terdekat</label><input type="text" class="form-control" name="asma" value="{{$p->asma}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Perguruan Tinggi Terdekat</label><input type="text" class="form-control" name="perguruan_tinggi" value="{{$p->perguruan_tinggi}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Perguruan Tinggi Terdekat</label><input type="text" class="form-control" name="wperguruan_tinggi" value="{{$p->wperguruan_tinggi}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Perguruang TInggi Terdekat</label><input type="text" class="form-control" name="aperguruan_tinggi" value="{{$p->aperguruan_tinggi}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Pesantren Terdekat</label><input type="text" class="form-control" name="pesantren" value="{{$p->pesantren}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Pesantren Terdekat</label><input type="text" class="form-control" name="wpesantren" value="{{$p->wpesantren}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Pesantren Terdekat</label><input type="text" class="form-control" name="apesantren" value="{{$p->apesantren}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Seminari Terdekat</label><input type="text" class="form-control" name="seminari" value="{{$p->seminari}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Seminari Terdekat</label><input type="text" class="form-control" name="wseminari" value="{{$p->wseminari}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Semoinari Terdekat</label><input type="text" class="form-control" name="aseminari" value="{{$p->aseminari}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Pendidikan keagamaan Terdekat</label><input type="text" class="form-control" name="pendidikan_keagamaan" value="{{$p->pendidikan_keagamaan}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Pendidikan keagamaan Terdekat</label><input type="text" class="form-control" name="wpendidikan_keagamaan" value="{{$p->wpendidikan_keagamaan}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Pendidikan keagamaan Terdekat</label><input type="text" class="form-control" name="apendidikan_keagamaan" value="{{$p->apendidikan_keagamaan}}" placeholder="mudah/sulit"></div>
                </div><hr>
                <h1 class="h3 mb-4 text-gray-700 align-text-center">Data Jarak Lokasi Pelayanan Kesehatan</h1><br>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Rumah Sakit Terdekat</label><input type="text" class="form-control" name="jrs" value="{{$p->jrs}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Rumah Sakit Terdekat</label><input type="text" class="form-control" name="wrs" value="{{$p->wrs}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Rumah Sakit Terdekat</label><input type="text" class="form-control" name="ars" value="{{$p->ars}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Rumah Sakit Bersalin Terdekat</label><input type="text" class="form-control" name="jrs_bersalin" value="{{$p->jrs_bersalin}}" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Rumah Sakit BersalinTerdekat</label><input type="text" class="form-control" name="wrs_bersalin" value="{{$p->wrs_bersalin}}" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Rumah Sakit Bersalin Terdekat</label><input type="text" class="form-control" name="ars_bersalin" value="{{$p->ars_bersalin}}" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Poliklinik Terdekat</label>
                        <input type="text" class="form-control" name="jpoliklinik" value="{{$p->jpoliklinik}}"  name="jpoliklinik" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Poliklinik Terdekat</label>
                        <input type="text" class="form-control" name="wpoliklinik" value="{{$p->wpoliklinik}}" name="wpoliklinik" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Poliklinik Terdekat</label>
                        <input type="text" class="form-control" name="apoliklinik" value="{{$p->apoliklinik}}" name="apoliklinik" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Puskesmas Terdekat</label>
                        <input type="text" class="form-control" name="jpuskesmas" value="{{$p->jpuskesmas}}" name="puskesmass" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Puskesmas Terdekat</label>
                        <input type="text" class="form-control" name="wpuskesmas" value="{{$p->wpuskesmas}}" name="wpuskesmas" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Puskesmas Terdekat</label>
                        <input type="text" class="form-control" name="apuskesmas" value="{{$p->apuskesmas}}" name="apuskesmas" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Puskesmas Pembantu Terdekat</label><input type="text" class="form-control" value="{{$p->jpustu}}" name="jpustu" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Puskesmas Pembantu Terdekat</label><input type="text" class="form-control" value="{{$p->wpustu}}" name="wpustu" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Puskesmas Pembantu Terdekat</label><input type="text" class="form-control" value="{{$p->apustu}}" name="apustu" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Polindes Terdekat</label><input type="text" class="form-control" value="{{$p->jpolindes}}" name="jpolindes" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Polindes Terdekat</label><input type="text" class="form-control" value="{{$p->wpolindes}}" name="wpolindes" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Polindes Terdekat</label><input type="text" class="form-control" value="{{$p->apolindes}}" name="apolindes" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Poskesdes Terdekat</label><input type="text" class="form-control" value="{{$p->jposkesdes}}" name="jposkesdes" placeholder="(km)"></div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Poskesdes Terdekat</label><input type="text" class="form-control" value="{{$p->wposkesdes}}" name="wposkesdes" placeholder="(jam)"></div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Poskesdes Terdekat</label><input type="text" class="form-control" value="{{$p->aposkesdes}}" name="aposkesdes" placeholder="mudah/sulit"></div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Posyandu Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jposyandu}}" name="jposyandu" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Posyandu Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wposyandu}}" name="wposyandu" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Posyandu Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->aposyandu}}" name="aposyandu" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Apotik Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->japotik}}" name="japotik" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Apotik Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wapotik}}" name="wapotik" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Apotik Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->aapotik}}" name="aapotik" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Toko Obat Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jtoko_obat}}" name="jtoko_obat" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Toko Obat Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wtoko_obat}}" name="wtoko_obat" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Toko Obat Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->atoko_obat}}" name="atoko_obat" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Dokter Spesialis Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jdokter_spesialis}}" name="jdokter_spesialis" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Dokter Spesialis Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wdokter_spesialis}}" name="wdokter_spesialis" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Dokter Spesialis Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->adokter_spesialis}}" name="adokter_spesialis" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Dokter Umum Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jdokter_umum}}" name="jdokter_umum" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Dokter Umum Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wdokter_umum}}" name="wdokter_umum" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Dokter Umum Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->adokter_umum}}" name="adokter_umum" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Bidan Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jbidan}}" name="jbidan" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Bidan Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wbidan}}" name="wbidan" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Bidan Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->abidan}}" name="abidan" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Tenaga Kesehatan Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jtenaga_kesehatan}}" name="jtenaga_kesehatan" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Tenaga Kesehatan Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wtenaga_kesehatan}}" name="wtenaga_kesehatan" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Tenaga Kesehatan Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->atenaga_kesehatan}}" name="atenaga_kesehatan" placeholder="mudah/sulit">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jarak lokasi Dukun Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->jdukun}}" name="jdukun" placeholder="(km)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Dukun Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->wdukun}}" name="wdukun" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Dukun Terdekat</label>
                        <input type="text" class="form-control" value="{{$p->adukun}}" name="adukun" placeholder="mudah/sulit">
                    </div>
                </div><hr>
                <h1 class="h3 mb-4 text-gray-700 align-text-center">Data Prasarana dan Sarana Transportasi</h1><br>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Lokasi Pekerjaan Utama</label>
                        <input type="text" class="form-control" value="{{$p->transport_terlama_lokkerja}}" name="transport_terlama_lokkerja" placeholder="Darat/Air/Udara">
                    </div>
                    <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju Lokasi Pekerjaan Utama</label>
                        <input type="text" class="form-control" value="{{$p->transport_umum_lokerja}}" name="transport_umum_lokerja" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi Pekerjaan Utama</label>
                        <input type="text" class="form-control" value="{{$p->waktu_menuju_lokerja}}" name="waktu_menuju_lokerja" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju Lokasi Pekerjaan Utama</label>
                        <input type="text" class="form-control" value="{{$p->biaya1x_menuju_lokerja}}" name="biaya1x_menuju_lokerja" placeholder="(Rp)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju Lokasi Pekerjaan Utama</label>
                        <input type="text" class="form-control" value="{{$p->kemudahan_menuju_lokerja}}" name="kemudahan_menuju_lokerja" placeholder="(mudah/sulit)">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Lokasi Pertanian yang sedang diusahakan</label>
                        <input type="text" class="form-control" value="{{$p->transport_terlama_usahatani}}" name="transport_terlama_usahatani" placeholder="Darat/Air/Udara">
                    </div>
                    <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju Lokasi Pertanian yang sedang diusahakan</label>
                        <input type="text" class="form-control" value="{{$p->transport_umum_usahatani}}" name="transport_umum_usahatani" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi Pertanian yang sedang diusahakan</label>
                        <input type="text" class="form-control" value="{{$p->waktu_menuju_usahatani}}" name="waktu_menuju_usahatani" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju Lokasi Pertanian yang sedang diusahakan</label>
                        <input type="text" class="form-control" value="{{$p->biaya1x_menuju_usahatani}}" name="biaya1x_menuju_usahatani" placeholder="(Rp)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju Lokasi Pertanian yang sedang diusahakan</label>
                        <input type="text" class="form-control" value="{{$p->kemudahan_menuju_usahatani}}" name="kemudahan_menuju_usahatani" placeholder="(mudah/sulit)">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Sekolah</label>
                        <input type="text" class="form-control" value="{{$p->transport_terlama_sekolah}}" name="transport_terlama_sekolah" placeholder="Darat/Air/Udara">
                    </div>
                    <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju Sekolah</label>
                        <input type="text" class="form-control" value="{{$p->transport_umum_sekolah}}" name="transport_umum_sekolah" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi Sekolah</label>
                        <input type="text" class="form-control" value="{{$p->waktu_menuju_sekolah}}" name="waktu_menuju_sekolah" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju Sekolah</label>
                        <input type="text" class="form-control" value="{{$p->biaya1x_menuju_sekolah}}" name="biaya1x_menuju_sekolah" placeholder="(Rp)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju Sekolah</label>
                        <input type="text" class="form-control" value="{{$p->kemudahan_menuju_sekolah}}" name="kemudahan_menuju_sekolah" placeholder="(mudah/sulit)">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju tempat Berobat</label>
                        <input type="text" class="form-control" value="{{$p->transport_terlama_berobat}}" name="transport_terlama_berobat" placeholder="Darat/Air/Udara">
                    </div>
                    <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju tempat berobat</label>
                        <input type="text" class="form-control" value="{{$p->transport_umum_berobat}}" name="transport_umum_berobat" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi tempat berobat</label>
                        <input type="text" class="form-control" value="{{$p->waktu_menuju_berobat}}" name="waktu_menuju_berobat" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju tempat beobat</label>
                        <input type="text" class="form-control" value="{{$p->biaya1x_menuju_berobat}}" name="biaya1x_menuju_berobat" placeholder="(Rp)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju tempat berobat</label>
                        <input type="text" class="form-control" value="{{$p->kemudahan_menuju_berobat}}" name="kemudahan_menuju_berobat" placeholder="(mudah/sulit)">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Tempat ibadah</label>
                        <input type="text" class="form-control" value="{{$p->transport_terlama_tibadah}}" name="transport_terlama_tibadah" placeholder="Darat/Air/Udara">
                    </div>
                    <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju tempat ibadah</label>
                        <input type="text" class="form-control" value="{{$p->transport_umum_tibadah}}" name="transport_umum_tibadah" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi tmpat ibadah</label>
                        <input type="text" class="form-control" value="{{$p->waktu_menuju_tibadah}}"name="waktu_menuju_tibadah"  placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju tempat ibadah</label>
                        <input type="text" class="form-control" value="{{$p->biaya1x_menuju_tibadah}}" name="biaya1x_menuju_tibadah" placeholder="(Rp)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju tempat ibadah</label>
                        <input type="text" class="form-control" value="{{$p->kemudahan_menuju_tibadah}}" name="kemudahan_menuju_tibadah" placeholder="(mudah/sulit)">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Jenis Transportasi Terlama Menuju Tempat rekreasi</label>
                        <input type="text" class="form-control" value="{{$p->transport_terlama_rekreasi}}" name="transport_terlama_rekreasi" placeholder="Darat/Air/Udara">
                    </div>
                    <div class="col-sm mb-3"><label for="">Penggunaan Transportasi Umum Menuju tempat rekreasi</label>
                        <input type="text" class="form-control" value="{{$p->transport_umum_rekreasi}}" name= "transport_umum_rekreasi" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Waktu Tempuh Menuju Lokasi tmpat rekreasi</label>
                        <input type="text" class="form-control" value="{{$p->waktu_menuju_rekreasi}}" name="waktu_menuju_rekreasi" placeholder="(jam)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Biaya Sekali Jalan Menuju tempat rekreasi</label>
                        <input type="text" class="form-control" value="{{$p->biaya1x_menuju_rekreasi}}" name="biaya1x_menuju_rekreasi" placeholder="(Rp)">
                    </div>
                    <div class="col-sm mb-3"><label for="">Kemudahan Akses Menuju tempat rekreasi</label>
                        <input type="text" class="form-control" value="{{$p->kemudahan_menuju_rekreasi}}" name="kemudahan_menuju_rekreasi" placeholder="(mudah/sulit)">
                    </div>
                </div><hr>
                <h1 class="h3 mb-4 text-gray-900 align-text-center">Pemanfaatan/Penerima Program Pemerintah</h1><br>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">BLT Dana Desa</label>
                        <input type="text" class="form-control" value="{{$p->blt}}" name="blt" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Program Keluarga Harapan</label>
                        <input type="text" class="form-control" value="{{$p->pkh}}" name="pkh" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Bantuan Sosial Tunai</label>
                        <input type="text" class="form-control" value="{{$p->bansos_tunai}}" name="bansos_tunai" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Banpres</label>
                        <input type="text" class="form-control" value="{{$p->banpres}}" name="banpres" placeholder="Ya/Tidak">
                    </div>
                </div>
                <div class="form-row mb-3">
                    <div class="col-sm mb-3"><label for="">Bantuan UMKM</label>
                        <input type="text" class="form-control" value="{{$p->umkm}}" name="umkm" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Bantuan Untuk Pekerja</label>
                        <input type="text" class="form-control" value="{{$p->pekerja}}" name="pekerja" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Bantuan Pendidikan Anak</label>
                        <input type="text" class="form-control" value="{{$p->pendidikan_anak}}" name="pendidikan_anak" placeholder="Ya/Tidak">
                    </div>
                    <div class="col-sm mb-3"><label for="">Bantuan Lainnya</label>
                        <input type="text" class="form-control" value="{{$p->bantuan_lainnya}}" name="bantuan_lainnya" placeholder="sebutkan bentuan pemerintah lainnya">
                    </div>
                </div>
                <input type="submit" value="Simpan Data" class="btn btn-primary btn-block mt-4">
            </form>
            @endforeach
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection