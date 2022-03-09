@extends('home')

@section('title','Data Lokasi')

@section('content')

    <div class="container-fluid mt-4">
        <!-- Data peta-->
        <div class="card border-left-primary shadow mb-4 container">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-sm-6">
                        <h1 class="h3 mb-2 text-gray-800">Data Lokasi</h1>
                        <p class="mb-4">Lakukan pembaruan dan lihat data Lokasi Nagari Pakandangan disini</p>
                    </div>
                    <div class="col-sm-6">
                        <a class="btn btn-primary btn mb-3 float-right" data-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false" aria-controls="collapseExample">
                            <i class="fas fa-plus fa-sm text-white-50"></i>
                            Tambah Data peta Baru
                        </a>
                    </div>
                </div>
                
                <!-- Collapse Input-->
                <div class="collapse card p-4 mb-4" id="collapseExample">
                    <form action="/peta/store" method="POST">
                        {{ csrf_field() }}
                        <div class="mb-3 row">
                            <label  class="col-sm-3 col-form-label">No KK Pemilik</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="no_peta" required>
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Alamat</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="prov" value="Provinsi Sumatera Barat">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Kategori</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="prov" value="Provinsi Sumatera Barat">
                            </div>
                        </div>
                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label">Keterangan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="prov" value="Provinsi Sumatera Barat">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <div class="input-group">
                                <label for="mapid">Pilih alamat pada peta (cukup klik lokasi anda pada peta hingga muncul latitude longitude alamat)</label>
                                <div id="mapid" style="width:100%;height:400px;"></div><br>
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Latitude dan longitude</span>
                                </div>
                                <input type="text" id="lat" name="lat_siswa" aria-label="Pilih alamat pada peta" class="form-control" readonly required>
                                <input type="text" id="lng" name="long_siswa" aria-label="Pilih alamat pada peta" class="form-control" readonly required>
                            </div>
                        </div>
                        <input type="submit" value="Simpan Data" class="btn btn-primary btn-lg btn-block" >
                    </form>
                </div>
                <!-- /.Collapse Input-->
                
                <!-- Peta -->
                <script>
                    var mymap = L.map('mapid').setView([-0.6290229, 100.2465499], 14);

                    // map api menggunakan mapbox
                    L.tileLayer('https://api.mapbox.com/styles/v1/{id}/tiles/{z}/{x}/{y}?access_token={accessToken}', {
                        attribution: 'Map data &copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors, <a href="https://creativecommons.org/licenses/by-sa/2.0/">CC-BY-SA</a>, Imagery © <a href="https://www.mapbox.com/">Mapbox</a>',
                        maxZoom: 15,
                        id: 'mapbox/streets-v11',
                        tileSize: 512,
                        zoomOffset: -1,
                        accessToken: 'pk.eyJ1IjoiYWN1cmFuZzIwMTIiLCJhIjoiY2tzcHBkNGhqMDVvOTJ1cjMyNmJhd3c3bCJ9.ygiMuDOfF-l5KiPg9BnUXg'
                    }).addTo(mymap);

                    var popup = L.popup();
                    function onMapClick(e) {
                        popup
                            .setLatLng(e.latlng)
                            .setContent("Kamu Mengklil Map di sini" + e.latlng.toString())
                            .openOn(mymap);
                    }

                    mymap.on('click', onMapClick);
                </script>

                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No peta</th>
                                <th>Nama Kepala Lokasi</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tfoot>
                            <tr>
                                <th>No peta</th>
                                <th>Nama Kepala Lokasi</th>
                                <th>Alamat</th>
                                <th>Aksi</th>
                            </tr>
                        </tfoot>
                        {{-- <tbody>
                            @foreach ($peta as $p)
                            <tr>
                                <td>{{$p->no_peta}}</td>
                                <td>{{$p->nama}}</td>
                                <td>{{$p->alamat}}</td>
                                <td>
                                    <a href="/peta_detail_{{$p->id}}" class="btn btn-primary">Detail</a>
                                    <a href="/peta_edit_{{$p->id}}" class="btn btn-warning" >Ubah</a>
                                    <a href="/peta/hapus/{{$p->id}}" class="btn btn-danger">Hapus</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody> --}}
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
@endsection