<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class DataPkbController extends Controller
{
    public function index(Request $request){
        $d['icon']='pe-7s-ribbon';
        $d['id']='';
        $d['title']='PKB';
       return view('u.pkb.main',$d);
    }

}
