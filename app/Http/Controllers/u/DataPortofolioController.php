<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class DataPortofolioController extends Controller
{
    public function index(Request $request){
        $d['icon']='pe-7s-album';
        $d['id']='';
        $d['title']='Portofolio';
       return view('u.portofolio.main',$d);
    }

}
