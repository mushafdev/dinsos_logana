<?php

namespace App\Http\Controllers\m;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bencana;
use App\Models\BencanaImage;
use App\Models\BencanaFile;
use DataTables;
use Formatter;
use Exception;
use Image;
use App\Http\Controllers\a\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Mail\NotifLaporanBencana;
use App\Mail\NotifVerifikasiLaporanBencana;
use App\Mail\SendEmailInformasi;
use Illuminate\Support\Facades\Mail;


class BencanaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Data Bencana';
        if($request->session()->get('level')=='a'){
            return view('a.bencana.main',$d);
        }else{
            return view('u.bencana.main',$d);
        }
    }

    public function laporan(Request $request)
    {

        $d['icon']='pe-7s-angle-right-circle';
        $d['title']='Laporan Kejadian';
        if($request->session()->get('level')=='a'){
            return view('a.bencana.laporan',$d);
        }else{
            return view('u.bencana.laporan',$d);
        }
    }

    public function get_laporan(Request $request)
    {
        if ($request->ajax()) {
            $data = DB::table('bencanas')
            ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
            ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
            ->leftJoin('desas','desas.id','=','bencanas.desa_id')
            ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
            ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
            ->whereRaw("bencanas.status NOT IN ('4','0','2')")
            ->orderBy('bencanas.status','ASC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row){
                        $btn = '<center>
                        <a href="'.route('bencana.detail',Formatter::encrypt0($row->id)).'" class="btn-action detail"><i class="fa fa-eye" aria-hidden="true"></i> Detail </a>
                                                    </center>';
                        return $btn;
                    })

                    ->addColumn('lokasi', function($row){
                        $lokasi=$row->kecamatan.', '.$row->desa.', '.$row->alamat;

                        return ltrim($lokasi, ',');
                    })

                    ->addColumn('waktu', function($row){

                        return Formatter::datetime($row->waktu);
                    })

                    ->addColumn('status', function($row){
                        $status=array('1'=>'Menunggu','2'=>'Diproses','3'=>'Ditolak','4'=>'Selesai','0'=>'Belum Dikirim');
                        $status_color=array('1'=>'warning','2'=>'info','3'=>'danger','4'=>'success','0'=>'light');
                        return '<span style="cursor:pointer" class="timeline badge badge-'.$status_color[$row->status].'" data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal">'.$status[$row->status].'</span>';
                    })

                    ->rawColumns(['action','status','user_photo','level'])
                    ->make(true);
        }
    }

    public function get_bencana(Request $request)
    {
        if ($request->ajax()) {
            $role=$request->session()->get('role');
            $user_id=$request->session()->get('id');
            $where='';
            if($role<>'a' && $role<>'p'){
                $where.=" AND bencanas.pelapor_id='$user_id'";
            }else{
                $where.=" AND bencanas.status IN ('2','4')";
            }

            $data = DB::table('bencanas')
            ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
            ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
            ->leftJoin('desas','desas.id','=','bencanas.desa_id')
            ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
            ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
            ->whereRaw("bencanas.id<>'' $where")
            ->orderBy('bencanas.id','DESC')->get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($row) use($role){
                        $btn='';
                        $btn.='<center>';
                        if($row->status==1 || $row->status==0 || $row->status==3){
                            $btn.='<a href="'.route('bencana.detail',Formatter::encrypt0($row->id)).'" class="btn-action edit"><i class="fa fa-eye" aria-hidden="true"></i> Detail </a>';
                            $btn .= '<span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>';
                        }

                        if($row->status==2){

                                $btn.='<a href="'.route('bencana.detail',Formatter::encrypt0($row->id)).'" class="btn-action edit"><i class="fa fa-eye" aria-hidden="true"></i> Detail </a>';
                                if($role=='a' || $role=='p'){
                                    $btn .= '<span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>';
                                }

                        }

                        if($row->status==4){

                            if($role=='a' || $role=='p'){
                                $btn.='<a href="'.route('bencana.detail',Formatter::encrypt0($row->id)).'" class="btn-action edit"><i class="fa fa-eye" aria-hidden="true"></i> Detail </a>';
                                $btn .= '<span class="btn-action btn-action-delete delete" data-id="'.Formatter::encrypt0($row->id).'"><i class="fa fa-trash" aria-hidden="true"></i> Hapus </span>';
                            }

                        }

                        $btn.='</center>';

                        return $btn;
                    })

                    ->addColumn('lokasi', function($row){
                        $lokasi=$row->kecamatan.', '.$row->desa.', '.$row->alamat;

                        return ltrim($lokasi, ',');
                    })

                    ->addColumn('waktu', function($row){

                        return Formatter::datetime($row->waktu);
                    })

                    ->addColumn('status', function($row){
                        $status=array('1'=>'Menunggu','2'=>'Diproses','3'=>'Ditolak','4'=>'Selesai','0'=>'Belum Dikirim');
                        $status_color=array('1'=>'warning','2'=>'info','3'=>'danger','4'=>'success','0'=>'light');
                        return '<span style="cursor:pointer" class="timeline badge badge-'.$status_color[$row->status].'" data-id="' . Formatter::encrypt0($row->id) . '" data-toggle="modal" data-target="#modal">'.$status[$row->status].'</span>';
                    })

                    ->rawColumns(['action','status','user_photo','level'])
                    ->make(true);
        }
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $d['icon']='pe-7s-plus';
        $d['title']='Tambah Data Bencana';
        $regency_id=Formatter::identity()['regency_id'];
        $d['kecamatan']=DB::table('kecamatans')->where('kabupaten_id',$regency_id)->get();
        $d['jenis_bencana']=DB::table('jenis_bencanas')->get();
        $d['kategori']=array('Alam','Non Alam','Sosial');
        if($request->session()->get('level')=='a'){
            return view('a.bencana.create',$d);
        }else{
            return view('u.bencana.create',$d);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::transaction(function ()  use($request,&$id){
        $bencana = new Bencana;

        $bencana->judul = $request->judul;
        $bencana->slug = Str::slug($request->judul);
        $bencana->waktu = $request->waktu;
        $bencana->jenis_bencana_id = $request->jenis_bencana_id;
        $bencana->kecamatan_id = $request->kecamatan_id;
        $bencana->desa_id = $request->desa_id;
        $bencana->alamat = $request->alamat;
        $bencana->deskripsi = $request->deskripsi;

        $bencana->inserted_by =  $request->session()->get('id');
        if($request->session()->get('role')<>'a' && $request->session()->get('role')<>'p'){
            $bencana->pelapor_id =  $request->session()->get('id');
            $bencana->status='0';
            $bencana->status_verifikasi = 'N';
        }else{
            $bencana->status='2';
            $bencana->status_verifikasi = 'Y';
        }

        $bencana->save();

        $id=$bencana->id;

        if($request->hasfile('fileimages'))
        {
            $i=0;
           foreach($request->file('fileimages') as $key => $file)
           {
               $i++;
               $this->validate($request, [
                'fileimages['.$key.']' => 'mimes:jpeg,png,jpg',
            ]);

               $data_file = new BencanaImage;

               $imageNameDetail = time().rand(1,100).'.'.$file->extension();
               $data_file->bencana_id = $bencana->id;
               $data_file->title = $request->judul_image[$key];

               $img = Image::make($file->path());

               $destinationPath = public_path('storage/images/bencana_middle');
               $img->resize(300, null, function ($constraint) {
                   $constraint->aspectRatio();
               })->save($destinationPath.'/'.$imageNameDetail);

               $destinationPath = public_path('storage/images/bencana_small');
               $img->resize(120, null, function ($constraint) {
                   $constraint->aspectRatio();
               })->save($destinationPath.'/'.$imageNameDetail);

               $destinationPath = public_path('storage/images/bencana');

               $file->move($destinationPath, $imageNameDetail);
               $data_file->image = $imageNameDetail;
               $data_file->save();

           }
        }

        $destinationPath = public_path('storage/files/bencana');
        if($request->hasfile('filenames'))
        {
            $i=0;
           foreach($request->file('filenames') as $key => $file)
           {
               $i++;
               $this->validate($request, [
                'filenames['.$key.']' => 'mimes:pdf',
            ]);

               $data_file = new BencanaFile;

               $fileName = time().rand(1,100).'.'.$file->extension();
               $data_file->bencana_id = $bencana->id;
               $data_file->jenis_dokumen_id = $request->jenis_dokumen_id[$key];
               $data_file->title = NULL;
               $data_file->file = $fileName;

               $file->move($destinationPath, $fileName);
               $data_file->save();

           }
        }

        });


        return response()->json([
            'id' => Formatter::encrypt0($id),
            'text' => 'Data berhasil disimpan'
        ]);



    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id,Request $request)
    {
        $id=Formatter::decrypt0($id);
        $d['icon']='pe-7s-note';
        $d['title']='Edit Data Bencana';
        $regency_id=Formatter::identity()['regency_id'];
        $d['kecamatan']=DB::table('kecamatans')->where('kabupaten_id',$regency_id)->get();
        $d['jenis_bencana']=DB::table('jenis_bencanas')->get();
        $d['kategori']=array('Alam','Non Alam','Sosial');
        $d['q'] = Bencana::where('id', $id)->first();
        if($request->session()->get('level')=='a'){
            return view('a.bencana.edit',$d);
        }else{
            return view('u.bencana.edit',$d);
        }
    }

    public function detail($id,Request $request)
    {
        $id=Formatter::decrypt0($id);
        $d['icon']='pe-7s-note';
        $d['title']='Edit Data Bencana';
        $regency_id=Formatter::identity()['regency_id'];
        $d['kecamatan']=DB::table('kecamatans')->where('kabupaten_id',$regency_id)->get();
        $d['jenis_bencana']=DB::table('jenis_bencanas')->get();
        $d['kategori']=array('Alam','Non Alam','Sosial');
        $d['status_verifikasi']=array(1=>'Menunggu',2=>'Proses',3=>'Ditolak',4=>'Selesai');
        $d['q'] = DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.telephone as pelapor_telephone')
        ->whereRaw("bencanas.id='$id'")->first();
        if($request->session()->get('level')=='a'){
            return view('a.bencana.detail',$d);
        }else{
            return view('u.bencana.detail',$d);
        }
    }

    public function get_timeline(Request $request)
    {
        $id=Formatter::decrypt0($request->id);
        $output='';
        $q = DB::table('bencana_timelines')->where('bencana_id', $id)->get();
        $output.='<div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">';
        foreach ($q as $tm ){
            $status=array('1'=>'Menunggu','2'=>'Diproses','3'=>'Ditolak','4'=>'Selesai','0'=>'Belum Dikirim');
            $status_color=array('1'=>'warning','2'=>'info','3'=>'danger','4'=>'success','0'=>'light');
            $output.='<div class="vertical-timeline-item vertical-timeline-element">';
            $output.='<div> <span class="vertical-timeline-element-icon bounce-in"> <i class="badge badge-dot badge-dot-xl badge-'.$status_color[$tm->status].'"> </i> </span>';
            $output.='<div class="vertical-timeline-element-content bounce-in">';
            $output.='<h4 class="timeline-title text-'.$status_color[$tm->status].'">'.$status[$tm->status].'</h4>';
            $output.='<p><b class="text-'.$status_color[$tm->status].'">'.Formatter::getTimeDateTime($tm->created_at).'</b> '.$tm->deskripsi.'</p> <span class="vertical-timeline-element-date">'.Formatter::tgl_indo(Formatter::getDateDateTime($tm->created_at)).'</span>';
            $output.='</div>';
            $output.='</div>';
            $output.='</div>';
        }
        $output.='</div>';
        return response()->json([
            'timeline' => $output
        ]);
    }

    public function get_account(Request $request)
    {
        $id=Formatter::decrypt0($request->id);
        $q = Bencana::where('id', $id)->first();
        return response()->json([
            'id_user' => Formatter::encrypt0($q->id),
            'username' => $q->username
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $id='';

        DB::transaction(function ()  use($request,&$id){
        $id=Formatter::decrypt0($request->id);
        $bencana = Bencana::find($id);

        $bencana->judul = $request->judul;
        $bencana->slug = Str::slug($request->judul);
        $bencana->waktu = $request->waktu;
        $bencana->jenis_bencana_id = $request->jenis_bencana_id;
        $bencana->kecamatan_id = $request->kecamatan_id;
        $bencana->desa_id = $request->desa_id;
        $bencana->alamat = $request->alamat;
        $bencana->deskripsi = $request->deskripsi;
        $bencana->updated_by =  $request->session()->get('id');

        $bencana->save();

        // Timeline
        if($bencana->status!='0'){
            DB::table('bencana_timelines')->insert([
                'bencana_id'=> $id,
                'status'=> $bencana->status,
                'deskripsi'=> 'Laporan diedit',
                'role'=> $request->session()->get('role'),
                'inserted_by'=> $request->session()->get('id'),
                'created_at'=> date('Y-m-d H:i:s'),

            ]);
        }

        // End Timeline

        if($request->hasfile('fileimages'))
        {
            $i=0;
           foreach($request->file('fileimages') as $key => $file)
           {
               $i++;
               $this->validate($request, [
                'fileimages['.$key.']' => 'mimes:jpeg,png,jpg',
            ]);

               $data_file = new BencanaImage;

               $imageNameDetail = time().rand(1,100).'.'.$file->extension();
               $data_file->bencana_id = $bencana->id;
               $data_file->title = $request->judul_image[$key];

               $img = Image::make($file->path());

               $destinationPath = public_path('storage/images/bencana_middle');
               $img->resize(300, null, function ($constraint) {
                   $constraint->aspectRatio();
               })->save($destinationPath.'/'.$imageNameDetail);

               $destinationPath = public_path('storage/images/bencana_small');
               $img->resize(120, null, function ($constraint) {
                   $constraint->aspectRatio();
               })->save($destinationPath.'/'.$imageNameDetail);

               $destinationPath = public_path('storage/images/bencana');

               $file->move($destinationPath, $imageNameDetail);
               $data_file->image = $imageNameDetail;
               $data_file->save();

           }
        }


        // BencanaFile::where('bencana_id',$bencana->id)->delete();
        $destinationPath = public_path('storage/files/bencana');


            if($request->hasfile('filenames'))
            {
                foreach($request->file('filenames') as $key => $file)
                {
                    $this->validate($request, [
                        'filenames['.$key.']' => 'mimes:pdf',
                    ]);

                    $fileName = time().rand(1,100).'.'.$file->extension();
                    $jenis_dokumen_id=$request->jenis_dokumen_id[$key];
                    $cek=BencanaFile::whereRaw("bencana_id='$bencana->id' AND jenis_dokumen_id='$jenis_dokumen_id'");
                    if($cek->count()>0){
                        $cek->update([
                            'file'=>$fileName
                        ]);
                    }else{
                        $data_file = new BencanaFile;

                        $data_file->bencana_id = $bencana->id;
                        $data_file->jenis_dokumen_id = $jenis_dokumen_id;
                        $data_file->title = NULL;
                        $data_file->file = $fileName;

                        $file->move($destinationPath, $fileName);
                        $data_file->save();
                    }
                }



            }

        });


    }

    public function update_kebutuhan_mendesak(Request $request)
    {

        $id=Formatter::decrypt0($request->id);
        $bencana = Bencana::find($id);

        $bencana->kebutuhan_mendesak = $request->kebutuhan_mendesak;
        $bencana->saran = $request->saran;
        $bencana->updated_by =  $request->session()->get('id');
        $bencana->save();
    }

    public function update_status(Request $request)
    {
        $id=Formatter::decrypt0($request->id);
        $bencana = Bencana::find($id);
        $bencana->status = $request->status;
        $bencana->keterangan_verifikasi = $request->keterangan_verifikasi;
        $bencana->updated_by =  $request->session()->get('id');
        $bencana->save();

        // Timeline
        if($bencana->status!='0'){
            DB::table('bencana_timelines')->insert([
                'bencana_id'=> $id,
                'status'=> $bencana->status,
                'deskripsi'=> $request->keterangan_verifikasi,
                'role'=> $request->session()->get('role'),
                'inserted_by'=> $request->session()->get('id'),
                'created_at'=> date('Y-m-d H:i:s'),

            ]);

            $detail_bencana=DB::table('bencanas')
            ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
            ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
            ->leftJoin('desas','desas.id','=','bencanas.desa_id')
            ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
            ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.email as email_pelapor')
            ->whereRaw("bencanas.id='$id'")->first();

            if(!empty($detail_bencana->email_pelapor)){

                $status=array('1'=>'Menunggu','2'=>'Diproses','3'=>'Ditolak','4'=>'Selesai','0'=>'Belum Dikirim');
                $metaEmail = [
                    'judul' => 'Hasil Verifikasi Laporan Bencana '.Formatter::datetime(date('Y-m-d H:i:s')),
                    'status' => $status[$bencana->status],
                    'catatan' => $request->keterangan_verifikasi,
                    'detail' => $detail_bencana,
                ];

                Mail::to($detail_bencana->email_pelapor)->send(new NotifVerifikasiLaporanBencana($metaEmail));

            }


        }

        // End Timeline
    }

    public function kirim_laporan(Request $request)
    {

        $id=Formatter::decrypt0($request->id);
        $bencana = Bencana::find($id);
        $bencana->status = '1';
        $bencana->updated_by =  $request->session()->get('id');
        $bencana->save();

        // Timeline
        if($bencana->status=='1'){
            DB::table('bencana_timelines')->insert([
                'bencana_id'=> $id,
                'status'=> $bencana->status,
                'deskripsi'=> 'Laporan dikirim',
                'role'=> $request->session()->get('role'),
                'inserted_by'=> $request->session()->get('id'),
                'created_at'=> date('Y-m-d H:i:s'),

            ]);
        }

        // End Timeline

        $detail_bencana=DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
        ->whereRaw("bencanas.id='$id'")->first();

        $metaEmail = [
            'judul' => 'Laporan Bencana '.Formatter::datetime($detail_bencana->waktu),
            'detail' => $detail_bencana,
        ];

        $user=DB::table('users')->select('email')->get();
        foreach($user as $u){
            Mail::to($u->email)->send(new NotifLaporanBencana($metaEmail));
        }

        $teams=DB::table('teams')->where('kecamatan_id',$detail_bencana->kecamatan_id)->select('email')->get();
        foreach($teams as $u){
            Mail::to($u->email)->send(new NotifLaporanBencana($metaEmail));
        }

        return response()->json([
            'error'=>'',
            'text' => 'Laporan Berhasil Dikirim'
        ]);
    }

    public function get_image_table(Request $request)
    {
        $id = Formatter::decrypt0($request->id);
        $q = DB::table('bencana_images')->where('bencana_id',$id);
        $output='';
        if($q->count()>0){
            $output.='<h5>Gambar Terupload</h5>';
            $output.='<table class="table table-bordered">';
            foreach($q->get() as $dt){
                $output.='<tr>';
                $output.='<td>'.$dt->title.'</td>';
                $output.='<td><a href="'.url('storage/images/bencana/'.$dt->image).'" target="_blank" class="btn btn-info btn-sm">Lihat File</a></td>';
                $output.='<td class="text-right"><button class="btn btn-danger btn-sm ml-2 delete" data-id="'.Formatter::encrypt0($dt->id).'" type="button"><i class="fa fa-trash"></i> Hapus</button></td>';
                $output.='</tr>';
            }
            $output.='</table>';
        }else{
            $output.='<h5>Gambar Terupload</h5>';
            $output.='<table class="table table-bordered">';
            $output.='<tr>';
            $output.='<td colspan="3" class="text-danger text-center">Data masih kosong</td>';
            $output.='</tr>';
            $output.='</table>';
        }


        return response()->json([
            'table' => $output
        ]);
    }

    public function delete_image_table(Request $request)
    {
        $data = BencanaImage::find(Formatter::decrypt0($request->id));
        Formatter::deleteImageFile('bencana',$data->image);;
        $data->delete();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $bencana = Bencana::find(Formatter::decrypt0($request->id));
        $bencana_image = BencanaImage::where('bencana_id',$bencana->id);
        foreach($bencana_image->get() as $dt){
            Formatter::deleteImageFile('bencana',$dt->image);
        }
        $bencana_image->delete();

        DB::table('bencana_infrastrukturs')->where('bencana_id',$bencana->id)->delete();
        DB::table('bencana_infrastruktur_rumah')->where('bencana_id',$bencana->id)->delete();
        DB::table('bencana_infrastruktur_sosial')->where('bencana_id',$bencana->id)->delete();
        DB::table('bencana_infrastruktur_umum')->where('bencana_id',$bencana->id)->delete();
        DB::table('bencana_korbans')->where('bencana_id',$bencana->id)->delete();
        $bencana->delete();
    }

    public function akumulasi($id)
    {
        $id=Formatter::decrypt0($id);
        $d['title']='Invoice';
        $d['subtitle']=Formatter::tgl_indo(date('Y-m-d'));
        $d['q'] = DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor','teams.telephone as pelapor_telephone')
        ->whereRaw("bencanas.id='$id'")->first();
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => [210, 290]]);
        $data = view('a.bencana.akumulasi_pdf',$d);
        $stylesheet = file_get_contents('assets/css/mpdfstyletables.css');
         // The parameter 1 tells that this is css/style only and no body/html/text
        $html=$data;
        $mpdf->WriteHTML($html);
        $mpdf->page   = 0;
        $mpdf->state  = 0;
        unset($mpdf->pages[0]);

        // The $p needs to be passed by reference
        $p = 'P';
        // $mpdf->_setPageSize(array(210, $mpdf->y+40), $p);

        $mpdf->addPage();
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html,2);
        $mpdf->SetTitle('Akumulasi');
        $mpdf->Output();

    }

    public function print(Request $request)
    {
        $role=$request->session()->get('role');
        $user_id=$request->session()->get('id');
        $where='';
        if($role<>'a' && $role<>'p'){
            $where.=" AND bencanas.pelapor_id='$user_id'";
        }else{
            $where.=" AND bencanas.status IN ('2','4')";
        }

        $pelapor=DB::table('teams')->where('id',$user_id)->first();

        $q = DB::table('bencanas')
        ->leftJoin('jenis_bencanas','jenis_bencanas.id','=','bencanas.jenis_bencana_id')
        ->leftJoin('kecamatans','kecamatans.id','=','bencanas.kecamatan_id')
        ->leftJoin('desas','desas.id','=','bencanas.desa_id')
        ->leftJoin('teams','teams.id','=','bencanas.pelapor_id')
        ->select('bencanas.*','jenis_bencanas.kategori','jenis_bencanas.jenis_bencana','desas.nama as desa','kecamatans.nama as kecamatan','teams.nama as pelapor')
        ->whereRaw("bencanas.id<>'' $where")
        ->orderBy('bencanas.id','DESC')->get();

        $q=$q->map(function($row) use ($where) {
            $status=array('1'=>'Menunggu','2'=>'Diproses','3'=>'Ditolak','4'=>'Selesai','0'=>'Belum Dikirim');
            $lokasi=$row->kecamatan.', '.$row->desa.', '.$row->alamat;
            $row->lokasi= ltrim($lokasi, ',');
            $row->waktu=Formatter::datetime($row->waktu);
            $row->status=$status[$row->status];
            return $row;
        });

        $d['title']='Laporan Kejadian';
        $d['subtitle']=Formatter::tgl_indo(date('Y-m-d')).', Oleh : '.$pelapor->nama;
        $d['q'] = $q;
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => [210, 290]]);
        $data = view('a.bencana.print_pdf',$d);
        $stylesheet = file_get_contents('assets/css/mpdfstyletables.css');
         // The parameter 1 tells that this is css/style only and no body/html/text
        $html=$data;
        $mpdf->WriteHTML($html);
        $mpdf->page   = 0;
        $mpdf->state  = 0;
        unset($mpdf->pages[0]);

        // The $p needs to be passed by reference
        $p = 'P';
        // $mpdf->_setPageSize(array(210, $mpdf->y+40), $p);

        $mpdf->addPage();
        $mpdf->WriteHTML($stylesheet,1);
        $mpdf->WriteHTML($html,2);
        $mpdf->SetTitle('Laporan Kejadian');
        $mpdf->Output();

    }
}
