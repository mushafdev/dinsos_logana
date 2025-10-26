<?php

namespace App\Http\Controllers\m;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BencanaKorban;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;


class BencanaKorbanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Data Korban';
        return view('a.bencanakorban.main',$d);
    }

    public function get_korban(Request $request)
    {
        $id=Formatter::decrypt0($request->x);
        if ($request->ajax()) {
            $data = BencanaKorban::where('bencana_id',$id)->orderBy('id','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('kelompok_rentan', function($row){
                        $result='';
                        $kelompok=array('d'=>'Disabilitas','l'=>'Lansia','ih'=>'Ibu Hamil');
                        if(!empty($row->kelompok_rentan)){
                            $result=$kelompok[$row->kelompok_rentan];
                        }
                        return $result;
                    })
                    ->addColumn('status', function($row){
                        $result='';
                        $status=array('m'=>'Meninggal','h'=>'Hilang','lb'=>'Luka Berat','lr'=>'Luka Ringan','ms'=>'Mengungsi');
                        if(!empty($row->status)){
                            $result=$status[$row->status];
                        }
                        return $result;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="#" class="btn-action edit"  data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                                                    <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                    </center>';
                        return $btn;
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
        $d['title']='Tambah Data Korban';
        return view('a.bencanakorban.create',$d);
    }

    public function get_data(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $q = BencanaKorban::where('id', $id)->first();

        return response()->json([
            'id' => Formatter::encrypt0($q->id),
            'result' => $q,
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

        if ($request->param == 'add') {

            $bencanakorban = new BencanaKorban;
            $text = 'Data sukses disave';
            $bencanakorban->inserted_by =  $request->session()->get('id');
        } else {
            $bencanakorban = BencanaKorban::find(Formatter::decrypt0($request->id));
            $bencanakorban->updated_by =  $request->session()->get('id');
            $text = 'Data sukses diupdate';

        }

        $bencanakorban->bencana_id = Formatter::decrypt0($request->bencana_id);
        $bencanakorban->nama = $request->nama;
        $bencanakorban->kk_ak = $request->kk_ak;
        $bencanakorban->jenis_kelamin = $request->jenis_kelamin;
        $bencanakorban->usia = $request->usia;
        $bencanakorban->pendidikan = $request->pendidikan;
        $bencanakorban->kelompok_rentan = $request->kelompok_rentan;
        $bencanakorban->alamat = $request->alamat;
        $bencanakorban->status = $request->status;

        $bencanakorban->save();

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
        $bencanakorban = BencanaKorban::find(Formatter::decrypt0($request->id));
        $bencanakorban->delete();
    }
}
