<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Teams;
use Formatter;
use App\Jobs\RegistrasiJob;
use App\Mail\RegistrasiMail;
use App\Mail\LupaAkunMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class LoginController extends Controller
{

    public function index()
    {
        return view('u.login');
    }

    public function registrasi()
    {
        return view('u.registrasi');
    }

    public function lupa_akun()
    {
        return view('u.lupa_akun');
    }

    public function form_update_akun(Request $request)
    {
        $time=base64_decode(Formatter::decrypt0($request->x));
        $start_date=Carbon::create($time);
        $end_date=Carbon::create(date('Y-m-d H:i:s'));
        $hour=(int)$end_date->diffInHours($start_date);
        $id=Formatter::decrypt0($request->a);
        $data=Teams::where('id',$id);
        $team=$data->first();
        if($data->count()>0){
            if($hour>=1){
                $status='expired';

            }else{
                $status='';
            }
            return view('u.form_update_akun',compact('team','time','status'));
        }else{
            return redirect()->intended('/');
        }
    }

    public function respone(Request $request)
    {
        $page=$request->page;
        $id=Formatter::decrypt0($request->id);
        $data=Teams::where('id',$id);
        $respone=$page;
        $team=$data->first();
        if($data->count()>0){
            return view('u.reg_respone',compact('team','respone'));
        }else{
            return redirect()->intended('/');
        }



    }

    public function authenticate(Request $request){

            $rules = [
                'username'=>'required|min:5|max:50',
                'password'=>'required|max:50',
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];

            request()->validate($rules,$messages);
            $fieldType = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            if (Auth::guard('team')->attempt(array($fieldType => $request->username, 'password' => $request->password, 'aktif' => 'Y'))) {
                $user=Auth::guard('team')->user();
                $request->session()->put('name',$user->nama);
                $request->session()->put('level','teams');
                $request->session()->put('role',$user->role);
                $request->session()->put('kecamatan_id',$user->kecamatan_id);
                $request->session()->put('desa_id',$user->desa_id);
                $request->session()->put('pengurus',$user->pengurus);
                $request->session()->put('jabatan',$user->jabatan);
                $request->session()->put('uuid',$user->uuid);
                $request->session()->put('id',$user->id);
                    return redirect()->intended('account/'.Formatter::encrypt0($user->id));
            }

            return redirect()->intended('login')->with('error','Username and Password is not valid');
    }

    public function registrasi_store(Request $request){

            $rules = [
                'nama'=>'required|min:5|max:50',
                'kontak'=>'required|min:5|max:20',
                'username'=>'required|min:6|unique:teams|max:30',
                'email'=>'required|email|unique:teams|max:50',
                'password'=>'required|confirmed|min:6',
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];

            request()->validate($rules,$messages);


            $team = new Teams;

            $team->nama = $request->nama;
            $team->email = $request->email;
            $team->username = $request->username;
            $team->telephone = $request->kontak;
            $team->active = 'N';
            $team->password = bcrypt($request->password);
            $team->save();
            $id=Formatter::encrypt0($team->id);

            $metaEmail = [
                'judul' => 'Aktivasi Akun '.Formatter::identity()['title'],
                'nama' => $request->nama,
                'id' => $id,
            ];
            Mail::to($request->email)->send(new RegistrasiMail($metaEmail));

            // check for failures
            if (Mail::failures()) {
                Teams::where('id',$team->id)->delete();
                return redirect()->intended('registrasi')->with('error','Email aktivasi akun gagal terkirim');
                // return response showing failed emails
            }

            return redirect()->intended('registrasi/respone?page=respone_registrasi&id='.$id);

    }

    public function update_akun(Request $request){

            $rules = [
                'password'=>'required|confirmed|min:6',
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];

            request()->validate($rules,$messages);

            $id=base64_decode(Formatter::decrypt0($request->param));
            $team = Teams::find($id);

            $team->password = bcrypt($request->password);
            $team->save();

            return redirect()->intended('registrasi/respone?page=respone_update_akun&id='.Formatter::encrypt0($id));

    }

    public function kirim_link(Request $request){

            $rules = [
                'email'=>'required|email|exists:teams|max:50',
            ];

            $messages = [
                // 'username.required' => 'Username is empty',
            ];

            request()->validate($rules,$messages);

            Teams::where('email',$request->email)->update([
                'time_update_akun'=> date('Y-m-d H:i:s')
            ]);

            $team=Teams::where('email',$request->email)->first();




            $metaEmail = [
                'judul' => 'Update Akun '.Formatter::identity()['title'],
                'nama' => $team->nama,
                'id' => Formatter::encrypt0($team->id),
                'time' => Formatter::encrypt0(base64_encode($team->time_update_akun))
            ];
            Mail::to($request->email)->send(new LupaAkunMail($metaEmail));

            return redirect()->intended('registrasi/respone?page=lupa_password&id='.Formatter::encrypt0($team->id).'&x='.Formatter::encrypt0(base64_encode($team->time_update_akun)).'');

    }

    public function aktivasi($id){

             $id_user=Formatter::decrypt0($id);
            $team=Teams::find($id_user);
            $team->active = 'Y';
            $team->save();

            return redirect()->intended('registrasi/respone?page=respone_aktivasi&id='.$id);

    }

    public function logout(Request $request){
        $request->session()->flush();
        Auth::logout();
        return redirect('login');
    }
}
