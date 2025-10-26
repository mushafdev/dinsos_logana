<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Users;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function bast(Request $request)
    {
        $nomor=$request->nomor;
        $bencana_id=Formatter::decrypt0($request->bid);
        $transaksi_id=Formatter::decrypt0($request->tid);

        $bencana=DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.telephone as pelapor_telephone')
        ->whereRaw("bencanas.id='$bencana_id'");
        if($bencana->count()>0){
            $bencana=$bencana->first();
        }else{
            $bencana='';
        }

        $d['bencana']=$bencana;
        $d['transaksi']=DB::table('transaksis')->where('id',$transaksi_id)->first();
        $d['title']='BERITA ACARA SERAH TERIMA';
        $d['subtitle']=Formatter::tgl_indo(date('Y-m-d'));
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-P']);
        $data = view('a.document.bast',$d);
        $stylesheet = file_get_contents('assets/css/mpdfdocument.css');
         // The parameter 1 tells that this is css/style only and no body/html/text
        $html=$data;
        $mpdf->WriteHTML($html);
        $mpdf->page   = 0;
        $mpdf->state  = 0;
        unset($mpdf->pages[0]);

        // The $p needs to be passed by reference
        $p = 'P';
        // $mpdf->_setPageSize(array(210, $mpdf->y+40), $p);

        $mpdf->addPage();
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html,2);
        $mpdf->SetTitle('BERITA ACARA SERAH TERIMA');
        $mpdf->Output();

    }

    public function rekapitulasi_pengiriman(Request $request)
    {
        $nomor=$request->nomor;
        $bencana_id=Formatter::decrypt0($request->bid);
        $transaksi_id=Formatter::decrypt0($request->tid);

        $bencana=DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.telephone as pelapor_telephone')
        ->whereRaw("bencanas.id='$bencana_id'");
        if($bencana->count()>0){
            $bencana=$bencana->first();
        }else{
            $bencana='';
        }

        $d['bencana']=$bencana;
        $d['transaksi']=DB::table('transaksis')->where('id',$transaksi_id)->first();
        $d['list_barang']=DB::table('transaksi_barangs')
        ->leftJoin('barangs','barangs.id','=','transaksi_barangs.barang_id')
        ->leftJoin('jenis_barangs','barangs.jenis_barang_id','=','jenis_barangs.id')
        ->select('transaksi_barangs.*','barangs.kode','barangs.barang','barangs.jenis_barang_id','barangs.kategori_barang_id','barangs.satuan','jenis_barangs.jenis_barang')->where('transaksi_id',$transaksi_id)->get();
        $d['title']='REKAPITULASI PENGIRIMAN BANTUAN LOGISTIK';
        $d['subtitle']=Formatter::tgl_indo(date('Y-m-d'));
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-P']);
        $data = view('a.document.rekapitulasi_pengiriman',$d);
        $stylesheet = file_get_contents('assets/css/mpdfdocument.css');
         // The parameter 1 tells that this is css/style only and no body/html/text
        $html=$data;
        $mpdf->WriteHTML($html);
        $mpdf->page   = 0;
        $mpdf->state  = 0;
        unset($mpdf->pages[0]);

        // The $p needs to be passed by reference
        $p = 'P';
        // $mpdf->_setPageSize(array(210, $mpdf->y+40), $p);

        $mpdf->addPage();
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html,2);
        $mpdf->SetTitle('REKAPITULASI PENGIRIMAN BANTUAN LOGISTIK');
        $mpdf->Output();

    }

    public function penerima_bantuan(Request $request)
    {
        $nomor=$request->nomor;
        $bencana_id=Formatter::decrypt0($request->bid);
        $transaksi_id=Formatter::decrypt0($request->tid);

        $bencana=DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.telephone as pelapor_telephone')
        ->whereRaw("bencanas.id='$bencana_id'");
        if($bencana->count()>0){
            $bencana=$bencana->first();
        }else{
            $bencana='';
        }

        $d['bencana']=$bencana;
        $d['transaksi']=DB::table('transaksis')->where('id',$transaksi_id)->first();
        $d['list_korban']=DB::table('bencana_korbans')->where('bencana_id',$bencana_id)->get();

        $d['title']='DAFTAR NAMA PENERIMA BANTUAN LOGISTIK';
        $d['subtitle']=Formatter::tgl_indo(date('Y-m-d'));
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-P']);
        $data = view('a.document.penerima_bantuan',$d);
        $stylesheet = file_get_contents('assets/css/mpdfdocument.css');
         // The parameter 1 tells that this is css/style only and no body/html/text
        $html=$data;
        $mpdf->WriteHTML($html);
        $mpdf->page   = 0;
        $mpdf->state  = 0;
        unset($mpdf->pages[0]);

        // The $p needs to be passed by reference
        $p = 'P';
        // $mpdf->_setPageSize(array(210, $mpdf->y+40), $p);

        $mpdf->addPage();
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html,2);
        $mpdf->SetTitle('DAFTAR NAMA PENERIMA BANTUAN LOGISTIK');
        $mpdf->Output();

    }

}
