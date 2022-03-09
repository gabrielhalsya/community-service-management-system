@extends('home')
@section('title','Edit Data Keluarga')
@section('content')
<div class="container-fluid mt-4">
    <div class="card border-left-primary shadow mb-4 container">
        <div class="card-body p-4">
            <h1 class="h3 mb-2 text-gray-800">Edit Data</h1>
            @foreach($kk as $p)
            <form action="/kk/update/{{ $p->id_kk }}" method="POST" enctype="multipart/form-data" >
                {{ csrf_field() }}
                    <div class="mb-3 row">
                        <label  class="col-sm-3 col-form-label">No KK</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="no_kk" value="{{ $p->no_kk}}" required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Alamat</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="alamat" value="{{ $p->alamat}}"required>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">RT/RW</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="rtrw" value="{{ $p->rtrw}}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kode Pos</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="kd_pos" value="{{ $p->kd_pos}}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">NIK Kepala Keluarga</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="nik_kepala" value="{{ $p->nik_kepala}}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Desa/Kelurahan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="desa" value="{{ $p->desa}}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kabupaten/Kota</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="kab" value="{{ $p->kab}}" >
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Kecamatan</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="kec" value="{{ $p->kec}}">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Provinsi</label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" name="prov" value="{{ $p->prov}}">
                        </div>
                    </div>
                    <input type="submit" value="Simpan Data" class="btn btn-primary btn-lg btn-block" >
            </form>
            @endforeach
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection
