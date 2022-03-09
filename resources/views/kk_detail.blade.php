@extends('home')
@section('title','Data Detail Keluarga')
@section('content')
<div class="container mt-4">
    <div class="card shadow m-4">
            <div class="card-body p-4">
            @foreach ($kk as $p)
            <h1 class="h3 mb-4 text-gray-800"> Data Keluarga
            <a href="/kk_edit_{{$p->id_kk}}" class="btn btn-lg btn-warning float-right">Ubah Data</a>
            </h1><br>
            <table class="table table-striped text-gray-800">
                <tr>
                    <th>No KK</th>
                    <td>{{$p->no_kk}}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{$p->alamat}}</td>
                </tr>
                <tr>
                    <th>RT/RW</th>
                    <td>{{$p->rtrw}}</td>
                </tr>
                <tr>
                    <th>Kode Pos</th>
                    <td>{{$p->kd_pos}}</td>
                </tr>
                <tr>
                    <th>NIK Kepala Keluarga</th>
                    <td>{{$p->nik_kepala}}</td>
                </tr>
                <tr>
                    <th>Nama Kepala Keluarga</th>
                    <td>{{$p->nama}}</td>
                </tr>
                <tr>
                    <th>Desa/Keluarhan</th>
                    <td>{{$p->desa}}</td>
                </tr>
                <tr>
                    <th>Kabupaten/Kota</th>
                    <td>{{$p->kab}}</td>
                </tr>
                <tr>
                    <th>Kecamatan</th>
                    <td>{{$p->kec}}</td>
                </tr>
                <tr>
                    <th>Provinsi</th>
                    <td>{{$p->prov}}</td>
                </tr>
            </table>
            </div>
            @endforeach
    </div>
</div>
<!-- /.container-fluid -->
@endsection

