<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class BastUpdateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Pengaturan BAST';
        $d['pengelola']=DB::table('setting_basts')->where('kode','pengelola')->first();
        $d['kepala']=DB::table('setting_basts')->where('kode','kepala')->first();
        return view('a.bast.main',$d);
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        DB::table('setting_basts')->where('kode',$request->pengelola_kode)->update(
            [
                'nama'=>$request->pengelola_nama,
                'nip'=>$request->pengelola_nip,
                'alamat'=>$request->pengelola_alamat,
                'instansi'=>$request->pengelola_instansi,
                'jabatan'=>$request->pengelola_jabatan,
            ]
        );

        DB::table('setting_basts')->where('kode',$request->kepala_kode)->update(
            [
                'nama'=>$request->kepala_nama,
                'nip'=>$request->kepala_nip,
                'alamat'=>$request->kepala_alamat,
                'instansi'=>$request->kepala_instansi,
                'jabatan'=>$request->kepala_jabatan,
            ]
        );

        return response()->json([
            'text' => "Berhasil diupdate"
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $bast = Bast::find(Formatter::decrypt0($request->id));
        $bast->delete();
    }
}
