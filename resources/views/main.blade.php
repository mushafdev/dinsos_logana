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
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

    <meta content="{!!$description!!}" name="description">
    <meta content="{!!$keywords!!}" name="keywords">
    <meta content="keenthemes" name="author">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <link rel="canonical" href="{!!url()->full()!!}" />
    <meta property="og:locale" content="id_ID" />
    <meta property="og:type" content="article" />
    <meta property="og:site_name" content="MASJID JAMI MARISO" />
    <meta property="og:image:width" content="1280" />
    <meta property="og:image:height" content="960" />
    <meta property="og:title" content="{!!$title!!}" />
    <meta property="og:url" content="{!!url()->full()!!}" />
    <meta property="og:description" content="{!!$description!!}">
    <meta property="og:image" content="{!!$image!!}">

    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}">

    <title> {!!$title!!} </title>

    <!-- animate.css-->
    <link href="{{asset('assets/vendor/animate.css-master/animate.min.css')}}" rel="stylesheet">
    <!-- Load Screen -->
    <link href="{{asset('assets/vendor/loadscreen/css/spinkit.css')}}" rel="stylesheet">
    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
    <!-- Font Awesome 5 -->
    <link href="{{asset('assets/vendor/fontawesome/css/fontawesome-all.min.css')}}" rel="stylesheet">
    <!-- Fables Icons -->
    <link href="{{asset('assets/custom/css/fables-icons.css')}}" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/bootstrap/css/bootstrap-4-navbar.css')}}" rel="stylesheet">
    <!-- portfolio filter gallery -->
    <link href="{{asset('assets/vendor/portfolio-filter-gallery/portfolio-filter-gallery.css')}}" rel="stylesheet">
    <!-- Video Background -->
    <link href="{{asset('assets/vendor/video-background/video-background.css')}}" rel="stylesheet">
    <!-- FANCY BOX -->
    <link href="{{asset('assets/vendor/fancybox-master/jquery.fancybox.min.css')}}" rel="stylesheet">
    <!-- RANGE SLIDER -->
    <link href="{{asset('assets/vendor/range-slider/range-slider.css')}}" rel="stylesheet">
    <!-- OWL CAROUSEL  -->
    <link href="{{asset('assets/vendor/owlcarousel/owl.carousel.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/owlcarousel/owl.theme.default.min.css')}}" rel="stylesheet">
    <!-- FABLES CUSTOM CSS FILE -->
    <link href="{{asset('assets/custom/css/custom.css')}}" rel="stylesheet">
    <!-- FABLES CUSTOM CSS RESPONSIVE FILE -->
    <link href="{{asset('assets/custom/css/custom-responsive.css')}}" rel="stylesheet">
    <script src="{{asset('assets/vendor/jquery/jquery-3.3.1.min.js')}}"></script>

</head>

