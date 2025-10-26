@php
 use App\Models\Profil;
 $profils=Profil::select('slug','title')->orderBy('urut', 'ASC')->get();
@endphp
<div class="fables-navigation fables-main-background-color py-3 py-lg-0">
    <div class="container">
               <div class="row">
                   <div class="col-12 col-md-12 col-lg-12 pr-md-0">
                       <nav class="navbar navbar-expand-md btco-hover-menu py-lg-2">

                            <a class="navbar-brand pl-0 logo-space" href="index.html" style="background-color: #FFF;">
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
                            <div class="fables-header-icons d-block d-sm-none">
                                <a href="#" class="open-search fables-third-text-color right  top-header-link px-3 px-md-2 px-lg-4 fables-second-hover-color border-0 max-line-height">
                                    <span class="fables-iconsearch-icon"></span>
                                </a>

                            </div>
                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#fablesNavDropdown" aria-controls="fablesNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="fables-iconmenu-icon text-white font-16"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="fablesNavDropdown">

                                <ul class="navbar-nav mx-auto fables-nav">
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('home')}}" id="sub-nav1" aria-haspopup="true" aria-expanded="false">
                                            Beranda
                                        </a>
                                    </li>
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle" href="#" id="sub-nav2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Profil
                                        </a>
                                        <ul class="dropdown-menu" aria-labelledby="sub-nav3">
                                            @foreach ($profils as $dt )
                                            <li><a class="dropdown-item" href="{{route('profil.detail',$dt->slug)}}">{{$dt->title}}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('agenda')}}" id="sub-nav3" aria-haspopup="true" aria-expanded="false">
                                            Agenda
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('jadwal')}}" id="sub-nav4" aria-haspopup="true" aria-expanded="false">
                                            Jadwal Jum'at
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('laporan')}}" id="sub-nav5" aria-haspopup="true" aria-expanded="false">
                                            Laporan Keuangan
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('pengurus')}}" id="sub-nav6" aria-haspopup="true" aria-expanded="false">
                                            Pengurus
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('kegiatan')}}" id="sub-nav7" aria-haspopup="true" aria-expanded="false">
                                            Kegiatan
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" href="{{route('lembaga')}}" id="sub-nav8" aria-haspopup="true" aria-expanded="false">
                                            Lembaga
                                        </a>
                                    </li>

                                    {{-- <li class="nav-item">
                                        <a class="nav-link" href="galery" id="sub-nav5" aria-haspopup="true" aria-expanded="false">
                                            Galery
                                        </a>
                                    </li> --}}
                                    {{-- <li class="nav-item d-none d-sm-block">
                                        <div class="fables-header-icons">
                                            <a href="#" class="open-search fables-third-text-color right  top-header-link px-3 px-md-2 px-lg-4 fables-second-hover-color border-0">
                                                <span class="fables-iconsearch-icon"></span>
                                            </a>
                                        </div>
                                    </li> --}}
                                </ul>

                    </div>
                </nav>
                   </div>
               </div>
    </div>
</div>
