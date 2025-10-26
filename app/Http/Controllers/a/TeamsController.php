<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Image;
use File;
use App\Exports\TeamExport;
use App\Exports\TeamNewExport;
use Maatwebsite\Excel\Facades\Excel;


class TeamsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $role=$request->role;
        $param=Formatter::decrypt0($request->param);
        $data='';
        if($role=='admin'){
            $sub_title='Admin Pusat';
            $back_url='#';

        }else if($role=='kecamatan'){
            $data=DB::table('kecamatans')->where('id',$param)->first();
            $sub_title=$data->nama;
            $back_url=route('admin.kecamatan.main');

        }else if($role=='desa'){
            $data=DB::table('desas')->where('id',$param)->first();
            $sub_title=$data->nama;
            $back_url=route('admin.desa.main').'?kecamatan='.Formatter::encrypt0($data->kecamatan_id);

        }
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Daftar Operator';
        $d['sub_title']=$sub_title;
        $d['title']='Akun Operator '.ucfirst($role);
        $d['role']=$role;
        $d['param']=$param;
        $d['back_url']=$back_url;
        $d['data']=$data;
        return view('a.teams.main',$d);
    }

    public function new_list()
    {
        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Pendaftaran Operator Baru';
        return view('a.teams.new',$d);
    }

    public function get_teams(Request $request)
    {
        if ($request->ajax()) {
            $kabupaten_id=$request->session()->get('kabupaten_id');
            $kecamatan_id=$request->session()->get('kecamatan_id');
            $role_session=$request->session()->get('role');
            $where="";
            $role=$request->role;
            $param=Formatter::decrypt0($request->param);
            if(!empty($param)){
                if($role=='kecamatan'){
                    $where.=" AND teams.kecamatan_id='$param' AND teams.role='kecamatan'";

                }else if($role=='desa'){
                    $where.=" AND teams.desa_id='$param' AND teams.role='desa'";

                }
            }
            $data = DB::table('teams')->whereRaw("teams.id<>'' $where")->orderBy('created_at','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row) use ($role,$param){
                        $btn = '<center>
                        <a href="'.route('teams.edit',Formatter::encrypt0($row->id)).'?role='.$role.'&param='.Formatter::encrypt0($param).'" class="btn-action edit"><i class="fa fa-edit" aria-hidden="true"></i> Edit </a>
                                                    <a href="#" class="btn-action btn-action-warning account" data-id="'.Formatter::encrypt0($row->id).'" data-toggle="modal" data-target="#modal-account"><i class="fa fa-key" aria-hidden="true"></i> Akun </a>
                                                    <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                    </center>';
                        return $btn;
                    })

                    ->addColumn('status', function($row){
                        if($row->aktif=='Y'){
                            $status='<span class="badge badge-success">Aktif</span>';
                        }else{
                            $status='<span class="badge badge-danger">Tidak Aktif</span>';
                        }
                        return $status;
                    })

                    ->addColumn('user_photo', function($row){
                        if (!empty($row->photo)){
                            $photo= '<img src="'.url('storage/images/teams_small/'.$row->photo).'" class="photo-table"></img>';
                        }else{
                            $photo= '<div class="photo-table"><i class="fa fa-user"></i></div>';
                        }
                        return $photo;
                    })

                    ->rawColumns(['action','status','user_photo','pengurus','jabatan'])
                    ->make(true);
        }
    }

    public function get_new_list(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('teams')->whereRaw("status_verifikasi='N' AND no_anggota1 is NULL")->orderBy('status_verifikasi','ASC')->orderBy('created_at','DESC')->get();
            // $data = DB::table('teams')->orderBy('status_verifikasi','ASC')->orderBy('created_at','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        if($row->status_verifikasi=='Y'){
                            $btn = '<center>
                            <a href="'.route('teams.edit',Formatter::encrypt0($row->id)).'?x=anggota-baru" class="btn-action edit"><i class="fa fa-edit" aria-hidden="true"></i> Detail </a>
                                                        </center>';
                        }else{
                            $btn = '<center>
                            <a href="'.route('teams.edit',Formatter::encrypt0($row->id)).'?x=anggota-baru" class="btn-action edit"><i class="fa fa-edit" aria-hidden="true"></i> Detail </a>
                                                        <a href="#" class="btn-action btn-action-warning account" data-id="'.Formatter::encrypt0($row->id).'" data-toggle="modal" data-target="#modal-account"><i class="fa fa-key" aria-hidden="true"></i> Akun </a>
                                                        <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                        </center>';
                        }

                        return $btn;
                    })
                    ->addColumn('pengurus', function($row){
                        if($row->pengurus=='y'){
                            $pengurus='<span class="badge badge-success">Pengurus</span>';
                        }else{
                            $pengurus='-';
                        }
                        return $pengurus;
                    })
                    ->addColumn('status_verifikasi', function($row){
                        if($row->status_verifikasi=='Y'){
                            $status_verifikasi='<span class="badge badge-success p-1"><i class="metismenu-icon pe-7s-check" style="font-size: 16pt;"></i></span>';
                        }else{
                            $status_verifikasi='<span class="badge badge-danger p-1"><i class="metismenu-icon pe-7s-close-circle" style="font-size: 16pt;"></i></span>';
                        }
                        return $status_verifikasi;
                    })
                    ->addColumn('jabatan', function($row){
                        if($row->pengurus=='y'){
                            $jabatan='<span class="badge badge-warning">'.$row->jabatan.'</span>';
                        }else{
                            $jabatan='-';
                        }
                        return $jabatan;
                    })
                    ->addColumn('no_anggota', function($row){
                        $no_anggota=$row->no_anggota1.' - '.$row->no_anggota2;
                        return $no_anggota;
                    })
                    ->addColumn('created_at', function($row){
                        $result=Formatter::datetime($row->created_at);
                        return $result;
                    })
                    ->addColumn('user_photo', function($row){
                        if (!empty($row->photo)){
                            $photo= '<img src="'.url('storage/images/teams_small/'.$row->photo).'" class="photo-table"></img>';
                        }else{
                            $photo= '<div class="photo-table"><i class="fa fa-user"></i></div>';
                        }
                        return $photo;
                    })

                    ->rawColumns(['action','status','user_photo','pengurus','jabatan','status_verifikasi'])
                    ->make(true);
        }
    }


    public function apiTotOperator(Request $request)
    {

        $pro=DB::table('teams')->whereRaw("SUBSTRING(no_anggota2,3,1)='1'")->count();
        $biasa=DB::table('teams')->whereRaw("SUBSTRING(no_anggota2,3,1)='2'")->count();
        // $total=DB::table('teams')->whereRaw("no_anggota2<>''")->count();
        $total=$pro+$biasa;
        return response()->json([
            'total' => $total,
            'biasa' => $biasa,
            'pro' => $pro,
        ]);
    }

     /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $param=Formatter::decrypt0($request->param);
        $role=$request->role;
        $data='';
        $sub_title='';
        $d['icon']='pe-7s-plus';
        if($role=='kecamatan'){
            $data=DB::table('kecamatans')->where('id',$param)->first();
            $opd_id='';
            $kecamatan_id=$data->id;
            $desa_id='';
            $sub_title=$data->nama;
        }else if($role=='desa'){
            $data=DB::table('desas')->where('id',$param)->first();
            $opd_id='';
            $kecamatan_id=$data->kecamatan_id;
            $desa_id=$data->id;
            $sub_title=$data->nama;
        }else{
            $opd_id='';
            $kecamatan_id='';
            $desa_id='';

            $sub_title='';
        }
        $d['role']=$role;
        $d['data']=$data;
        $d['param']=$param;
        $d['opd_id']=$opd_id;
        $d['kecamatan_id']=$kecamatan_id;
        $d['desa_id']=$desa_id;
        $d['title']='Tambah Akun Operator '.ucfirst($role);
        $d['sub_title']=$sub_title;
        return view('a.teams.create',$d);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $rules = [
            'username'=>'required|unique:teams|max:50'
        ];

        $messages = [
            // 'username.required' => 'Username is empty',
        ];

        request()->validate($rules,$messages);

        $teams = new Teams;
        if(!empty($request->userfile)){
            $this->validate($request, [
                'userfile' => 'image|mimes:jpeg,png,jpg',
            ]);
            $image = $request->userfile;
            $imageName = time().'.'.$image->extension();

            $img = Image::make($image->path());

            $destinationPath = public_path('storage/images/teams_middle');
            $img->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath.'/'.$imageName);

            $destinationPath = public_path('storage/images/teams_small');
            $img->resize(120, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath.'/'.$imageName);

            $destinationPath = public_path('storage/images/teams');

            $image->move($destinationPath, $imageName);
            $teams->photo = $imageName;

        }


        $teams->nama = $request->nama;
        $teams->jabatan = $request->jabatan;
        $teams->email = $request->email;
        $teams->alamat = $request->alamat;
        $teams->telephone = $request->telephone;
        $teams->tempat_lahir = $request->tempat_lahir;
        $teams->tanggal_lahir = $request->tanggal_lahir;
        $teams->no_ktp = $request->no_ktp;

        $teams->kecamatan_id = $request->kecamatan_id;
        $teams->desa_id = $request->desa_id;

        $teams->aktif = 'Y';
        $teams->role = $request->role;
        $teams->username = $request->username;
        $teams->remember_token=Str::random(14);
        $teams->password = bcrypt($request->password);
        $teams->by_user =  $request->session()->get('id');
        $teams->inserted_by =  $request->session()->get('id');

        $teams->save();

        return response()->json([
            'id' => Formatter::encrypt0($teams->id),
            'text' => 'Input Success'
        ]);
    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id, Request $request)
    {
        $id=Formatter::decrypt0($id);
        $param=Formatter::decrypt0($request->param);
        $role=$request->role;
        $data='';
        $sub_title='';
        if($role=='kecamatan'){
            $data=DB::table('kecamatans')->where('id',$param)->first();
            $sub_title=$data->nama;
        }else if($role=='desa'){
            $data=DB::table('desas')->where('id',$param)->first();
            $sub_title=$data->nama;
        }else{
            $sub_title='';
        }
        $d['sub_title']=$sub_title;
        $d['icon']='pe-7s-note';
        $d['title']='Edit Akun Operator '.ucfirst($request->role);
        $d['role']=$request->role;
        $d['param']=$param;
        $d['data']=$data;
        $d['q'] = Teams::where('id', $id)->first();
        return view('a.teams.edit',$d);
    }

    public function get_account(Request $request)
    {
        $id=Formatter::decrypt0($request->id);
        $q = Teams::where('id', $id)->first();
        return response()->json([
            'id_team' => $q->id,
            'username' => $q->username
        ]);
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
        $teams = Teams::find($id);

        if(!empty($request->userfile)){
            $this->validate($request, [
                'userfile' => 'image|mimes:jpeg,png,jpg',
            ]);
            $image = $request->userfile;
            $imageName = time().'.'.$image->extension();

            $img = Image::make($image->path());

            $destinationPath = public_path('storage/images/teams_middle');
            $img->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath.'/'.$imageName);

            $destinationPath = public_path('storage/images/teams_small');
            $img->resize(120, null, function ($constraint) {
                $constraint->aspectRatio();
            })->save($destinationPath.'/'.$imageName);

            $destinationPath = public_path('storage/images/teams');

            $image->move($destinationPath, $imageName);
            $teams->photo = $imageName;

        }


        $teams->nama = $request->nama;
        $teams->jabatan = $request->jabatan;
        $teams->email = $request->email;
        $teams->alamat = $request->alamat;
        $teams->telephone = $request->telephone;
        $teams->tempat_lahir = $request->tempat_lahir;
        $teams->tanggal_lahir = $request->tanggal_lahir;
        $teams->no_ktp = $request->no_ktp;

        $teams->kecamatan_id = $request->kecamatan_id;
        $teams->desa_id = $request->desa_id;

        $teams->role = $request->role;
        $teams->aktif = $request->aktif;
        $teams->by_user =  $request->session()->get('id');
        $teams->updated_by =  $request->session()->get('id');

        $teams->save();

        return response()->json([
            'id' => Formatter::encrypt0($teams->id),
            'text' => 'Update Success'
        ]);
    }

    public function update_catatan(Request $request)
    {

        $level=$request->session()->get('level');

        $id=Formatter::decrypt0($request->id);
        $teams = Teams::find($id);

        $teams->catatan_pendaftar = $request->catatan;
        $teams->status_verifikasi = $request->status_verifikasi;
        $teams->by_user =  $request->session()->get('id');

        $teams->save();
    }

    public function update_account(Request $request)
    {

        $id=$request->id_team_a;
        $teams = Teams::find($id);
        if(!empty($request->username)){
            $rules = [
                'username'=>'required|unique:teams|max:50'
            ];

            $messages = [
                // 'no_anggota1.required' => 'Teamname is empty',
            ];

            request()->validate($rules,$messages);

            $teams->username = $request->username;
        }
        $teams->password = bcrypt($request->password2);
        $teams->by_user =  $request->session()->get('id');
        $teams->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $teams = Teams::find(Formatter::decrypt0(($request->id)));
        $teams->delete();
    }

    public function destroy_pendidikan(Request $request)
    {
        $id=Formatter::decrypt0($request->id);
        $q = DB::table('teams_pendidikan')->where('id', $id)->first();
        File::delete([
            public_path('storage/files/pendidikan/'.$q->file)
        ]);
        DB::table('teams_pendidikan')->where('id', $id)->delete();
    }

    public function export_excel()
	{
		return Excel::download(new TeamExport, 'Operator-'.date('Y-m-d H:i:s').'.xlsx');
	}
    public function export_excel_new()
	{
		return Excel::download(new TeamNewExport, 'Pendaftaran-Operator-'.date('Y-m-d H:i:s').'.xlsx');
	}

}
