<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendudukController extends Controller
{
    // View Controller
    public function welcome()
    { 
        $idv = DB::table('individu')->get()->count();
        $rt = DB::table('keluarga')->get()->count();
        $penduduk = DB::table('penduduk')->get()->count();
        $keluarga = DB::table('kk')->get()->count();

        return view('welcome', compact('idv','rt','penduduk','keluarga')); 
    }
    //End View

    public function index()
    {
        $penduduk = DB::table('penduduk')->get();
        return view('pdd_index',['penduduk'=>$penduduk]);
    }
    // public function tambah()
    // { return view('tambahpdd'); }
    
    public function detail($id)
    {
        $penduduk=DB::table('penduduk')->where('id',$id)->get();
        return view ('pdd_detail',['penduduk'=>$penduduk]);
    }
    public function hapus($id)
    {
        DB::table('penduduk')->where('id',$id)->delete();
        return redirect()->back();
    }
        public function edit($id)
    {
        $penduduk=DB::table('penduduk')->where('id',$id)->get();
        return view('pdd_update',['penduduk' => $penduduk]);
    }

    public function store(request $request)
    {
        // insert data ke table pegawai
        DB::table('penduduk')->insert([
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
        return redirect('/penduduk');
    }


    public function update(request $request,$id)
    {
        DB::table('penduduk')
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
        
        return redirect('/penduduk');
    }

    public static function cekOption($value,$input,$returner) //fungsi untuk menu select selected menggunakan parameter
    {
        $result=$value==$input?$returner:'';
        return $result;
    }
}
