<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class DataKeprofesianController extends Controller
{
    public function index(Request $request){
        $d['icon']='pe-7s-star';
        $d['id']='';
        $d['title']='Keprofesian';
       return view('u.keprofesian.main',$d);
    }

}
