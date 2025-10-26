<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class DataPendidikanKursusController extends Controller
{
    public function index(Request $request){
        $d['icon']='pe-7s-medal';
        $d['id']='';
        $d['title']='Pendidikan dan Kursus';
       return view('u.pendidikan_kursus.main',$d);
    }

}
