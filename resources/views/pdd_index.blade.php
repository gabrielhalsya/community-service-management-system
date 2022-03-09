@extends('home')

@section('title','Penduduk')

@section('content')

    <div class="container-fluid mt-4">
        <!-- Data Penduduk-->
        <div class="card border-left-primary shadow mb-4 container">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="h3 mb-2 text-gray-800">Data Penduduk</h1>
                        <p class="mb-4">Lakukan pembaruan dan lihat data penduduk Nagari Pakandangan disini</p>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn btn-primary btn mb-3 float-right" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                            <i class="fas fa-plus fa-sm text-white-50"></i>
                            Tambah Penduduk Baru
                        </a>
                        {{-- <a href="/penduduk_tambah" class="btn btn-primary btn-lg mb-3">Tambah penduduk Baru</a> --}}
                    </div>
                </div>
                
                <!-- Collapse Input-->
                <div class="collapse card p-4 mb-4" id="collapseExample">
                    <form action="/penduduk/store" method="POST">
                        {{ csrf_field() }}
                        <div class="mb-3 row">
                            <label  class="col-sm-3 col-form-label">Nama</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="nama" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">NIK</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="nik" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nomor KK</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="no_kk" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Jenis Kelamin</label>
                            <div class="col-sm-9">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="jekkel" id="laki-laki" value="Laki-laki" required>
                                <label class="form-check-label" for="laki-laki" >
                                Laki-Laki
                            </label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jekkel" id="perempuan" value="Perempuan" required>
                            <label class="form-check-label" for="perempuan">Perempuan</label>
                        </div>
                            </div>
                        </div>
                
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Tempat Lahir</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="tempat_lahir" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Tanggal Lahir</label>
                            <div class="col-sm-9">
                            <input type="date" class="form-control" name="tanggal_lahir" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Agama</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="agama" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Pendidikan</label>
                            <div class="col-sm-9">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pendidikan" id="belum" value="TIDAK/BELUM BERSEKOLAH" required>
                                <label class="form-check-label" for="belum">TIDAK/BELUM BERSEKOLAH</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="pendidikan" id="sd" value="TAMAT SD/SEDERAJAT" required>
                                <label class="form-check-label" for="sd">TAMAT SD/Sederajat</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="smp" value="SLTP/SEDERAJAT" required>
                                <label class="form-check-label" for="smp">SLTP/Sederajat</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="sma" value="SLTA/SEDERAJAT" required>
                                <label class="form-check-label" for="sma">SLTA/Sederajat</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="D1" value="DIPLOMA I/II" required>
                                <label class="form-check-label" for="D1">DIPLOMA I/II</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="d3" value="AKADEMI/DIPLOMA III/S.MUDA" required>
                                <label class="form-check-label" for="D3">AKADEMI/DIPLOMA III/S.MUDA</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="S1" value="DIPLOMA IV/ STRATA I" required>
                                <label class="form-check-label" for="S1">DIPLOMA IV/ STRATA I</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="S2" value="STRATA II" required>
                                <label class="form-check-label" for="S2">STRATA II</label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="pendidikan" id="S3" value="STRATA IIi" required>
                                <label class="form-check-label" for="S3">STRATA III</label>
                            </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Pekerjaan</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="jenis_pekerjaan" required> 
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Golongan Darah</label>
                            <div class="col-sm-9">
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="golongan_darah" id="A" value="A" required>
                            <label class="form-check-label" for="A">
                                A
                            </label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="golongan_darah" id="B" value="B" required>
                                <label class="form-check-label" for="B">
                                B
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="golongan_darah" id="AB" value="ab" required>
                                <label class="form-check-label" for="AB">
                                AB
                                </label>
                            </div>
                            <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="golongan_darah" id="O" value="O" required>
                                <label class="form-check-label" for="O">
                                O
                                </label>
                            </div>
                            </div>
                        </div>          
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Status Perkawinan</label>
                            <div class="col-sm-9">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_perkawinan" id="sudahkawin" value="KAWIN TERCATAT" required>
                                    <label class="form-check-label" for="sudahkawin">
                                        KAWIN TERCATAT
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_perkawinan" id="belumkawin" value="BELUM KAWIN" required>
                                    <label class="form-check-label" for="belumkawin">
                                        BELUM KAWIN
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_perkawinan" id="belumkawin" value="KAWIN TIDAK TERCATAT" required>
                                    <label class="form-check-label" for="belumkawin">
                                        KAWIN TIDAK TERCATAT
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_perkawinan" id="belumkawin"  value="CERAI HIDUP" required>
                                    <label class="form-check-label" for="belumkawin">
                                        CERAI HIDUP
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status_perkawinan" id="belumkawin" value="CERAI MATI" required>
                                    <label class="form-check-label" for="belumkawin">
                                        CERAI MATI
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Tanggal Perkawinan</label>
                            <div class="col-sm-9">
                                <input type="date" class="form-control" name="tanggal_perkawinan">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Status Hubungan Dalam KK</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="status_hub" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kewarganegaraan</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="kewarganegaraan" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nomor Paspor</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="no_paspor" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nomor Kitap</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="no_kitap" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nam Ayah</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="ayah" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Nama Ibu</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="ibu" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Anak Ke</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="anakke" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Suku/Bangsa</label>
                            <div class="col-sm-9">
                            <input type="text" class="form-control" name="suku" >
                            </div>
                        </div>
                        <input type="submit" value="Simpan Data" class="btn btn-primary btn-lg btn-block" >
                    </form>
                </div>
                <!-- /.Collapse Input-->
                
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>NIK</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <th>NIK</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Aksi</th>
                                </tr>
                            </tfoot>
                            <tbody>
                                @foreach ($penduduk as $p)
                                <tr>
                                    <td>{{$p->nama}}</td>
                                    <td>{{$p->nik}}</td>
                                    <td>{{$p->jekkel}}</td>
                                    <td>
                                        <a href="/penduduk_detail_{{$p->id}}" class="btn btn-primary">Detail</a>
                                        <a href="/penduduk_edit_{{$p->id}}" class="btn btn-warning" >Ubah</a>
                                        <a href="/penduduk/hapus/{{$p->id}}" class="btn btn-danger">Hapus</a>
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