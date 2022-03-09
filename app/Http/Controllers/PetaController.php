<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class petaController extends Controller
{
    public function index()
    {
        $peta = DB::table('peta')->get();
        return view('peta_index',['peta'=>$peta]);
    }

    public function detail($id)
    {
        $peta=DB::table('peta')->where('id',$id)->get();
        return view ('peta_detail',['peta'=>$peta]);
    }
    public function hapus($id)
    {
        DB::table('peta')->where('id',$id)->delete();
        return redirect()->back();
    }
        public function edit($id)
    {
        $peta=DB::table('peta')->where('id',$id)->get();
        return view('peta_update',['peta' => $peta]);
    }

    public function store(request $request)
    {
        // insert data ke table pegawai
        DB::table('peta')->insert([
            'nama' => $request->nama,
            'nik' => $request->nik, 
            'no_kk' => $request->no_kk, 
            'jekkel' => $request->jekkel,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'pendidikan' => $request->pendidikan,
            'jenis_pekerjaan' => $request->jenis_pekerjaan,
            'darah' => $request->golongan_darah,
            'status_kawin' => $request->status_perkawinan,
            'tanggal_kawin' => $request->tanggal_perkawinan,
            'status_hub' => $request->status_hub,
            'kewarganegaraan' => $request->kewarganegaraan,
            'no_paspor' => $request->no_paspor,
            'no_kitap' => $request->no_kitap,
            'nama_ayah' => $request->ayah,
            'nama_ibu' => $request->ibu,
            'anakke' => $request->anakke
        ]);
        // alihkan halaman ke halaman pegawai
        return redirect('/peta');
    }

    public function update(request $request,$id)
    {
        DB::table('peta')
        ->where('id',$id)
        ->update([
            'nama' => $request->nama,
            'nik' => $request->nik, 
            'no_kk' => $request->no_kk, 
            'jekkel' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'agama' => $request->agama,
            'pendidikan' => $request->pendidikan,
            'jenis_pekerjaan' => $request->jenis_pekerjaan,
            'darah' => $request->golongan_darah,
            'status_kawin' => $request->status_perkawinan,
            'tanggal_kawin' => $request->tanggal_perkawinan,
            'status_hub' => $request->status_hub,
            'kewarganegaraan' => $request->kewarganegaraan,
            'no_paspor' => $request->no_paspor,
            'no_kitap' => $request->no_kitap,
            'nama_ayah' => $request->ayah,
            'nama_ibu' => $request->ibu,
            'anakke' => $request->anakke
        ]);
        
        return redirect('/peta');
    }
}
