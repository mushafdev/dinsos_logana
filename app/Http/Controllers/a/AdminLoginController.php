<?php

namespace App\Http\Controllers\a;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLoginController extends Controller
{

    public function index()
    {
        return view('a.admin_login');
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

            if (Auth::guard('user')->attempt(array('username' => $request->username, 'password' => $request->password, 'active' => 'Y'))) {
                $user=Auth::guard('user')->user();
                $request->session()->put('name',$user->name);
                $request->session()->put('id',$user->id);
                $request->session()->put('level',$user->level);
                $request->session()->put('role',$user->role);
                $request->session()->put('photo',$user->photo);
                    if($user->level=='a'){
                        return redirect()->intended('dashboard');
                    }
                    return redirect()->intended('/');
            }

            return redirect()->intended('admin_login')->with('error','Username and Password is not valid');
    }

    public function logout(Request $request){
        $request->session()->flush();
        Auth::logout();
        return redirect('admin_login');
    }
}
