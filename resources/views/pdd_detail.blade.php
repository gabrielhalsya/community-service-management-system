@extends('home')
@section('title','Data Detail Keluarga')
@section('content')
<div class="container mt-4">
    <div class="card shadow m-4">
            <div class="card-body p-4">
            @foreach ($penduduk as $p)
            <h1 class="h3 mb-4 text-gray-800"> Data Penduduk
            <a href="/pdd_edit_{{$p->id}}" class="btn btn-lg btn-warning float-right">Ubah Data</a>
            </h1><br>
            <table class="table table-striped text-gray-800">
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{$p->nama}}</td>
                </tr>
                <tr>
                    <th>NIK</th>
                    <td>{{$p->nik}}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{$p->jekkel}}</td>
                </tr>
                <tr>
                    <th>Tempat, Tanggal Lahir</th>
                    <td>{{$p->tempat_lahir}}, {{$p->tanggal_lahir}}</td>
                </tr>
                <tr>
                    <th>Agama</th>
                    <td>{{$p->agama}}</td>
                </tr>
                <tr>
                    <th>Pendidikan</th>
                    <td>{{$p->pendidikan}}</td>
                </tr>
                <tr>
                    <th>Jenis Pekerjaan</th>
                    <td>{{$p->jenis_pekerjaan}}</td>
                </tr>
                <tr>
                    <th>Golongan Darah</th>
                    <td>{{$p->darah}}</td>
                </tr>
                <tr>
                    <th>Status Kawin <br>Tanggal Kawin</th>
                    <td>{{$p->status_kawin}}, {{$p->tanggal_kawin}}</td>
                </tr>
                <tr>
                    <th>Status Hubungan Dalam Keluarga</th>
                    <td>{{$p->status_hub}}</td>
                </tr>
                <tr>
                    <th>Kewarganegaraan</th>
                    <td>{{$p->kewarganegaraan}}</td>
                </tr>
                <tr>
                    <th>Nomor Paspor</th>
                    <td>{{$p->no_paspor}}</td>
                </tr>
                <tr>
                    <th>Nomor KITAP</th>
                    <td>{{$p->no_kitap}}</td>
                </tr>
                <tr>
                    <th>Nama Ayah</th>
                    <td>{{$p->nama_ayah}}</td>
                </tr>
                <tr>
                    <th>Nama Ibu</th>
                    <td>{{$p->nama_ibu}}</td>
                </tr>
                <tr>
                    <th>Anak Ke</th>
                    <td>{{$p->nama_ibu}}</td>
                </tr>
                <tr>
                    <th>Suku/Bangsa</th>
                    <td>{{$p->suku}}</td>
                </tr>
            </table>
            </div>
            @endforeach
    </div>
</div>
<!-- /.container-fluid -->
@endsection

