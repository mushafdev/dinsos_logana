<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Satuan;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;


class SatuanUpdateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Satuan Barang';
        return view('a.satuan.main',$d);
    }

    public function get_satuanupdate(Request $request)
    {
        $f_kategori=$request->x;
        if ($request->ajax()) {
            $data = Satuan::orderBy('id','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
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
        $d['title']='Tambah Satuan';
        return view('a.satuan.create',$d);
    }

    public function get_data(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $q = Satuan::where('id', $id)->first();

        return response()->json([
            'id' => Formatter::encrypt0($q->id),
            'satuan' => $q->satuan,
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

            $satuan = new Satuan;
            $satuan->inserted_by =  $request->session()->get('id');
            $text = 'Data sukses disave';
        } else {
            $satuan = Satuan::find(Formatter::decrypt0($request->id));
            $satuan->updated_by =  $request->session()->get('id');
            $text = 'Data sukses diupdate';
        }

        $satuan->satuan = $request->satuan;
        $satuan->by_user =  $request->session()->get('id');

        $satuan->save();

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
        $satuan = Satuan::find(Formatter::decrypt0($request->id));
        $satuan->delete();
    }
}
