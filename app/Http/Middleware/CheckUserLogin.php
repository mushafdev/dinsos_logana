<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserLogin
{

    public function handle(Request $request, Closure $next,$role,$guard = null)
    {

        if (!Auth::guard($guard)->check()) {

            if($guard == "user"){
                return redirect('admin_logout');
            } else {
                return redirect('logout');
            }

        }

        $user=Auth::guard($guard)->user();
        if($guard == "user"){
            if($user->level=='a'  && $role='a' && $user->active==='Y'){
                return $next($request);
            }
        } else {
            if($role=='x' && $user->aktif==='Y'){
                return $next($request);
            }
        }


        if($guard == "user"){
        return redirect('admin_login')->with('error','Permission Danied');
        } else {
        return redirect('login')->with('error','Permission Danied');
        }

    }
}
