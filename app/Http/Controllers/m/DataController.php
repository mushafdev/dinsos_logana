<?php

namespace App\Http\Controllers\m;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class DataController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function kabupaten_by_provinsi(Request $request)
    {
        $provinsi_id = $request->id;
        $kabupaten_id = $request->kabupaten_id;
        $q = DB::table('kabupatens')->where('provinsi_id', $provinsi_id)->get();
        $output='';
        $output.='<option value="">--Pilih--</option>';
        foreach($q as $dt){
            if($kabupaten_id==$dt->id){$selected='selected';}else{$selected='';}
            $output.='<option value="'.$dt->id.'" '.$selected.'>'.$dt->nama.'</option>';
        }
        return response()->json([
            'result'=>$output,
        ]);
    }

    public function kecamatan_by_kabupaten(Request $request)
    {
        $kabupaten_id = $request->id;
        $kecamatan_id = $request->kecamatan_id;
        $q = DB::table('kecamatans')->where('kabupaten_id', $kabupaten_id)->get();
        $output='';
        $output.='<option value="">--Pilih--</option>';
        foreach($q as $dt){
            if($kecamatan_id==$dt->id){$selected='selected';}else{$selected='';}
            $output.='<option value="'.$dt->id.'" '.$selected.'>'.$dt->nama.'</option>';
        }
        return response()->json([
            'result'=>$output,
        ]);
    }

    public function desa_by_kecamatan(Request $request)
    {
        $kecamatan_id = $request->id;
        $desa_id = $request->desa_id;
        $q = DB::table('desas')->where('kecamatan_id', $kecamatan_id)->get();
        $output='';
        $output.='<option value="">--Pilih--</option>';
        foreach($q as $dt){
            if($desa_id==$dt->id){$selected='selected';}else{$selected='';}
            $output.='<option value="'.$dt->id.'" '.$selected.'>'.$dt->nama.'</option>';
        }
        return response()->json([
            'result'=>$output,
        ]);
    }


}
