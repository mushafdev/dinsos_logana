<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiBarang;
use App\Models\Barang;
use App\Models\Bencana;
use App\Models\BarangStok;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-note2';
        $d['title']='Daftar <span class="text-danger font-weight-bold">Transaksi</span>';
        return view('a.transaksi.main',$d);
    }

    public function get_transaksi(Request $request)
    {
        if ($request->ajax()) {
            $data = Transaksi::latest()->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="'.route('transaksi.detail',$row->no_transaksi).'" class="btn-action edit"><i class="fa fa-eye" aria-hidden="true"></i> Detail </a>
                                                    <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                    </center>';
                        return $btn;
                    })
                    ->addColumn('no_bast', function($row){
                        return '<span style="cursor:pointer" class="badge badge-warning" data-id="' . $row->no_bast . '" data-toggle="modal" data-target="#modal-bast">'.$row->no_bast.'</span>';
                    })
                    ->addColumn('status', function($row){
                        return '<span class="badge badge-success">Received</span>';
                    })
                    ->addColumn('jenis', function($row){
                        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
                        $color=array("penyerahan-bansos"=>"success","barang-masuk"=>"warning","saldo-awal"=>"info","transfer-keluar"=>"danger");
                        return'<span class="badge badge-'.$color[$row->jenis].'">'.$jenis_transaksi[$row->jenis].'</span>';
                    })
                    ->addColumn('tanggal', function($row){
                        return Formatter::tgl_indo($row->tanggal);
                    })
                    ->rawColumns(['action','status','user_photo','level','jenis','no_bast'])
                    ->make(true);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create($jenis)
    {
        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
        $d['icon']='pe-7s-plus';
        $d['title']='Tambah <span class="text-danger font-weight-bold">'.$jenis_transaksi[$jenis].'</span>';
        $d['sub_title']='Buat Transaksi';
        $d['jenis']=$jenis;
        $d['jenis_show']=$jenis_transaksi[$jenis];
        $d['sumber_logistik']=DB::table('sumber_logistiks')->get();
        $d['gudang']=DB::table('gudangs')->get();
        $d['bencana']=DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
        ->whereRaw("bencanas.status IN ('2')")
        ->orderBy('bencanas.id','DESC')->get();
        return view('a.transaksi.create',$d);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

     public function create_no_transaksi($jenis){
        $kode=array("penyerahan-bansos"=>"PB","saldo-awal"=>"SA","transfer-keluar"=>"TK","barang-masuk"=>"BM");
        $year=date('Y');
        $row=DB::table('transaksis')->whereRaw("YEAR(tanggal)='$year' AND jenis='$jenis'")->count();
        if($row>0){
            $max_id=DB::table('transaksis')->selectRaw('MAX(RIGHT(no_transaksi,5)) max_id')->whereRaw("YEAR(tanggal)='$year' AND jenis='$jenis'")->first();
            $no_transaksi=$kode[$jenis].date('y').str_pad(((int)$max_id->max_id+1), 5, '0', STR_PAD_LEFT);
        }else {
            $no_transaksi=$kode[$jenis].date('y').'00001';
        }
        return $no_transaksi;
    }

    public function store(Request $request)
    {
        // $rules = [
        //     'username'=>'required|unique:transaksi|max:50'
        // ];

        // $messages = [
        //     // 'username.required' => 'Username is empty',
        // ];

        // request()->validate($rules,$messages);

        $transaksi = new Transaksi;

        $transaksi->no_transaksi = $this->create_no_transaksi($request->jenis);
        $transaksi->jenis = $request->jenis;
        $transaksi->sumber_logistik_id = $request->sumber_logistik_id;
        $transaksi->gudang_tujuan_id = $request->gudang_tujuan_id;
        $transaksi->bencana_id = $request->bencana_id;
        $transaksi->dasar = $request->dasar;
        $transaksi->tujuan = $request->tujuan;
        $transaksi->tanggal = $request->tanggal;
        $transaksi->no_bast = $request->no_bast;
        $transaksi->keterangan = $request->keterangan;
        $transaksi->penerima_nama = $request->penerima_nama;
        $transaksi->penerima_nip = $request->penerima_nip;
        $transaksi->penerima_jabatan = $request->penerima_jabatan;
        $transaksi->penerima_instansi = $request->penerima_instansi;
        $transaksi->penerima_alamat = $request->penerima_alamat;
        $transaksi->ekspedisi_nama = $request->ekspedisi_nama;
        $transaksi->ekspedisi_telpon = $request->ekspedisi_telpon;
        $transaksi->inserted_by =  $request->session()->get('id');

        $transaksi->save();

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $transaksi->no_transaksi
        ]);
    }

    public function store_barang(Request $request)
    {
        if($request->jenis=='saldo-awal'){
            $result=$this->store_barang_saldo_awal($request);
        }elseif($request->jenis=='penyerahan-bansos'){
            $result=$this->store_barang_penyerahan_bansos($request);
        }elseif($request->jenis=='transfer-keluar'){
            $result=$this->store_barang_penyerahan_bansos($request);
        }elseif($request->jenis=='barang-masuk'){
            $result=$this->store_barang_barang_masuk($request);
        }

        return $result;
    }

    public function store_barang_saldo_awal($request){
        $no_transaksi='';
        $error='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error) {
        if($request->total>0){
            $transaksi_id=Formatter::decrypt0($request->transaksi_id);
            $transaksi = Transaksi::find($transaksi_id);
            $transaksi->total=$request->total;
            $transaksi->updated_by=$request->session()->get('id');
            $transaksi->save();
            $no_transaksi=$transaksi->no_transaksi;

            $count=count($request->barang_id);
            for($i=0;$i<$count;$i++){
                $barang = new TransaksiBarang;
                $barang->barang_id = $request->barang_id[$i];
                $barang->transaksi_id = $transaksi_id;
                $barang->qty = $request->qty[$i];
                $harga=Formatter::RptoDb($request->harga[$i]);
                $barang->harga = $harga;
                $barang->sub_total = Formatter::RptoDb($request->sub_total[$i]);

                $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'");
                $cek=$q_stok->count();
                if($cek>0){
                    $q_stok->update(['stok'=>$barang->qty]);
                }else{
                    $barangstok = new BarangStok;
                    $barangstok->barang_id =$barang->barang_id;
                    $barangstok->sumber_logistik_id =$transaksi->sumber_logistik_id;
                    $barangstok->stok =0;
                    $barangstok->save();
                    $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->update(['stok'=>$barang->qty]);
                }

                $barang->save();
                $error='';


            }
        }else{
            $no_transaksi='';
            $error='500';
        }

        });

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $no_transaksi
        ]);

    }

    public function store_barang_penyerahan_bansos($request){
        $no_transaksi='';
        $error='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error) {
        if($request->total>0){
            $transaksi_id=Formatter::decrypt0($request->transaksi_id);
            $transaksi = Transaksi::find($transaksi_id);
            $transaksi->total=$request->total;
            $transaksi->updated_by=$request->session()->get('id');
            $transaksi->save();
            $no_transaksi=$transaksi->no_transaksi;

            $count=count($request->barang_id);
            for($i=0;$i<$count;$i++){
                $barang = new TransaksiBarang;
                $barang->barang_id = $request->barang_id[$i];
                $barang->transaksi_id = $transaksi_id;
                $barang->qty = $request->qty[$i];
                $harga=Formatter::RptoDb($request->harga[$i]);
                $barang->harga = $harga;
                $barang->sub_total = Formatter::RptoDb($request->sub_total[$i]);

                $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'");
                $cek=$q_stok->count();
                if($cek>0){
                    $q_stok->decrement('stok',$barang->qty);
                }else{
                    $barangstok = new BarangStok;
                    $barangstok->barang_id =$barang->barang_id;
                    $barangstok->sumber_logistik_id =$transaksi->sumber_logistik_id;
                    $barangstok->stok =0;
                    $barangstok->save();
                    $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->decrement('stok',$barang->qty);
                }

                $barang->save();
                $error='';


            }
        }else{
            $no_transaksi='';
            $error='500';
        }

        });

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $no_transaksi
        ]);

    }

    public function store_barang_barang_masuk($request){
        $no_transaksi='';
        $error='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error) {
        if($request->total>0){
            $transaksi_id=Formatter::decrypt0($request->transaksi_id);
            $transaksi = Transaksi::find($transaksi_id);
            $transaksi->total=$request->total;
            $transaksi->updated_by=$request->session()->get('id');
            $transaksi->save();
            $no_transaksi=$transaksi->no_transaksi;

            $count=count($request->barang_id);
            for($i=0;$i<$count;$i++){
                $barang = new TransaksiBarang;
                $barang->barang_id = $request->barang_id[$i];
                $barang->transaksi_id = $transaksi_id;
                $barang->qty = $request->qty[$i];
                $harga=Formatter::RptoDb($request->harga[$i]);
                $barang->harga = $harga;
                $barang->sub_total = Formatter::RptoDb($request->sub_total[$i]);

                $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'");
                $cek=$q_stok->count();
                if($cek>0){
                    $q_stok->increment('stok',$barang->qty);
                }else{
                    $barangstok = new BarangStok;
                    $barangstok->barang_id =$barang->barang_id;
                    $barangstok->sumber_logistik_id =$transaksi->sumber_logistik_id;
                    $barangstok->stok =0;
                    $barangstok->save();
                    $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->increment('stok',$barang->qty);
                }

                $barang->save();
                $error='';


            }
        }else{
            $no_transaksi='';
            $error='500';
        }

        });

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $no_transaksi
        ]);

    }

    public function update_barang(Request $request)
    {
        if($request->jenis=='saldo-awal'){
            $result=$this->update_barang_saldo_awal($request);
        }elseif($request->jenis=='penyerahan-bansos'){
            $result=$this->update_barang_penyerahan_bansos($request);
        }elseif($request->jenis=='transfer-keluar'){
            $result=$this->update_barang_penyerahan_bansos($request);
        }elseif($request->jenis=='barang-masuk'){
            $result=$this->update_barang_barang_masuk($request);
        }

        return $result;
    }

    public function update_barang_saldo_awal($request){
        $no_transaksi='';
        $error='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error) {
        if($request->total>0){
            $transaksi_id=Formatter::decrypt0($request->transaksi_id);
            $transaksibarang=TransaksiBarang::where('transaksi_id',$transaksi_id)->get();
            $transaksi = Transaksi::find($transaksi_id);

            foreach($transaksibarang as $tb){
                BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->update(['stok'=>0]);
            }

            TransaksiBarang::where('transaksi_id',$transaksi_id)->delete();

            $transaksi->total=$request->total;
            $transaksi->updated_by=$request->session()->get('id');
            $transaksi->save();
            $no_transaksi=$transaksi->no_transaksi;

            $count=count($request->barang_id);
            for($i=0;$i<$count;$i++){
                $barang = new TransaksiBarang;
                $barang->barang_id = $request->barang_id[$i];
                $barang->transaksi_id = $transaksi_id;
                $barang->qty = $request->qty[$i];
                $harga=Formatter::RptoDb($request->harga[$i]);
                $barang->harga = $harga;
                $barang->sub_total = Formatter::RptoDb($request->sub_total[$i]);

                $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'");
                $cek=$q_stok->count();
                if($cek>0){
                    $q_stok->update(['stok'=>$barang->qty]);
                }else{
                    $barangstok = new BarangStok;
                    $barangstok->barang_id =$barang->barang_id;
                    $barangstok->sumber_logistik_id =$transaksi->sumber_logistik_id;
                    $barangstok->stok =0;
                    $barangstok->save();
                    $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->update(['stok'=>$barang->qty]);
                }

                $barang->save();
                $error='';


            }
        }else{
            $no_transaksi='';
            $error='500';
        }

        });

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $no_transaksi
        ]);

    }

    public function update_barang_penyerahan_bansos($request){
        $no_transaksi='';
        $error='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error) {
        if($request->total>0){
            $transaksi_id=Formatter::decrypt0($request->transaksi_id);
            $transaksibarang=TransaksiBarang::where('transaksi_id',$transaksi_id)->get();
            $transaksi = Transaksi::find($transaksi_id);

            foreach($transaksibarang as $tb){
                BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->increment('stok',$tb->qty);
            }

            TransaksiBarang::where('transaksi_id',$transaksi_id)->delete();
            $transaksi->total=$request->total;
            $transaksi->updated_by=$request->session()->get('id');
            $transaksi->save();
            $no_transaksi=$transaksi->no_transaksi;

            $count=count($request->barang_id);
            for($i=0;$i<$count;$i++){
                $barang = new TransaksiBarang;
                $barang->barang_id = $request->barang_id[$i];
                $barang->transaksi_id = $transaksi_id;
                $barang->qty = $request->qty[$i];
                $harga=Formatter::RptoDb($request->harga[$i]);
                $barang->harga = $harga;
                $barang->sub_total = Formatter::RptoDb($request->sub_total[$i]);

                $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'");
                $cek=$q_stok->count();
                if($cek>0){
                    $q_stok->decrement('stok',$barang->qty);
                }else{
                    $barangstok = new BarangStok;
                    $barangstok->barang_id =$barang->barang_id;
                    $barangstok->sumber_logistik_id =$transaksi->sumber_logistik_id;
                    $barangstok->stok =0;
                    $barangstok->save();
                    $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->decrement('stok',$barang->qty);
                }

                $barang->save();
                $error='';


            }
        }else{
            $no_transaksi='';
            $error='500';
        }

        });

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $no_transaksi
        ]);

    }

    public function update_barang_barang_masuk($request){
        $no_transaksi='';
        $error='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error) {
        if($request->total>0){
            $transaksi_id=Formatter::decrypt0($request->transaksi_id);
            $transaksibarang=TransaksiBarang::where('transaksi_id',$transaksi_id)->get();
            $transaksi = Transaksi::find($transaksi_id);

            foreach($transaksibarang as $tb){
                BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->decrement('stok',$tb->qty);
            }

            TransaksiBarang::where('transaksi_id',$transaksi_id)->delete();
            $transaksi->total=$request->total;
            $transaksi->updated_by=$request->session()->get('id');
            $transaksi->save();
            $no_transaksi=$transaksi->no_transaksi;

            $count=count($request->barang_id);
            for($i=0;$i<$count;$i++){
                $barang = new TransaksiBarang;
                $barang->barang_id = $request->barang_id[$i];
                $barang->transaksi_id = $transaksi_id;
                $barang->qty = $request->qty[$i];
                $harga=Formatter::RptoDb($request->harga[$i]);
                $barang->harga = $harga;
                $barang->sub_total = Formatter::RptoDb($request->sub_total[$i]);

                $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'");
                $cek=$q_stok->count();
                if($cek>0){
                    $q_stok->increment('stok',$barang->qty);
                }else{
                    $barangstok = new BarangStok;
                    $barangstok->barang_id =$barang->barang_id;
                    $barangstok->sumber_logistik_id =$transaksi->sumber_logistik_id;
                    $barangstok->stok =0;
                    $barangstok->save();
                    $q_stok=BarangStok::whereRaw("barang_id='$barang->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->increment('stok',$barang->qty);
                }

                $barang->save();
                $error='';


            }
        }else{
            $no_transaksi='';
            $error='500';
        }

        });

        return response()->json([
            'text' => "Data sukses disimpan",
            'no_transaksi' => $no_transaksi
        ]);

    }



    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function detail($id)
    {
        $transaksi=Transaksi::
        leftJoin('sumber_logistiks','sumber_logistiks.id','=','transaksis.sumber_logistik_id')
        ->where('transaksis.no_transaksi',$id)
        ->select('transaksis.*','sumber_logistiks.sumber_logistik')->first();
        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
        $color=array("penyerahan-bansos"=>"success","barang-masuk"=>"warning","saldo-awal"=>"info","transfer-keluar"=>"danger");
        $d['icon']='pe-7s-note2';
        $d['title']='Detail <span class="text-danger font-weight-bold">Transaksi</span>';
        $d['sub_title']='No. '.$id;
        $d['jenis']=$transaksi->jenis;
        $d['jenis_show']='<span class="badge badge-'.$color[$transaksi->jenis].'">'.$jenis_transaksi[$transaksi->jenis].'</span><span class="ml-1 badge badge-warning">No.'.$id.'</span>';
        $d['transaksi']=$transaksi;
        if($transaksi->jenis=='transfer-keluar'){
            $d['from_gudang']='<span class="badge badge-primary">Kabupaten Gowa</span>';
            $d['to_gudang']='<span class="badge badge-primary">'.DB::table('gudangs')->where('id',$transaksi->gudang_tujuan_id)->first()->gudang.'</span>';
        }else{
            $d['from_gudang']='';
            $d['to_gudang']='';
        }
        $d['list_barang']=DB::table('transaksi_barangs')
        ->leftJoin('barangs','barangs.id','=','transaksi_barangs.barang_id')
        ->select('transaksi_barangs.*','barangs.kode','barangs.barang','barangs.satuan')->where('transaksi_id',$transaksi->id)->get();

        return view('a.transaksi.detail',$d);
    }

    public function set_barang($id)
    {
        $transaksi=Transaksi::
        leftJoin('sumber_logistiks','sumber_logistiks.id','=','transaksis.sumber_logistik_id')
        ->where('transaksis.no_transaksi',$id)
        ->select('transaksis.*','sumber_logistiks.sumber_logistik')->first();
        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
        $color=array("penyerahan-bansos"=>"success","barang-masuk"=>"warning","saldo-awal"=>"info","transfer-keluar"=>"danger");
        $d['icon']='pe-7s-note2';
        $d['title']='Atur <span class="text-danger font-weight-bold">Barang</span>';
        $d['sub_title']='No. '.$id;
        $d['jenis']=$transaksi->jenis;
        $d['jenis_show']='<span class="badge badge-'.$color[$transaksi->jenis].'">'.$jenis_transaksi[$transaksi->jenis].'</span><span class="ml-1 badge badge-warning">No.'.$id.'</span>';
        $d['transaksi']=$transaksi;
        $d['list_barang']=DB::table('transaksi_barangs')->where('transaksi_id',$transaksi->id)->get();
        $d['barangs']=DB::table('barangs')->get();
        if($transaksi->jenis=='transfer-keluar'){
            $d['from_gudang']='<span class="badge badge-primary">Kabupaten Gowa</span>';
            $d['to_gudang']='<span class="badge badge-primary">'.DB::table('gudangs')->where('id',$transaksi->gudang_tujuan_id)->first()->gudang.'</span>';
        }else{
            $d['from_gudang']='';
            $d['to_gudang']='';
        }
        if(!empty($transaksi->bencana_id)){
            $d['bencana']=DB::table('bencanas')
            ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
            ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
            ->leftJoin('desas','desas.id','=','bencanas.desa_id')
            ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
            ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
            ->whereRaw("bencanas.id='$transaksi->bencana_id'")->first();
        }else{
            $d['bencana']='';
        }

        return view('a.transaksi.set_barang',$d);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $id=Formatter::decrypt0($id);
        $jenis_transaksi=array("penyerahan-bansos"=>"Penyerahan Bansos","barang-masuk"=>"Barang Masuk","saldo-awal"=>"Saldo Awal","transfer-keluar"=>"Transfer Keluar");
        $transaksi=Transaksi::where('id', $id)->first();
        $d['icon']='pe-7s-plus';
        $d['title']='Edit <span class="text-danger font-weight-bold">'.$jenis_transaksi[$transaksi->jenis].'</span>';
        $d['sub_title']='Buat Transaksi';
        $d['jenis']=$transaksi->jenis;
        $d['jenis_show']=$jenis_transaksi[$transaksi->jenis];
        $d['sumber_logistik']=DB::table('sumber_logistiks')->get();
        $d['gudang']=DB::table('gudangs')->get();
        $d['q'] = $transaksi;
        $d['bencana']=DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
        ->whereRaw("bencanas.status IN ('2','4')")
        ->orderBy('bencanas.id','DESC')->get();
        return view('a.transaksi.edit',$d);
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        $id=Formatter::decrypt0($request->id);
        $transaksi = Transaksi::find($id);
        // $transaksi->sumber_logistik_id = $request->sumber_logistik_id;
        $transaksi->bencana_id = $request->bencana_id;
        $transaksi->gudang_tujuan_id = $request->gudang_tujuan_id;
        $transaksi->dasar = $request->dasar;
        $transaksi->tujuan = $request->tujuan;
        $transaksi->tanggal = $request->tanggal;
        $transaksi->no_bast = $request->no_bast;
        $transaksi->keterangan = $request->keterangan;
        $transaksi->penerima_nama = $request->penerima_nama;
        $transaksi->penerima_nip = $request->penerima_nip;
        $transaksi->penerima_jabatan = $request->penerima_jabatan;
        $transaksi->penerima_instansi = $request->penerima_instansi;
        $transaksi->penerima_alamat = $request->penerima_alamat;
        $transaksi->ekspedisi_nama = $request->ekspedisi_nama;
        $transaksi->ekspedisi_telpon = $request->ekspedisi_telpon;
        $transaksi->updated_by =  $request->session()->get('id');

        $transaksi->save();

        return response()->json([
            'text' => "Data sukses diupdate",
            'no_transaksi' => $transaksi->no_transaksi
        ]);

        $transaksi->save();
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $transaksi = Transaksi::find(Formatter::decrypt0($request->id));
        $transaksibarang=TransaksiBarang::where('transaksi_id',$transaksi->id)->get();
        if($request->jenis=='saldo-awal'){
            // foreach($transaksibarang as $tb){
            //     BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->update(['stok'=>0]);
            // }
        }elseif($request->jenis=='penyerahan-bansos'){
            foreach($transaksibarang as $tb){
                BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->increment('stok',$tb->qty);
            }
        }elseif($request->jenis=='transfer-keluar'){
            foreach($transaksibarang as $tb){
                BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->increment('stok',$tb->qty);
            }
        }elseif($request->jenis=='barang-masuk'){
            foreach($transaksibarang as $tb){
                BarangStok::whereRaw("barang_id='$tb->barang_id' AND sumber_logistik_id='$transaksi->sumber_logistik_id'")->decrement('stok',$tb->qty);
            }
        }


        TransaksiBarang::where('transaksi_id',$transaksi->id)->delete();
        $transaksi->delete();
    }
}
