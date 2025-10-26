
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta http-equiv="Content-Language" content="en">
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}">
	<title>{{Formatter::identity()['title']}} - Registrasi</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no, shrink-to-fit=no" />
	<meta name="description" content="">
	<meta name="msapplication-tap-highlight" content="no">

    <link href="{{asset('assets/vendor/fontawesome/css/fontawesome-all.min.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/slick/slick.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/slick/slick-theme.css')}}" rel="stylesheet">
    <link href="{{asset('assets/vendor/slick/slick-custom.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!--Custom styles-->
	<link rel="stylesheet" type="text/css" href="{{asset('assets/custom/css/login.css')}}">
	<link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" id="bootstrap-css">
	<script src="{{asset('assets/vendor/bootstrap/js/bootstrap.min.js')}}"></script>
	<script src="{{asset('assets/vendor/jquery/jquery-3.3.1.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('assets/vendor/slick/slick.min.js')}}"></script>
    <script type="text/javascript" src="{{asset('assets/vendor/slick/slick-animation.js')}}"></script>
    <script type="text/javascript" src="{{asset('assets/vendor/slick/slick-custom.js')}}"></script>
	<!------ Include the above in your HEAD tag ---------->
    <style>


    </style>
</head>
<body>
<div class="container-fluid h-100 p-0">
	<div class="d-flex h-100">
        <div class="space-1">
            <div class="slide-x h-100">
                <div class="slide">
                    <div class="slide__img">
                        <img src="" alt="" data-lazy="{{asset('storage/images/slide-x/pexels-tima-miroshnichenko-6474449.jpg')}}" class="full-image animated h-100" data-animation-in="zoomInImage" style="width: 100% !important;"/>
                    </div>
                </div>
                <div class="slide">
                    <div class="slide__img">
                        <img src="" alt="" data-lazy="{{asset('storage/images/slide-x/pexels-thirdman-5582867.jpg')}}" class="full-image animated h-100" data-animation-in="zoomInImage" style="width: 100% !important;"/>
                    </div>
                </div>
                <div class="slide">
                    <div class="slide__img">
                        <img src="" alt="" data-lazy="{{asset('storage/images/slide-x/pexels-berk-ozdemir-3779817.jpg')}}" class="full-image animated h-100" data-animation-in="zoomInImage" style="width: 100% !important;"/>
                    </div>
                </div>
                <div class="slide">
                    <div class="slide__img">
                        <img src="" alt="" data-lazy="{{asset('storage/images/slide-x/pexels-tima-miroshnichenko-6615093.jpg')}}" class="full-image animated h-100" data-animation-in="zoomInImage" style="width: 100% !important;"/>
                    </div>
                </div>
                <div class="slide">
                    <div class="slide__img">
                        <img src="" alt="" data-lazy="{{asset('storage/images/slide-x/pexels-refargotohp-8850284.jpg')}}" class="full-image animated h-100" data-animation-in="zoomInImage" style="width: 100% !important;"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="h-100 d-flex justify-content-center align-items-center space-2">
            <div class="mx-auto app-login-box col-sm-12 col-md-10 col-lg-9">
                <div class="app-logo">
                    <img src="{{asset('assets/images/logo.png')}}" alt="">
                </div>
                @if ($respone=='respone_registrasi')
                <h4 class="mb-0">
                    <span class="d-block">Aktivasi Akun</span>
                </h4>
                <div class="alert-success p-4 mt-3">
                    <p>Hi, <b>{{$team->nama}}</b></p>
                    <p>
                        Link aktivasi telah dikirim ke email <b>{{$team->email}}</b>. <br>
                        <span>Silahkan cek email anda untuk aktivasi akun</span>
                    </p>
                    <a href="{{route('home')}}" class="text-success">Kembali ke halaman login</a>
                </div>

                @elseif ($respone=='respone_aktivasi')

                <h4 class="mb-0">
                    <span class="d-block text-success">Aktivasi Sukses</span>
                </h4>
                <div class="alert-success p-4 mt-3">
                    <p>Hi, <b>{{$team->nama}}</b></p>
                    <p>
                        Selamat anda sukses melakukan aktivasi akun.  <br>
                        <span>Silahkan login dan segera lengkapi berkas persyaratan anggota.</span>
                    </p>
                    <a href="{{route('home')}}" class="text-success">Kembali ke halaman login</a>
                </div>

                @elseif($respone=='lupa_password')

                <h4 class="mb-0">
                    <span class="d-block text-success">Link Update Akun Sukses Dikirim</span>
                </h4>
                <div class="alert-success p-4 mt-3">
                    <p>Hi, <b>{{$team->nama}}</b></p>
                    <p>
                        Selamat link update akun sukses dikirim ke email <b>{{$team->email}}</b>.  <br>
                        <span>Silahkan update username atau password anda.</span>
                    </p>
                    <a href="{{route('home')}}" class="text-success">Kembali ke halaman login</a>
                </div>

                @elseif($respone=='respone_update_akun')

                <h4 class="mb-0">
                    <span class="d-block text-success">Akun Berhasil Diupdate</span>
                </h4>
                <div class="alert-success p-4 mt-3">
                    <p>Hi, <b>{{$team->nama}}</b></p>
                    <p>
                        Selamat akun anda berhasil diupdate. <br>
                        <span>Silahkan login kembali</span>
                    </p>
                    <a href="{{route('home')}}" class="text-success">Kembali ke halaman login</a>
                </div>



                @endif


                {{-- <h6 class="mt-3">sudah punya akun? <a href="{{route('login')}}" class="text-red">Login</a></h6> --}}
                <div class="divider row"></div>
                <div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function showPass() {
  var x = document.getElementById("password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
}
</script>
</body>
</html>
