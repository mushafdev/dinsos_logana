@extends('main')

@section('slider')

@endsection

@section('content')
@php
  use App\Models\Kontak;
 use App\Models\JadwalSholat;
 $kontak=Kontak::get()->first();
 $j=JadwalSholat::where('tgl', '=', date('Y-m-d'));
 $cj=$j->count();
 if($cj>0){
    $jadwal=$j->first();
 }
@endphp
<!-- Start Header -->
<div class="fables-header bg-white  overflow-hidden">
    <div class="container position-relative z-index">
         <div class="row">
             <div class="col-12 col-lg-8 offset-lg-0 wow fadeInUpBig" data-wow-duration="2s">
                  <div class="index-2-height-caption">
                        <p class="font-30 fables-green-text-color fables-white-text-shadow">Selamat Datang di Laman</p>
                        <h1 class="fables-yellow-text-color fables-white-text-shadow bold-font mb-2 font-40">Masjid Jami Mariso</h1>
                    <p class="fables-white-text-color font-22 mb-3">
                        Dapatkan update info terbaru masjid kami
                    </p>
                    <a href="{{$kontak->whatsapp_link}}" class="btn fables-second-background-color fables-second-border-color white-color rounded-0 mr-4 px-4 py-2 white-color-hover">Kontak Kami</a>
                </div>
             </div>
         </div>
    </div>
</div>
<!-- /End Header -->
<style>

</style>
<!-- Start Footer 2 Background Image  -->
{{-- @php
if($cj>0){
@endphp
<div class="container-fluid">
<div class="row">
    <div class="col-md-12 p-0">
        <div class="pray-schedule">
            <div class="pray-schedule-item">
                <h5>SUBUH</h5>
                <h4>{{Formatter::to_hour($jadwal->subuh)}}</h4>
            </div>
            <div class="pray-schedule-item">
                <h5>TERBIT</h5>
                <h4>{{Formatter::to_hour($jadwal->terbit)}}</h4>
            </div>
            <div class="pray-schedule-item">
                <h5>DZUHUR</h5>
                <h4>{{Formatter::to_hour($jadwal->dzuhur)}}</h4>
            </div>
            <div class="pray-schedule-item">
                <h5>AZHAR</h5>
                <h4>{{Formatter::to_hour($jadwal->azhar)}}</h4>
            </div>
            <div class="pray-schedule-item">
                <h5>MAGHRIB</h5>
                <h4>{{Formatter::to_hour($jadwal->maghrib)}}</h4>
            </div>
            <div class="pray-schedule-item">
                <h5>ISYA</h5>
                <h4>{{Formatter::to_hour($jadwal->isya)}}</h4>
            </div>
        </div>
    </div>

</div>

</div>
@php
}
@endphp --}}

