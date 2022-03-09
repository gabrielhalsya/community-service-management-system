<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KkController extends Controller
{
    public function index()
    {
        $kk=DB::table('kk')
        ->join('penduduk','kk.nik_kepala','=','penduduk.nik')
        ->get();
        return view('kk_index',['kk'=>$kk]);
        // return dd($kk);
    }

    public function detail($id){
        $kk=DB::table('kk')
        ->join('penduduk','kk.nik_kepala','=','penduduk.nik')
        ->where('kk.id_kk',$id)->get();
        return view('kk_detail',['kk'=>$kk]);
    }

    public function edit($id){
        $kk=DB::table('kk')->where('id_kk',$id)->get();
        return view('kk_update',['kk'=>$kk]);
    }

    public function hapus($id){
        DB::table('kk')->where('id_kk',$id)->delete();
        return redirect()->back();
    }

    public function store(request $request)
    {
        DB::table('kk')->insert([
            'no_kk' => $request->no_kk,
            'alamat' => $request->alamat,
            'rtrw' => $request->rtrw,
            'kd_pos' => $request->kd_pos,
            'nik_kepala' => $request->nik_kepala,
            'desa' => $request->desa,
            'kec' => $request->kec,
            'kab' => $request->kab,
            'prov' => $request->prov
        ]);
        return redirect('/kk');
    }

    public function update(request $request,$id)
    {
        DB::table('kk')
        ->where('id_kk',$id)
        ->update([
            'no_kk' => $request->no_kk,
            'alamat' => $request->alamat,
            'rtrw' => $request->rtrw,
            'kd_pos' => $request->kd_pos,
            'nik_kepala' => $request->nik_kepala,
            'desa' => $request->desa,
            'kec' => $request->kec,
            'kab' => $request->kab,
            'prov' => $request->prov
        ]);

        return redirect('/kk');
    }
}