<!-- Body BEGIN -->
<body>
    <div class="search-section">
        <a class="close-search" href="#"></a>
        <div class="d-flex justify-content-center align-items-center h-100">
            <form method="post" action="#" class="w-50">
                <div class="row">
                    <div class="col-10">
                        <input type="search" value="" class="form-control palce bg-transparent border-0 search-input" placeholder="Search Here ..." />
                    </div>
                    <div class="col-2 mt-3">
                         <button type="submit" class="btn bg-transparent text-white"> <i class="fas fa-search"></i> </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

    <div class="fables-forth-background-color fables-top-header-signin">
        <div class="container">
            <div class="row" id="top-row">
                <div class="col-12 col-sm-5 col-lg-5">
                <ul class="nav fables-footer-social-links just-left white-color fables-light-footer-links">
                    <li><a href="{{$kontak->facebook_link}}" target="_blank"><i class="fab fa-facebook"></i></a></li>
                    <li><a href="{{$kontak->instagram_link}}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                </ul>

                </div>
                <div class="col-12 col-sm-7 col-lg-7 text-right">
                    <p class="fables-third-text-color font-13"><span class="fables-iconphone"></span> Phone :  {{$kontak->phone}} &nbsp; <span class="fables-iconemail"></span> Email: {{$kontak->email}}</p>
                </div>

            </div>
        </div>
    </div>


    @include('nav')

    {{-- Content Begin --}}


    @yield('title')
    @section('slider')

    @show

    @yield('content')

    {{-- Content End --}}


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
    <div class="fables-footer-image fables-after-overlay white-color py-4 py-lg-5 bg-rules" id="footer">
        <div class="container">
            <div class="row">
                {{-- <div class="col-12 col-md-8 offset-md-2 col-lg-6 offset-lg-3 mt-2 mb-5 text-center">
                    <h2 class="font-30 semi-font mb-5">Newsletter</h2>
                    <form class="form-inline position-relative">
                    <div class="form-group fables-subscribe-formgroup">
                        <input type="email" class="form-control fables-subscribe-input fables-btn-rouned" placeholder="Your Email">
                    </div>
                    <button type="submit" class="btn fables-second-background-color fables-btn-rouned fables-subscribe-btn">Subscribe</button>
                    </form>

                </div> --}}
                <div class="col-12 col-lg-4 mb-4 mb-lg-0">
                    <a href="#" class="border-bottom pb-3 d-block mb-3 mt-minus-13 logo-space pt-3" style="background-color: #FFF;">
                            <div class="logo">
                                <div class="logo-image">
                                    <img src="{{asset('assets/images/logo.png')}}" alt="Masjid Jami Mariso" class="fables-logo">
                                </div>
                                <div class="logo-text">
                                    <h5>Masjid</h5>
                                    <h4>Jami Mariso</h4>
                                </div>
                            </div>
                    </a>
                    <p class="font-15 fables-white-text-color">
                        {{-- <p>{مَا كَانَ لِلْمُشْرِكِينَ أَنْ يَعْمُرُوا مَسَاجِدَ اللَّهِ شَاهِدِينَ عَلَى أَنْفُسِهِمْ بِالْكُفْرِ أُولَئِكَ حَبِطَتْ أَعْمَالُهُمْ وَفِي النَّارِ هُمْ خَالِدُونَ. إِنَّمَا يَعْمُرُ مَسَاجِدَ اللَّهِ مَنْ آمَنَ بِاللَّهِ وَالْيَوْمِ الآخِرِ وَأَقَامَ الصَّلاةَ وَآتَى الزَّكَاةَ وَلَمْ يَخْشَ إِلا اللَّهَ فَعَسَى أُولَئِكَ أَنْ يَكُونُوا مِنَ الْمُهْتَدِينَ}</p> --}}
                        <p>“Hanyalah yang memakmurkan masjid-masjid Allah ialah orang-orang yang beriman kepada Allah dan hari kemudian, serta tetap mendirikan shalat, menunaikan zakat dan tidak takut (kepada siapapun) selain Allah, maka merekalah yang termasuk golongan orang-orang yang selalu mendapat petunjuk (dari Allah Ta’ala)” (QS At-Taubah: 18).</p>
                    </p>

                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <h2 class="font-20 semi-font border-bottom pb-3">Kontak Kami</h2>
                <div class="my-3">
                        <h4 class="font-16 semi-font"><span class="fables-iconmap-icon fables-white-text-color pr-2 font-20 mt-1 d-inline-block"></span> Alamat</h4>
                        <p class="font-14 fables-white-text-color mt-2 ml-4">{{$kontak->alamat}}</p>
                    </div>
                    <div class="my-3">
                        <h4 class="font-16 semi-font"><span class="fables-iconphone fables-white-text-color pr-2 font-20 mt-1 d-inline-block"></span> Telepon </h4>
                        <p class="font-14 fables-white-text-color mt-2 ml-4">{{$kontak->phone}}</p>
                    </div>
                    <div class="my-3">
                        <h4 class="font-16 semi-font"><span class="fables-iconemail fables-white-text-color pr-2 font-20 mt-1 d-inline-block"></span> Email </h4>
                        <p class="font-14 fables-white-text-color mt-2 ml-4">{{$kontak->email}}</p>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <h2 class="font-20 semi-font border-bottom pb-3 mb-3">Telusuri Laman Kami</h2>
                    <ul class="nav fables-footer-links">
                        <li><a href="{{route('agenda')}}">Agenda</a></li>
                        <li><a href="{{route('jadwal')}}">Jadwal Jum'at</a></li>
                        <li><a href="{{route('laporan')}}">Laporan Keuangan</a></li>
                        <li><a href="{{route('pengurus')}}">Pengurus</a></li>
                        <li><a href="{{route('kegiatan')}}">Kegiatan</a></li>
                        <li><a href="{{route('lembaga')}}">Lembaga</a></li>
                    </ul>
                </div>

            </div>

            </div>
    </div>
    <div class="copyright fables-main-background-color mt-0 border-0 white-color">
            <ul class="nav fables-footer-social-links just-center fables-light-footer-links">
                <li><a href="{{$kontak->facebook_link}}" target="_blank"><i class="fab fa-facebook fa-2x"></i></a></li>
                <li><a href="{{$kontak->instagram_link}}" target="_blank"><i class="fab fa-instagram fa-2x"></i></a></li>
            </ul>
            <p class="mb-0">Copyright © siMasjid {{date('Y')}}. All rights reserved.</p>

    </div>
    <!-- /End Footer 2 Background Image -->

    <!-- WhatsHelp.io widget -->
    <script type="text/javascript">
    (function () {
        var options = {
            whatsapp: "{{$kontak->whatsapp}}", // WhatsApp number
            call: "{{$kontak->phone}}", // Call phone number
            call_to_action: "Haloo...Ada Yang Bisa Kami Bantu! ", // Call to action
            button_color: "#27aadc", // Color of button
            position: "right", // Position may be 'right' or 'left'
            order: "whatsapp,call", // Order of buttons
        };
        var proto = document.location.protocol, host = "whatshelp.io", url = proto + "//static." + host;
        var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
        s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
        var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    })();
    </script>
    <!-- /WhatsHelp.io widget -->

    <script src="{{asset('assets/vendor/loadscreen/js/ju-loading-screen.js')}}"></script>
    <script src="{{asset('assets/vendor/jquery-circle-progress/circle-progress.min.js')}}"></script>
    <script src="{{asset('assets/vendor/popper/popper.min.js')}}"></script>
    <script src="{{asset('assets/vendor/timeline/jquery.timelify.js')}}"></script>
    <script src="{{asset('assets/vendor/WOW-master/dist/wow.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
    <script src="{{asset('assets/vendor/bootstrap/js/bootstrap-4-navbar.js')}}"></script>
    <script src="{{asset('assets/vendor/portfolio-filter-gallery/jquery.isotope.min.js')}}"></script>
    <script src="{{asset('assets/vendor/portfolio-filter-gallery/portfolio-filter-gallery.js')}}"></script>
    <script src="{{asset('assets/vendor/owlcarousel/owl.carousel.min.js')}}"></script>
    <script src="{{asset('assets/vendor/fancybox-master/jquery.fancybox.min.js')}}"></script>
    <script src="{{asset('assets/vendor/video-background/jquery.mb.YTPlayer.js')}}"></script>
    <script src="{{asset('assets/custom/js/custom.js')}}"></script>

    {{-- <script>
        timeline(document.querySelectorAll('.timeline'), {
            forceVerticalMode: 700,
            mode: 'horizontal',
            verticalStartPosition: 'left',
            visibleItems: 4
        });
    </script> --}}

</body>
<!-- Body END -->

</html>
