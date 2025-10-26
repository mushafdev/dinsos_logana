<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Barang;
use App\Models\BarangStok;
use App\Models\SumberLogistik;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class BarangUpdateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-albums';
        $d['title']='Data Barang';
        return view('a.barang.main',$d);
    }

    public function get_barangupdate(Request $request)
    {
        $f_kategori=$request->x;
        if ($request->ajax()) {
            $data = Barang::
            join('kategori_barangs','kategori_barangs.id','=','barangs.kategori_barang_id')
            ->join('jenis_barangs','jenis_barangs.id','=','barangs.jenis_barang_id')
            ->select('barangs.*','kategori_barangs.kategori_barang','jenis_barangs.jenis_barang')->orderBy('id','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="#" class="btn-action edit"  data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                                    <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                    </center>';
                        return $btn;
                    })
                    ->addColumn('harga', function($row){
                        return Formatter::toRp($row->harga);
                    })


                    ->rawColumns(['action'])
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $no_transaksi='';
        $error='';
        $text='';

        DB::transaction(function() use ($request,&$no_transaksi,&$error,&$text) {
            if ($request->param == 'add') {
                $rules = [
                    'kode'=>'required|unique:barangs|max:50'
                ];

                $messages = [
                    // 'username.required' => 'Username is empty',
                ];

                request()->validate($rules,$messages);

                $barang = new Barang;
                $barang->inserted_by =  $request->session()->get('id');
                $barang->kode = $request->kode;
                $text = 'Data sukses disave';
            } else {
                $barang = Barang::find(Formatter::decrypt0($request->id));
                $barang->updated_by =  $request->session()->get('id');
                $text = 'Data sukses diupdate';
            }

            $barang->kategori_barang_id = $request->kategori_barang_id;
            $barang->jenis_barang_id = $request->jenis_barang_id;
            $barang->barang = $request->barang;
            $barang->satuan = $request->satuan;
            $barang->harga = $request->harga;
            $barang->by_user =  $request->session()->get('id');

            $barang->save();

            $sumber_logistik=SumberLogistik::get();
            foreach($sumber_logistik as $g){
                $cek=BarangStok::whereRaw("barang_id='$barang->id' AND sumber_logistik_id='$g->id'")->count();
                if($cek<=0){
                    $barangstok= new BarangStok;
                    $barangstok->barang_id=$barang->id;
                    $barangstok->sumber_logistik_id=$g->id;
                    $barangstok->stok=0;
                    $barangstok->save();
                }
            }

        });

        return response()->json([
            'text' => $text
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
        $barang = Barang::find(Formatter::decrypt0($request->id));
        $barang->delete();
    }
}
