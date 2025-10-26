<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kecamatan;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Image;
use File;


class KecamatanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Kecamatan';

        return view('a.daerah.kecamatan',$d);
    }

    public function get_kecamatan(Request $request)
    {

        $regency_id=Formatter::identity()['regency_id'];
        if ($request->ajax()) {
            $data = DB::table('kecamatans')->where('kabupaten_id',$regency_id)->orderBy('id','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('nama', function($row){
                        $result = '<a href="'.route('admin.desa.main').'?kecamatan='.Formatter::encrypt0($row->id).'">'.$row->nama.' </a>';
                        return $result;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="#" class="btn-action edit"  data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal"><i class="fa fa-edit" aria-hidden="true"></i> Edit</a>
                        <a href="'.route('teams.main').'?role=kecamatan&param='.Formatter::encrypt0($row->id).'" class="btn-action btn-action-info "><i class="fa fa-list" aria-hidden="true"></i> Akun </a>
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
        $q = Kecamatan::where('id', $id)->first();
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

    public function create_id(){

        $regency_id=Formatter::identity()['regency_id'];
        $row=DB::table('kecamatans')->where('kabupaten_id',$regency_id)->count();
        if($row>0){
            $max_id=DB::table('kecamatans')->selectRaw('MAX(RIGHT(id,3)) max_id')->where('kabupaten_id',$regency_id)->first();
            $id=$regency_id.str_pad(((int)$max_id->max_id+1), 3, '0', STR_PAD_LEFT);
        }else {
            $id=$regency_id.'001';
        }
        return $id;
    }

    public function store(Request $request)
    {

        $regency_id=Formatter::identity()['regency_id'];

        if ($request->param == 'add') {

            $kecamatan = new Kecamatan;
            $kecamatan->id = $this->create_id();
            $text = 'Data sukses disave';
        } else {

            $kecamatan = Kecamatan::find(Formatter::decrypt0($request->id));
            $text = 'Data sukses diupdate';
        }
        $kecamatan->kabupaten_id = $regency_id;
        $kecamatan->nama = $request->nama;
        $kecamatan->save();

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
        $kecamatan = Kecamatan::find(Formatter::decrypt0($request->id));
        $kecamatan->delete();
    }
}
