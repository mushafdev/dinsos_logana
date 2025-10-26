@php
$teams=DB::table('teams')->where('id',$id_anggota)->first();
@endphp
<div class="app-sidebar sidebar-shadow sidebar-text-white">
    <div class="app-header__logo">
        <div class="logo-src"></div>
        <div class="header__pane ml-auto">
            <div>
                <button type="button" class="hamburger close-sidebar-btn hamburger--elastic" data-class="closed-sidebar">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
    <div class="app-header__mobile-menu">
        <div>
            <button type="button" class="hamburger hamburger--elastic mobile-toggle-nav">
                <span class="hamburger-box">
                    <span class="hamburger-inner"></span>
                </span>
            </button>
        </div>
    </div>
    <div class="app-header__menu">
        <span>
            <button type="button" class="btn-icon btn-icon-only btn btn-danger btn-sm mobile-toggle-header-nav">
                <span class="btn-icon-wrapper">
                    <i class="fa fa-ellipsis-v fa-w-6"></i>
                </span>
            </button>
        </span>
    </div>
    <div class="logo-src" style="padding: 10px;">
        @php
          $photo=DB::table('teams')->select('photo')->where('id',Session::get('id'))->first();
        if(!empty($photo->photo)){
            $url_img=asset('storage/images/teams/'.$photo->photo);
        }else{
            $url_img=asset('assets/images/user.png');
        }
        @endphp
        <img src="{{$url_img}}" alt="">
        <p>{{Session::get('name')}}</p>
    </div>

    <div class="scrollbar-sidebar" style="margin-top: 230px;">
        <div class="app-sidebar__inner">
            <ul class="vertical-nav-menu" style="margin-top: -11px !important;" id="navigation">
                <li class="app-sidebar__heading">Dashboard</li>
                <li>
                    <a href="{{route('account',Str::slug(Session::get('name')))}}" class="navigation-list {{ request()->is('account/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-display1"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{route('bencana.create')}}" class="navigation-list {{ request()->is('bencana/create','bencana/create/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-plus"></i>
                        Buat Laporan
                    </a>
                </li>
                <li>
                    <a href="{{route('bencana.main')}}" class="navigation-list {{ request()->is('bencana','bencana/edit/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-info"></i>
                        Daftar Laporan 
                    </a>
                </li>

                <li>
                    <a href="{{route('account.view')}}" class="navigation-list {{ request()->is('accountview') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-user"></i>
                        Account
                    </a>
                </li>
                <li>
                    <a href="{{route('login.logout')}}" class="navigation-list">
                        <i class="metismenu-icon pe-7s-power"></i>
                        Logout
                    </a>
                </li>


            </ul>
        </div>
    </div>
</div>

<script>

</script>
