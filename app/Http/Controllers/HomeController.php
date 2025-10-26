<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\Kegiatan;
use App\Models\Agenda;
use App\Models\Artikel;
use App\Models\Kategori_gallery;
use App\Models\Gallery;
use App\Models\Info;
use App\Models\Testimonials;
use Formatter;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $saldo=0;
        $pemasukan=DB::table('pemasukan')->sum('jumlah');
        $pengeluaran=DB::table('pengeluaran')->sum('jumlah');
        $saldo=$pemasukan-$pengeluaran;
        $d['saldo']=Formatter::toRp($saldo);

        $q=DB::select("SELECT tgl,jam, @note := CONCAT(kategori,'. Dari ',dari,'. ',keterangan) as note, jumlah as total, @transaction:='in' as transaction FROM pemasukan
        UNION
        SELECT tgl,jam, @note := CONCAT(kategori,'. ',keterangan) as note, jumlah as total, @transaction:='out' as transaction FROM pengeluaran
        ORDER BY tgl DESC , jam DESC LIMIT 0,8");

        $d['transaksi']=$q;


        $d['top_news']=News::where('active','Y')->orderBy('created_at', 'DESC')->paginate(3);
        $d['lm'] = Artikel::where('active','Y')->orderBy('id', 'DESC')->LIMIT(1)->get();
        $d['datas'] = Artikel::where('active','Y')->orderBy('id', 'ASC')->TAKE(2)->get();
        $d['kegiatans'] = Kegiatan::where('active','Y')->orderBy('created_at', 'DESC')->TAKE(8)->get();
        $d['agendas'] = Agenda::where('active','Y')->orderBy('tgl', 'ASC')->TAKE(3)->get();
        $d['galleries'] = Gallery::orderBy('id', 'DESC')->get();
        $d['kategori_galeri'] = Kategori_gallery::orderBy('id', 'DESC')->get();
        $d['artikel'] = Artikel::where('active','Y')->orderBy('id', 'DESC')->get();
        $d['infos'] = Info::where('active','Y')->orderBy('id', 'DESC')->get();
        $d['testimonials']=Testimonials::orderBy('created_at', 'DESC')->get();
        $d['description']='MASJID JAMI MARISO ';
        $d['keywords']='MASJID JAMI MARISO ,KLINIK,BIDAN, MAKASSAR, SULAWESI';
        $d['title']='MASJID JAMI MARISO ';
        $d['image']=url('public/assets/public/assets/pages/img/frontend-slider/law-419057_1280.jpg');
        return view('home',$d);
    }
}
