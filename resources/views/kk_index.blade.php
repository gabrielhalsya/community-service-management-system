@extends('home')

@section('title','Data Keluarga')

@section('content')

    <div class="container-fluid mt-4">
        <!-- Data KK-->
        <div class="card border-left-primary shadow mb-4 container">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="h3 mb-2 text-gray-800">Data Keluarga</h1>
                        <p class="mb-4">Lakukan pembaruan dan lihat data keluarga Nagari Pakandangan disini</p>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn btn-primary btn mb-3 float-right" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                            <i class="fas fa-plus fa-sm text-white-50"></i>
                            Tambah Data KK Baru
                        </a>
                    </div>
                </div>

                <!-- Collapse Input-->
                <div class="collapse card p-4 mb-4" id="collapseExample">
                    <form action="/kk/store" method="POST">
                        {{ csrf_field() }}
                        <div class="mb-3 row">
                            <label  class="col-sm-3 col-form-label">No KK</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="no_kk" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="alamat" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">RT/RW</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="rtrw" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kode Pos</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="kd_pos" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">NIK Kepala Keluarga</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="nik_kepala" >
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Desa/Kelurahan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="desa" value="Nagari Pakandangan">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kecamatan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="kec" value="Kecamatan Enama Lingkung">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kabupaten/Kota</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="kab" value="Kabupaten Padang Pariaman">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Provinsi</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="prov" value="Provinsi Sumatera Barat">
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
                            @foreach ($kk as $p)
                            <tr>
                                <td>{{$p->no_kk}}</td>
                                <td>{{$p->nama}}</td>
                                <td>{{$p->alamat}}</td>
                                <td>
                                    <a href="/kk_detail_{{$p->id_kk}}" class="btn btn-primary">Detail</a>
                                    <a href="/kk_edit_{{$p->id_kk}}" class="btn btn-warning" >Ubah</a>
                                    <a href="/kk/hapus/{{$p->id_kk}}" class="btn btn-danger">Hapus</a>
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
