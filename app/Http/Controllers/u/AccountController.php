<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class AccountController extends Controller
{
    public function index(Request $request){
        $pelapor_id=$request->session()->get('id');
        $d['icon']='pe-7s-user';
        $d['title']=$request->session()->get('name');
        $d['menunggu']=DB::table('bencanas')->whereRaw("status='1' AND pelapor_id='$pelapor_id'")->count();
        $d['belum_dikirim']=DB::table('bencanas')->whereRaw("status='0' AND pelapor_id='$pelapor_id'")->count();
        $d['diproses']=DB::table('bencanas')->whereRaw("status='2' AND pelapor_id='$pelapor_id'")->count();
        $d['ditolak']=DB::table('bencanas')->whereRaw("status='3' AND pelapor_id='$pelapor_id'")->count();
        return view('u.dashboard',$d);
    }

    public function data_pribadi($id)
    {
        $id=Formatter::decrypt0($id);
        $d['icon']='pe-7s-user';
        $d['title']='Data Pribadi';
        $d['regencies']=DB::table('regencies')->select("name")->whereRaw("province_id='73'")->orderBy('name','ASC')->get();
        $d['q'] = Teams::where('id', $id)->first();
        return view('u.account.data_pribadi',$d);
    }

    public function view(Request $request)
    {
        $id=$request->session()->get('id');
        $d['icon']='pe-7s-user';
        $d['title']='Account';
        $d['q'] = Teams::where('id', $id)->first();
        return view('u.account.edit',$d);
    }

    public function update(Request $request)
    {

        $id=Formatter::decrypt0($request->id);
        $teams = Teams::find($id);

        if(!empty($request->username)){
            $rules = [
                'username'=>'required|unique:teams|max:50'
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];


            request()->validate($rules,$messages);
            $teams->username = $request->username;
        }

        if(!empty($request->password1)){
            $rules = [
                'password'=>'required|max:50'
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];
            request()->validate($rules,$messages);
            $teams->password = bcrypt($request->password);
        }


        if(!empty($request->userfile)){
            $this->validate($request, [
                'userfile' => 'image|mimes:jpeg,png,jpg',
            ]);


            Formatter::deleteImageFile('teams',$teams->photo);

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




        $teams->nama = $request->name;
        $teams->email = $request->email;
        $teams->alamat = $request->address;
        $teams->telephone = $request->contact;
        $teams->by_user =  $request->session()->get('id');

        $teams->save();
    }
}
