<?php

namespace App\Http\Controllers\m;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Formatter;
use Carbon\CarbonPeriod;
use Illuminate\Support\Arr;

class GrafikController extends Controller
{
    public function index(){
        $d['icon']='pe-7s-graph2';
        $d['title']='Grafik';
        return view('a.grafik',$d);
    }

    public function dashboard_admin(Request $request)
    {
        $regency_id=Formatter::identity()['regency_id'];
        $tahun=$request->tahun;

        $where1='';
        if(!empty($tahun)){
            $where1.=" AND YEAR(waktu)='$tahun'";
        }

        // Bar Chart
        $bar_char=array();
        $jenis_bencanas=DB::table('jenis_bencanas')->select('id','jenis_bencana','kategori')->get();
        $kecamatan=DB::table('kecamatans')->select('id','nama')->where('kabupaten_id',$regency_id)->get();
        $jenis_bencana=array();
        $bar_data=array();
        $pie_data=array();
        foreach($jenis_bencanas as $jb){
            $total_jenis_bencana=DB::table('bencanas')->whereRaw("status NOT IN ('0','1') AND jenis_bencana_id='$jb->id' $where1")->count();
            if($total_jenis_bencana>0){
                $jenis_bencana[$jb->id]=$jb->jenis_bencana;
                $jenis_bencana_total[$jb->id]=$total_jenis_bencana;
            }
        }
        for($bln=1;$bln<=12;$bln++){
            $bln_zero = sprintf("%02d", $bln);

            $where2='';
            if(!empty($tahun)){
                $where2.=" AND EXTRACT(YEAR_MONTH FROM waktu)='$tahun$bln_zero'";
            }else{
                $where2.=" AND MONTH(waktu)='$bln_zero'";
            }
            foreach($jenis_bencana as $key=>$val){
                $bar_data['category']=Formatter::getMonthFromNumber($bln);
                $bar_data[$key]=DB::table('bencanas')->whereRaw("status NOT IN ('0','1') AND jenis_bencana_id='$key' $where2")->count();
            }
            $bar_char[]=$bar_data;

        }
        // End Bar Chart

        // Pie Chart
        $pie_char=array();
        foreach($jenis_bencana as $key=>$val){
            $pie_data['jenis_bencana']=$jenis_bencana[$key];
            $pie_data['total']=$jenis_bencana_total[$key];
            $pie_char[]=$pie_data;
        }
        // End Pie Chart

        // Bar Kecamatan Chart
        $bar_char_kec=array();
        foreach($kecamatan as $kc){
            $bar_kec_data['kecamatan']=$kc->nama;
            $bar_kec_data['total']=DB::table('bencanas')->whereRaw("status NOT IN ('0','1') AND kecamatan_id='$kc->id' $where1")->count();
            $bar_char_kec[]=$bar_kec_data;
        }
        // End Bar Kecamatan Chart


        return response()->json([
            'jenis_bencana' =>$jenis_bencana,
            'bar' =>$bar_char,
            'bar_kec' =>$bar_char_kec,
            'pie' =>$pie_char,
            'tahun' =>$tahun,
        ]);
    }
}
