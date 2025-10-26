<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Formatter;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class ApiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_bencana(Request $request)
    {
            $q=DB::table('bencanas')
            ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
            ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
            ->leftJoin('desas','desas.id','=','bencanas.desa_id')
            ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
            ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
            ->whereRaw("bencanas.id<>'' AND bencanas.status IN ('2','4')")
            ->orderBy('bencanas.id','DESC')->get();


            return response()->json([
                'list_bencana' => $q,
            ]);

    }

    public function get_detail_bencana(Request $request)
    {
        $id=$request->bencana;
            $q=DB::table('bencanas')
            ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
            ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
            ->leftJoin('desas','desas.id','=','bencanas.desa_id')
            ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
            ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.telephone as pelapor_telephone')
            ->whereRaw("bencanas.id='$id'")->first();


            return response()->json([
                'detail_bencana' => $q,
            ]);

    }




}
