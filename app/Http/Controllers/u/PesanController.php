<?php

namespace App\Http\Controllers\u;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teams;
use Formatter;
use Illuminate\Support\Facades\DB;
use Image;
use File;

class PesanController extends Controller
{
    public function inbox(Request $request){
        $id_anggota=$request->session()->get('id');
        $pesans=DB::table('pesan_penerimas as pp')->select('pp.*','p.judul','p.isi')->join('pesans as p','p.id','=','pp.id_pesan')->where('pp.id_anggota',$id_anggota)->orderBy('created_at','DESC')->get();
        DB::table('pesan_penerimas as pp')->where('pp.id_anggota',$id_anggota)->update([
            'read_status' => 'y'
        ]);
        $d['icon']='pe-7s-mail';
        $d['id']='';
        $d['pesans']=$pesans;
        $d['title']='Inbox';
       return view('u.pesan.inbox',$d);
    }

}
