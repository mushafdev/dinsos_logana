<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class InformasiController extends Controller
{
    public function index(Request $request){
        $status_pengurus=$request->session()->get('status_pengurus');
        $where="";
        if($status_pengurus=='Anggota'){
            $where.=" AND kepada<>'Pengurus'";
        }
        $infos=DB::table('informasis')->whereRaw("id<>'' $where")->orderBy('created_at','DESC')->get();
        $d['icon']='pe-7s-info';
        $d['id']='';
        $d['infos']=$infos;
        $d['title']='Informasi '.Formatter::identity()['title'].'';
       return view('u.informasi.main',$d);
    }

}
