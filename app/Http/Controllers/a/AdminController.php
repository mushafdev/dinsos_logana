<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Formatter;

class AdminController extends Controller
{
    public function index(){
        $regency_id=Formatter::identity()['regency_id'];
        $d['icon']='pe-7s-display1';
        $d['title']='Dashboard';
        $d['menunggu']=DB::table('bencanas')->where('status','1')->count();
        $d['tot_kecamatan']=DB::table('kecamatans')->where('kabupaten_id',$regency_id)->count();
        $d['tot_desa']=DB::table('desas')
        ->join('kecamatans','kecamatans.id','=','desas.kecamatan_id')
        ->where('kecamatans.kabupaten_id',$regency_id)->count();
        $d['tot_operator']=DB::table('teams')->where('aktif','Y')->count();
        $d['tot_ang_biasa']=0;
        $d['jenis_bencana']=DB::table('jenis_bencanas')->select('id','jenis_bencana','kategori')->get();
        return view('a.dashboard',$d);
    }
}
