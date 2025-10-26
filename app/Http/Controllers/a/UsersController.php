<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Users;
use DataTables;
use Formatter;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;


class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $d['icon']='pe-7s-users';
        $d['title']='Users';
        $d['data']=Users::all();
        return view('a.users.main',$d);
    }

    public function get_users(Request $request)
    {
        if ($request->ajax()) {
            $data = Users::latest()->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="'.route('users.edit',Formatter::encrypt0($row->id)).'" class="btn-action edit"><i class="fa fa-edit" aria-hidden="true"></i> Edit </a>
                                                    <a href="#" class="btn-action btn-action-warning account" data-id="'.Formatter::encrypt0($row->id).'" data-toggle="modal" data-target="#modal-account"><i class="fa fa-key" aria-hidden="true"></i> Akun </a>
                                                    <span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>
                                                    </center>';
                        return $btn;
                    })
                    ->addColumn('level', function($row){
                        $d_level=array('a' =>'Administrator' ,'p'=>'Petugas');
                        return '<span class="badge badge-info">'.$d_level[$row->role].'</span>';
                    })
                    ->addColumn('status', function($row){
                        if($row->active=='Y'){
                            $status='<span class="badge badge-success">Aktif</span>';
                        }else{
                            $status='<span class="badge badge-danger">Tidak Aktif</span>';
                        }
                        return $status;
                    })
                    ->addColumn('user_photo', function($row){
                        if (!empty($row->photo)){
                            $photo= '<img src="'.url('storage/images/users/'.$row->photo).'" class="photo-table"></img>';
                        }else{
                            $photo= '<div class="photo-table"><i class="fa fa-user"></i></div>';
                        }
                        return $photo;
                    })

                    ->rawColumns(['action','status','user_photo','level'])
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
        $d['title']='Tambah User';
        return view('a.users.create',$d);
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
            'username'=>'required|unique:users|max:50'
        ];

        $messages = [
            // 'username.required' => 'Username is empty',
        ];

        request()->validate($rules,$messages);

        $users = new Users;
        if(!empty($request->userfile)){
            $imageName = time().'.'.$request->userfile->extension();
            $request->userfile->move(public_path('storage/images/users'), $imageName);
            $users->photo = $imageName;
        }

        $users->name = $request->name;
        $users->email = $request->email;
        $users->address = $request->address;
        $users->contact = $request->contact;
        $users->active = $request->active;
        $users->role = $request->level;
        $users->level = 'a';
        $users->username = $request->username;
        $users->remember_token=Str::random(14);
        $users->password = bcrypt($request->username);
        $users->by_user =  $request->session()->get('id');

        $users->save();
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
    public function edit($id)
    {
        $id=Formatter::decrypt0($id);
        $d['icon']='pe-7s-note';
        $d['title']='Edit User';
        $d['q'] = Users::where('id', $id)->first();
        return view('a.users.edit',$d);
    }

    public function get_account(Request $request)
    {
        $id=Formatter::decrypt0($request->id);
        $q = Users::where('id', $id)->first();
        return response()->json([
            'id_user' => Formatter::encrypt0($q->id),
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
        $users = Users::find($id);
        if(!empty($request->userfile)){
            $imageName = time().'.'.$request->userfile->extension();
            $request->userfile->move(public_path('storage/images/users'), $imageName);
            $users->photo = $imageName;
        }

        $users->name = $request->name;
        $users->email = $request->email;
        $users->address = $request->address;
        $users->contact = $request->contact;
        $users->role = $request->level;
        $users->level = 'a';
        $users->active = $request->active;
        $users->by_user =  $request->session()->get('id');

        $users->save();
    }

    public function update_account(Request $request)
    {


        $id=Formatter::decrypt0($request->id_user_a);
        $users = Users::find($id);
        if(!empty($request->username)){
            $rules = [
                'username'=>'required|unique:users|max:50'
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];

            request()->validate($rules,$messages);

            $users->username = $request->username;
        }
        $users->password = bcrypt($request->password2);
        $users->by_user =  $request->session()->get('id');
        $users->save();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $users = Users::find(Formatter::decrypt0($request->id));
        $users->delete();
    }
}
