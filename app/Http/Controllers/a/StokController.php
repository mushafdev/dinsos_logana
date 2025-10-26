<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\SumberLogistik;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class StokController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-box1';
        $d['title']='Persediaan';
        $d['sumber_logistik']=SumberLogistik::all();
        return view('a.barang.stok',$d);
    }

    public function get_stok(Request $request)
    {
        $sumber_logistik_id=$request->sumber_logistik_id;
        if ($request->ajax()) {
            $where='';
            if(!empty($sumber_logistik_id)){
                $where.=" AND sumber_logistik_id='$sumber_logistik_id' ";
            }
            $data = Barang::
            join('kategori_barangs','kategori_barangs.id','=','barangs.kategori_barang_id')
            ->select('barangs.*','kategori_barangs.kategori_barang')->orderBy('id','DESC')->get();
            $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
            $in_out=array("penyerahan-bansos"=>"out","barang-masuk"=>"in","saldo-awal"=>"reset","transfer-keluar"=>"out");
    
            $data=$data->map(function($row) use ($where,$jenis_transaksi,$in_out) {

                $q_awal = DB::table('transaksi_barangs')
                ->leftJoin('transaksis','transaksis.id','=','transaksi_barangs.transaksi_id')
                ->leftJoin('users','users.id','=','transaksis.inserted_by')
                ->whereRaw("transaksi_barangs.barang_id='$row->id' AND transaksis.tanggal <= CURDATE() $where")
                ->select('transaksi_barangs.*','transaksis.jenis','transaksis.tanggal','transaksis.no_transaksi','users.name as user')->orderBy('transaksis.tanggal','ASC')->orderBy('transaksis.created_at','ASC')->get();
                $nilai_persediaan=0;
                $stok_barang=0;
                foreach($q_awal as $dt){
                    if($in_out[$dt->jenis]=='in'){
        
                        $sub_total=$dt->sub_total;
                        $nilai_persediaan+=$sub_total;
                        $stok_barang+=$dt->qty;
                    }elseif($in_out[$dt->jenis]=='out'){
                        $sub_total=$dt->sub_total*-1;
                        $nilai_persediaan+=$sub_total;
                        $stok_barang-=$dt->qty;
                    }else{
                        $sub_total=$dt->sub_total;
                        $nilai_persediaan=$sub_total;
                        $stok_barang=$dt->qty;
                    }
                }

                // $stok_barang=DB::table('barang_stoks')->whereRaw("barang_id='$row->id' $where")->sum('stok');
                if($stok_barang==0){
                    $stok_show='<span class="badge badge-danger">Kosong</span>';
                }else{
                    $stok_show=$stok_barang.' '.$row->satuan;
                }

                // $nilai=$stok_barang*$row->harga;
                $nilai=$nilai_persediaan;
                $row->stok=$stok_show;
                $row->nilai_sum=$nilai;
                $row->nilai=Formatter::toRp($nilai);
                return $row;
            });
            // ->reject(function ($row) {
            //     return $row->qty == '<span class="badge badge-danger">Kosong</span>' ;
            // });
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn = '';
                        $btn .= '<center>
                        <a href="#" class="btn-action btn-action-info kartu-stok"  data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal-kartu-stok" ><i class="fa fa-credit-card" aria-hidden="true"></i></a>
                                                    </center>';
                        return $btn;
                    })


                    ->rawColumns(['action','stok'])
                    ->with('total_grand_total', 'Rp.'.Formatter::toRp($data->sum('nilai_sum')))
                    ->make(true);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $d['icon']='pe-7s-plus';
        $d['title']='Tambah  Barang';
        return view('a.barang.create',$d);
    }

    public function get_data(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $q = Barang::where('id', $id)->first();

        return response()->json([
            'id' => Formatter::encrypt0($q->id),
            'result' => $q
        ]);
    }

    public function get_kartu_stok(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $startDate= $request->start_date;
        $endDate= $request->end_date;
        $sumber_logistik_id= $request->sumber_logistik_id;
        
        $where='';
        if(!empty($endDate)){
            $where.= " AND transaksis.tanggal BETWEEN '$startDate' AND '$endDate' ";
        }
        $sumber_logistik='Semua';
        if(!empty($sumber_logistik_id)){
            $where.= " AND transaksis.sumber_logistik_id='$sumber_logistik_id'";
            $sumber_logistik=DB::table('sumber_logistiks')->where('id',$sumber_logistik_id)->first()->sumber_logistik;
        }
        
        $detail_barang=DB::table('barangs')->whereRaw("id='$id'")->first();
        $q = DB::table('transaksi_barangs')
        ->leftJoin('transaksis','transaksis.id','=','transaksi_barangs.transaksi_id')
        ->leftJoin('users','users.id','=','transaksis.inserted_by')
        ->whereRaw("transaksi_barangs.barang_id='$id' $where")
        ->select('transaksi_barangs.*','transaksis.jenis','transaksis.tanggal','transaksis.no_transaksi','users.name as user')->orderBy('transaksis.tanggal','ASC')->orderBy('transaksis.created_at','ASC')->get();
        $q_awal = DB::table('transaksi_barangs')
        ->leftJoin('transaksis','transaksis.id','=','transaksi_barangs.transaksi_id')
        ->leftJoin('users','users.id','=','transaksis.inserted_by')
        ->whereRaw("transaksi_barangs.barang_id='$id' AND transaksis.tanggal < '$startDate'")
        ->select('transaksi_barangs.*','transaksis.jenis','transaksis.tanggal','transaksis.no_transaksi','users.name as user')->orderBy('transaksis.tanggal','ASC')->orderBy('transaksis.created_at','ASC')->get();
       
        $table='';
        $saldo=0;
        $nilai_persediaan=0;


        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
        $in_out=array("penyerahan-bansos"=>"out","barang-masuk"=>"in","saldo-awal"=>"reset","transfer-keluar"=>"out");


        foreach($q_awal as $dt){
            if($in_out[$dt->jenis]=='in'){

                $sub_total=$dt->sub_total;
                $nilai_persediaan+=$sub_total;
                $saldo+=$dt->qty;
            }elseif($in_out[$dt->jenis]=='out'){
                $sub_total=$dt->sub_total*-1;
                $nilai_persediaan+=$sub_total;
                $saldo-=$dt->qty;
            }else{
                $sub_total=$dt->sub_total;
                $nilai_persediaan=$sub_total;
                $saldo=$dt->qty;
            }
        }
        
        if($q_awal->count()>0){
            $table.='<tr class="bg-info text-white">';
            $table.='<td colspan="7">Saldo Awal</td>';
            $table.='<td class="text-right">'.Formatter::toRp($nilai_persediaan).'</td>';
            $table.='<td class="text-center">'.$saldo.'</td>';
            $table.='</tr>';
        }
       
        foreach($q as $dt){
            $keterangan=$jenis_transaksi[$dt->jenis];
            $text='';
            $harga=$dt->harga;
            $table.='<tr>';
            $table.='<td>'.Formatter::todate2($dt->tanggal).'</td>';
            $table.='<td>'.$dt->no_transaksi.'</td>';
            $table.='<td>'.$keterangan.'</td>';
            $table.='<td>'.$dt->user.'</td>';
            $table.='<td class="text-right">'.Formatter::toRp($harga).'</td>';
            $reset='';
            if($in_out[$dt->jenis]=='in'){

                $sub_total=$dt->sub_total;
                $nilai_persediaan+=$sub_total;
                $saldo+=$dt->qty;
                $table.='<td class="text-center">'.$dt->qty.'</td>';
                $table.= '<td></td>';
            }elseif($in_out[$dt->jenis]=='out'){
                $text='text-danger';
                $sub_total=$dt->sub_total*-1;
                $nilai_persediaan+=$sub_total;
                $saldo-=$dt->qty;
                $table.='<td></td>';
                $table.= '<td class="text-center text-danger">'.$dt->qty.'</td>';
            }else{
                $sub_total=$dt->sub_total;
                $nilai_persediaan=$sub_total;
                $saldo=$dt->qty;
                $reset='bg-info text-white';
                $table.='<td></td>';
                $table.='<td></td>';
            }
            $table.='<td class="text-right '.$text.'">'.Formatter::toRp($sub_total).'</td>';
            $table.='<td class="text-center '.$reset.'">'.$saldo.'</td>';
            $table.='</tr>';
        }
        $table.='<tr class="alert alert-success">';
        $table.='<th class="text-center" colspan="7"></th>';
        $table.='<th class="text-right">'.Formatter::toRp($nilai_persediaan).'</th>';
        $table.='<th class="text-center">'.$saldo.'</th>';
        $table.='</tr>';
        
        return response()->json([
            'detail_barang' => $detail_barang,
            'sumber_logistik' => $sumber_logistik,
            'table' => $table,
        ]);
    }

    public function print_kartu_stok(Request $request)
    {
        $id = Formatter::decrypt0($request->barang_id);
        $startDate= $request->start_date;
        $endDate= $request->end_date;
        $sumber_logistik_id= $request->sumber_logistik_id;
        
        $where='';
        if(!empty($endDate)){
            $where.= " AND transaksis.tanggal BETWEEN '$startDate' AND '$endDate' ";
        }
        $sumber_logistik='Semua';
        if(!empty($sumber_logistik_id)){
            $where.= " AND transaksis.sumber_logistik_id='$sumber_logistik_id'";
            $sumber_logistik=DB::table('sumber_logistiks')->where('id',$sumber_logistik_id)->first()->sumber_logistik;
        }
        
        $detail_barang=DB::table('barangs')->whereRaw("id='$id'")->first();
        $q = DB::table('transaksi_barangs')
        ->leftJoin('transaksis','transaksis.id','=','transaksi_barangs.transaksi_id')
        ->leftJoin('users','users.id','=','transaksis.inserted_by')
        ->whereRaw("transaksi_barangs.barang_id='$id' $where")
        ->select('transaksi_barangs.*','transaksis.jenis','transaksis.tanggal','transaksis.no_transaksi','users.name as user')->orderBy('transaksis.tanggal','ASC')->orderBy('transaksis.created_at','ASC')->get();
        $q_awal = DB::table('transaksi_barangs')
        ->leftJoin('transaksis','transaksis.id','=','transaksi_barangs.transaksi_id')
        ->leftJoin('users','users.id','=','transaksis.inserted_by')
        ->whereRaw("transaksi_barangs.barang_id='$id' AND transaksis.tanggal < '$startDate'")
        ->select('transaksi_barangs.*','transaksis.jenis','transaksis.tanggal','transaksis.no_transaksi','users.name as user')->orderBy('transaksis.tanggal','ASC')->orderBy('transaksis.created_at','ASC')->get();
       
         
        $table='';
        $saldo=0;
        $nilai_persediaan=0;


        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
        $in_out=array("penyerahan-bansos"=>"out","barang-masuk"=>"in","saldo-awal"=>"reset","transfer-keluar"=>"out");


        foreach($q_awal as $dt){
            if($in_out[$dt->jenis]=='in'){

                $sub_total=$dt->sub_total;
                $nilai_persediaan+=$sub_total;
                $saldo+=$dt->qty;
            }elseif($in_out[$dt->jenis]=='out'){
                $sub_total=$dt->sub_total*-1;
                $nilai_persediaan-=$sub_total;
                $saldo-=$dt->qty;
            }else{
                $sub_total=$dt->sub_total;
                $nilai_persediaan=$sub_total;
                $saldo=$dt->qty;
            }
        }

        
        $d['nilai_persediaan']=$nilai_persediaan;
        $d['in_out']=$in_out;
        $d['jenis_transaksi']=$jenis_transaksi;
        $d['sumber_logistik']=$sumber_logistik;
        $d['detail_barang']=$detail_barang;
        $d['saldo']=$saldo;
        $d['title']='Kartu Stok';
        $d['subtitle']=Formatter::tgl_indo($startDate).' s/d '. Formatter::tgl_indo($endDate);
        $d['q']= $q;
        $d['q_awal']= $q_awal;
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-P']);
        $data = view('a.barang.kartu_stok_pdf',$d);
        $stylesheet = file_get_contents('assets/css/mpdfstyletables.css');
        $mpdf->WriteHTML($stylesheet, 1); // The parameter 1 tells that this is css/style only and no body/html/text
        $mpdf->WriteHTML($data,2);
        $mpdf->SetTitle('Kartu Stok');
        $mpdf->Output();

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    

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
}
