<?php

namespace App\Http\Controllers\m;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BencanaInfrastruktur;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;


class BencanaInfrastrukturController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Data Infrastruktur';
        return view('a.bencanainfrastuktur.main',$d);
    }

    public function get_infrastuktur(Request $request)
    {
        $id=Formatter::decrypt0($request->x);
        if ($request->ajax()) {
            $data = BencanaInfrastruktur::where('bencana_id',$id)->orderBy('id','DESC')->get();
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
                        $status=array('m'=>'Meninggal','h'=>'Hilang','lb'=>'Luka Berat','lr'=>'Luka Ringan');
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
        $d['title']='Tambah Data Infrastruktur';
        return view('a.bencanainfrastuktur.create',$d);
    }

    public function get_data(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $q = BencanaInfrastruktur::where('id', $id)->first();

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
        $bencana_id= Formatter::decrypt0($request->bencana_id);
        $user_id=$request->session()->get('id');
        DB::table('bencana_infrastruktur_rumah')->where('bencana_id',$bencana_id)->delete();
        DB::table('bencana_infrastruktur_umum')->where('bencana_id',$bencana_id)->delete();
        DB::table('bencana_infrastruktur_sosial')->where('bencana_id',$bencana_id)->delete();

        DB::transaction(function ()  use($bencana_id,$user_id,$request){
            $main=BencanaInfrastruktur::where('bencana_id',$bencana_id);
            if($main->count()>0){
                $bencanainfrastuktur=BencanaInfrastruktur::where('bencana_id',$bencana_id)->firstOrFail();
                $bencanainfrastuktur->updated_by=$user_id;
            }else{
                $bencanainfrastuktur = new BencanaInfrastruktur;
                $bencanainfrastuktur->inserted_by=$user_id;
            }
            $bencanainfrastuktur->bencana_id =$bencana_id;
            $bencanainfrastuktur->taksiran_kerugian =$request->taksiran_kerugian;
            $bencanainfrastuktur->save();

            if(count($request->rumah)>0){
                foreach($request->rumah as $key=>$val){
                    if(!empty($val)){
                        DB::table('bencana_infrastruktur_rumah')->insert([
                            'bencana_id'=>$bencana_id,
                            'kondisi'=>$key,
                            'jumlah'=>$val,

                        ]);
                    }
                }
            }
            if(count($request->umum)>0){
                foreach($request->umum as $key=>$val){
                    if(!empty($val)){
                        DB::table('bencana_infrastruktur_umum')->insert([
                            'bencana_id'=>$bencana_id,
                            'infrastruktur_id'=>$key,
                            'jumlah'=>$val,

                        ]);
                    }
                }
            }
            if(count($request->sosial)>0){
                foreach($request->sosial as $key=>$val){
                    if(!empty($val)){
                        DB::table('bencana_infrastruktur_sosial')->insert([
                            'bencana_id'=>$bencana_id,
                            'infrastruktur_id'=>$key,
                            'jumlah'=>$val,

                        ]);
                    }
                }
            }
        });
        return response()->json([
            'text' => 'Data Sukses diupdate'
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
        $bencanainfrastuktur = BencanaInfrastruktur::find(Formatter::decrypt0($request->id));
        $bencanainfrastuktur->delete();
    }
}
