<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Desa;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Image;
use File;


class DesaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $kecamatan_id=Formatter::decrypt0($request->kecamatan);
        $kecamatan=DB::table('kecamatans')->where('id',$kecamatan_id)->first();
        $d['icon']='pe-7s-server';
        $d['title']='Kecamatan '.$kecamatan->nama;
        $d['sub_title']='Data Desa';
        $d['data']=$kecamatan;

        return view('a.daerah.desa',$d);
    }

    public function get_desa(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('desas')->where('kecamatan_id',$request->kecamatan)->orderBy('id','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nama', function($row){
                        $result = '<a href="#">'.$row->nama.' </a>';
                        return $result;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="#" class="btn-action edit"  data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                        <a href="'.route('teams.main').'?role=desa&param='.Formatter::encrypt0($row->id).'" class="btn-action btn-action-info "><i class="fa fa-list" aria-hidden="true"></i> Akun </a>
                        <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                    </center>';
                        return $btn;
                    })

                    ->rawColumns(['action','user_image','nama'])
                    ->make(true);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function get_data(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $q = Desa::where('id', $id)->first();
        return response()->json([
            'id' => Formatter::encrypt0($q->id),
            'nama' => $q->nama,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function create_id($kecamatan_id){
        $row=DB::table('desas')->where('kecamatan_id',$kecamatan_id)->count();
        if($row>0){
            $max_id=DB::table('desas')->selectRaw('MAX(RIGHT(id,3)) max_id')->where('kecamatan_id',$kecamatan_id)->first();
            $id=$kecamatan_id.str_pad(((int)$max_id->max_id+1), 3, '0', STR_PAD_LEFT);
        }else {
            $id=$kecamatan_id.'001';
        }
        return $id;
    }

    public function store(Request $request)
    {

        $kecamatan_id= $request->kecamatan_id;
        if ($request->param == 'add') {

            $desa = new Desa;
            $desa->id = $this->create_id($kecamatan_id);
            $text = 'Data sukses disave';
        } else {

            $desa = Desa::find(Formatter::decrypt0($request->id));
            $text = 'Data sukses diupdate';
        }
        $desa->kecamatan_id = $kecamatan_id;
        $desa->nama = $request->nama;
        $desa->save();

        return response()->json([
            'text' => $text
        ]);
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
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
        $desa = Desa::find(Formatter::decrypt0($request->id));
        $desa->delete();
    }
}