<!-- Start Products Slider -->
<div class="container-fluid my-4 my-md-5">
    <div class="row">
        <div class="col-md-3">
            <div class="col-12 col-lg-12 p-0">
                <h2 class="fables-main-text-color font-35 font-weight-bold text-center mt-3 mt-lg-3 mb-4">Jadwal <span class="fables-second-text-color">Sholat</span> </h2>
            </div>
            <div class="col-12 col-lg-12 p-0">
                <div class=" pt-3 pb-5 pr-md-4 pl-md-4 bg-rules sm-index-products bg-dark">
                     <div class="container z-index position-relative">
                         <div class="row mt-1">
                             <div class="col-12 col-lg-12 mb-3">
                                <p style="text-align: center;"><iframe src="https://time.wf/widget.php" scrolling="no" frameborder="0" width="110" height="45"></iframe><br><iframe src="https://www.jadwalsholat.org/adzan/ajax.row.php?id=140" frameborder="0" width="220" height="220"></iframe><a href="https://www.jadwalsholat.org" target="_blank"></a></p>
                             </div>
                         </div>
                     </div>
                </div>
            </div>
        </div>
        <div class="col-md-9">
            <div class="row">
                <div class="col-12 col-lg-12 p-0">
                    <h2 class="fables-main-text-color font-35 font-weight-bold text-center mt-3 mt-lg-3 mb-4">Kegiatan <span class="fables-second-text-color">Terbaru</span> </h2>
                </div>
                <div class="col-12 col-lg-12 p-0">
                    <div class=" py-2 py-lg-2 pr-md-4 pl-md-5 bg-rules sm-index-products fables-forth-background-color">
                         <div class="container z-index position-relative">
                             <div class="row">
                                 <div class="col-12 col-lg-12 mb-3">
                                      <div class="owl-carousel owl-theme dots-0 carousel-items-4 circle-nav mt-lg-4 mb-lg-5" id="blog-slider">
                                        @foreach ($kegiatans as $keg )
                                        <div class="card rounded-0 border-light wow fadeIn mb-4 mb-lg-0" data-wow-delay=".4s">
                                            <div class="row">
                                                <div class="fables-product-img col-12">
                                                    @php
                                                        if(empty($keg->photo)){
                                                    @endphp
                                                    <img class="card-img-top rounded-0 w-100" src="{{asset('assets/images/no-image.png')}}" alt="{{$keg->title}}">
                                                    @php
                                                        }else{
                                                    @endphp
                                                    <img class="card-img-top rounded-0 w-100" src="{{asset('images/kegiatan_middle/'.$keg->photo)}}" alt="{{$keg->title}}">
                                                    @php
                                                        }
                                                    @endphp
                                                    <div class="fables-img-overlay">
                                                        <ul class="nav fables-product-btns">
                                                            <li><a href="{{route('kegiatan.detail',$keg->slug)}}" class="fables-product-btn"><span class="fables-iconeye"></span></a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div class="card-body col-12">
                                                  <h5 class="card-title mx-3">
                                                      <a href="#" class="fables-main-text-color fables-store-product-title fables-second-hover-color">{{$keg->title}}</a>
                                                  </h5>

                                                  <p class="fables-product-info my-2"><a href="{{route('kegiatan.detail',$keg->slug)}}" class="btn fables-second-border-color fables-second-text-color fables-btn-rouned fables-hover-btn-color font-15">
                                                  <span class="fables-iconeye"></span>
                                                  <span class="fables-btn-value">Detail</span></a></p>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach


                                      </div>
                                      <a href="{{route('kegiatan')}}" class="btn white-color font-18 all-index-products fables-second-hover-color border-0 p-0
                                         position-absolute d-block pt-4 pt-md-0 z-index ">
                                          <span class="underline">Lihat Semua Kegiatan</span>
                                          <span class="fables-iconarrow-light ml-2 font-13"></span>
                                      </a>
                                 </div>
                             </div>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Products Slider -->


<!-- Start Products Slider -->
<div class="container-fluid my-4 my-md-5">
          <div class="row">
              <div class="col-12 col-lg-2 p-0">
                   <div class="text-center fables-main-background-color fables-sqr-rotation fables-second-border-color">
                    <a href="{{route('laporan')}}">
                        <div class="text-rotate">
                           <h2 class="text-white font-25">Saldo Kas <br><span class="fables-yellow-text-color font-40 bold-font mt-2 d-block">{{$saldo}}<br><span class="text-white font-25">Per {{Formatter::tgl_indo(date('Y-m-d'))}}</span></span></h2>
                           <p class="fables-product-info my-2">
                               <a href="#" class="btn fables-third-border-color fables-third-text-color fables-btn-rouned fables-hover-btn-color font-15">
                                    <span class="fables-iconeye"></span>
                                    <span class="fables-btn-value">Detail</span>
                                </a>
                            </p>
                      </div>
                      </a>
                   </div>
              </div>
              <div class="col-12 col-lg-10 p-0">
                  <div class="fables-index-products fables-after-overlay py-3 py-lg-5 pr-md-4 pl-md-5 bg-rules sm-index-products">
                       <div class="container z-index position-relative">
                           <div class="row">
                               <div class="col-12 col-lg-10 offset-lg-2">
                                <h5 class="mb-4 text-white bold-font">Update Terbaru Transaksi </h5>
                                <div class="table-responsive">
                                    <table class="table text-white">
                                        <thead>
                                            <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Jam</th>
                                            <th scope="col">Ketarangan</th>
                                            <th scope="col" class="text-right">Jumlah</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($transaksi as $dt )
                                            <tr>
                                                <th scope="row">{{$loop->iteration}}</th>
                                                <td>{{Formatter::tgl_indo($dt->tgl)}}</td>
                                                <td>{{Formatter::to_hour($dt->jam)}}</td>
                                                <td>{{$dt->note}}</td>
                                                @php
                                                    if($dt->transaction=='in'){
                                                    echo ' <td class="text-right">'.Formatter::toRp($dt->total).'</td>';
                                                    }else{
                                                    echo ' <td class="text-right text-danger">-'.Formatter::toRp($dt->total).'</td>';

                                                    }
                                                @endphp
                                            </tr>
                                            @endforeach


                                        </tbody>
                                        </table>
                                </div>
                               </div>
                           </div>
                       </div>
                  </div>
              </div>
          </div>
      </div>
