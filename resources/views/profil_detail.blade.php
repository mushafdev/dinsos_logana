@extends('main')


@section('content')
<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=5e8536560d4ad80011a7f81e&product=inline-share-buttons' async='async'></script>

<!-- Start Header -->
<div class="fables-header fables-after-overlay bg-rules">
    <div class="container">
         <h2 class="fables-page-title fables-second-border-color">{{$data->title}}</h2>
    </div>
</div>
<!-- /End Header -->

<!-- Start Breadcrumbs -->
<div class="fables-light-background-color">
    <div class="container">
        <nav aria-label="breadcrumb">
          <ol class="fables-breadcrumb breadcrumb px-0 py-3">
            <li class="breadcrumb-item"><a href="#" class="fables-second-text-color">{{$data->kategori}}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{$data->title}}</li>
          </ol>
        </nav>
    </div>
</div>
<!-- /End Breadcrumbs -->

<!-- Start page content -->
<div class="container">
     <div class="row my-4 my-lg-5">
          <div class="col-12 col-lg-8">
                    @php
                        if(empty($data->photo)){
                    @endphp
                    // <img class="img-fluid" src="{{asset('assets/images/no-image.png')}}" alt="{{$ag->title}}">
                    @php
                        }else{
                    @endphp
                      <img src="{{asset('images/profil/'.$data->photo)}}" alt="{{$data->title}}" class="img-fluid">
                    @php
                        }
                    @endphp
                      <h2 class="font-23 semi-font my-3"><a href="#" class="fables-main-text-color fables-second-hover-color">{{$data->title}}</a></h2>
                      <div class="fables-forth-text-color fables-blog-date">
                          <div class="row">

                          </div>

                      </div>
                      {!! $content !!}
                      <div class="fabales-single-share">
                        <div class="text-center mb-3">
                            <h5>Share Ke </h5>
                            <div class="sharethis-inline-share-buttons"></div>
                        </div>

                      </div>
                      <hr>
                      <hr>


          </div>
          <div class="col-12 col-lg-4">
      {{-- <div class="fables-blog-search">
          <form>
              <div class="row">
                 <div class="col-12 col-sm-9 col-md-8 mb-3 mb-md-0">
                     <div class="input-icon">
                         <span class="fables-iconsearch-icon fables-input-icon font-14"></span>
                         <input type="text" class="form-control rounded-0 py-2 width-100">
                     </div>
                 </div>
                 <div class="col-12 col-sm-3 col-md-4 pl-md-0">
                     <button type="submit" class="btn fables-second-background-color rounded-0 text-white font-15 semi-font py-2 btn-block">Search</button>
                 </div>
              </div>

            </form>
      </div> --}}
      <div class="mt-4">
        <h2 class="position-relative font-23 semi-font fables-blog-category-head fables-main-text-color fables-second-before pl-3 mb-4">Agenda</h2>
        @foreach ($agendas as $ag )
        <div class="row mb-4">
             <div class="col-4">
                 <a href="#">
                     @php
                         if(empty($ag->photo)){
                     @endphp
                     <img class="img-fluid" src="{{asset('assets/images/no-image.png')}}" alt="{{$ag->title}}">
                     @php
                         }else{
                     @endphp
                     <img src="{{asset('images/agenda_small/'.$ag->photo)}}" alt="" class="img-fluid">
                     @php
                         }
                     @endphp
                 </a>
             </div>
             <div class="col-8 pl-0">
                 <a href="#" class="fables-main-text-color bold-font fables-second-hover-color blog-smaller-head">{{$ag->title}}</a>
             <p class="fables-forth-text-color fables-blog-date-cat font-14 mt-1">{{Formatter::tgl_indo($ag->tgl).' '.Formatter::to_hour($ag->jam)}} </p>
             </div>
         </div>
        @endforeach
         <div class="text-right">
             <a href="{{route('agenda')}}" class="btn fables-second-text-color underline fables-main-text-color font-14"> More</a>
         </div>
         <hr>
    </div>
    <div class="mt-4">
        <h2 class="position-relative font-23 semi-font fables-blog-category-head fables-main-text-color fables-second-before pl-3 mb-4">Kegiatan</h2>

         @foreach ($kegiatans as $keg )
         <div class="row mb-4">
              <div class="col-4">
                  <a href="{{route('kegiatan.detail',$keg->slug)}}">
                      @php
                          if(empty($keg->photo)){
                      @endphp
                      <img class="img-fluid" src="{{asset('assets/images/no-image.png')}}" alt="{{$keg->title}}">
                      @php
                          }else{
                      @endphp
                      <img src="{{asset('images/kegiatan_small/'.$keg->photo)}}" alt="" class="img-fluid">
                      @php
                          }
                      @endphp
                  </a>
              </div>
              <div class="col-8 pl-0">
                  <a href="{{route('kegiatan.detail',$keg->slug)}}" class="fables-main-text-color bold-font fables-second-hover-color blog-smaller-head">{{$keg->title}}</a>
              <p class="fables-forth-text-color fables-blog-date-cat font-14 mt-1">{{Formatter::tgl_indo(date_format($keg->created_at,'Y-m-d'))}}</p>
              </div>
          </div>
         @endforeach
         <div class="text-right">
             <a href="{{route('kegiatan')}}" class="btn fables-second-text-color underline fables-main-text-color font-14"> More</a>
         </div>
         <hr>
    </div>
  </div>
     </div>
</div>
<!-- /End page content -->

@endsection