<!-- End Products Slider -->

{{-- Agenda Begin --}}


<!-- Start page content -->
<div class="container">
    <div class="col-12">
        <h2 class="font-35 font-weight-bold fables-main-text-color my-4 my-lg-5 text-center">Agenda </h2>
    </div>
    <div class="row my-4 my-lg-5">
        @foreach ($agendas as $ag )

       <div class="col-12 col-sm-6 col-md-4 mb-4 mb-lg-5">
            <div class="image-container zoomOut-effect">
            <a href="#">
                @php
                    if(empty($ag->photo)){
                @endphp
                <img class="w-100" src="{{asset('assets/images/no-image.png')}}" alt="{{$ag->title}}">
                @php
                    }else{
                @endphp
                <img class="w-100" src="{{asset('images/agenda/'.$ag->photo)}}" alt="{{$ag->title}}">
                @php
                    }
                @endphp
            </a>
            </div>
            <h2 class="font-18 semi-font mt-3 mb-2"><a href="#" class="fables-main-text-color fables-second-hover-color">{{$ag->title}}</a></h2>

            <div class="fables-forth-text-color font-14 mb-2">
                <span class="fables-icondata fables-second-text-color mr-1"></span>
                <span class="mr-3"> {{Formatter::tgl_indo($ag->tgl).' '.Formatter::to_hour($ag->jam)}} </span>
            </div>
            <div class="fables-forth-text-color font-14 mb-2">
                <span class="fables-iconphone fables-second-text-color mr-1"></span>
                <span class="mr-3"> {{$ag->subtitle}} </span>
            </div>
            {{-- <a href="" class="btn fables-main-text-color fables-second-hover-color font-14 p-0 underline">Lebih Lanjut</a> --}}

        </div>
        @endforeach

    </div>
</div>
<!-- /End page content -->

{{-- Agenda End --}}

<!-- Start Galery -->
<div class="container mb-4 mb-md-5 mt-5">
            <div class="row">
               <div class="col-12 col-md-10 offset-md-1 col-lg-8 offset-lg-2">
                   <div class="text-center">
                       <h2 class="fables-main-text-color font-35 font-weight-bold mb-4">Galery</h2>
                       <p class="fables-forth-text-color">
                           {{-- Lorem ipsum dolor sit amet, consectetur adipisicing elit. Quos reiciendis cum aliquid quam, consequatur. quisquam consectetur culpa commodi maxime in harum sunt nam. --}}

                       </p>
                   </div>
               </div>
           </div>

               <div class="gallery-filter">
                    <div class="portfolioFilter my-3 clearfix">
                        <a href="#" data-filter="*" class="current">Semua</a>
                        @foreach ($kategori_galeri as $kategori)
                        <a href="#" data-filter=".{{$kategori->id}}" class="fables-forth-text-color">{{$kategori->title}}</a>
                        @endforeach
                    </div>
                    <div class="portfolioContainer row filter-masonry">
                        @foreach ($galleries as $data)
                            <div class="{{$data->id_kategori_gallery}}  objects col-sm-6 col-md-3 mb-2">
                                <div class="filter-img-block position-relative image-container translate-effect-right">
                                    <img src="{{url('images/gallery_middle/'.$data->photo)}}" alt="{{$data->title}}" class="w-100">
                                    <div class="img-filter-overlay fables-main-color-transparent row m-0">
                                        <a href="#" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconlink"></span></a>
                                        <a  data-fancybox="gallery" href="{{url('images/gallery_middle/'.$data->photo)}}" class="gallery-filter-icon white-color fables-second-hover-color"><span class="fables-iconsearch-icon"></span></a>
                                    </div>
                                </div>

                             </div>
                        @endforeach



                    </div>
                    <div class="text-center">
                        {{-- <a href="#" class="btn fables-main-border-color fables-main-text-color mt-md-4 px-5 py-2 fables-btn-rounded fables-main-hover-background-color white-color-hover">Show All Galery</a> --}}
                    </div>
               </div>
       </div>
<!-- End   Galery -->
<div id="demo"></div>

<script>
//   const url = 'https://api.siforlat.com/api/v1/prayTimes?latitude=-6.300060&longitude=106.670181&duration=1';
  const url = 'https://siforlat-api.herokuapp.com/api/v1/prayTimes?latitude=-6.300060&longitude=106.670181&duration=1';

fetch(url)
.then((resp) => resp.json())
.then(function(data) {
    console.log(data);
})
.catch(function(error) {
console.log(error);
});
</script>

@endsection
