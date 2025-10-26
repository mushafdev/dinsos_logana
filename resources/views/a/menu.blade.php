@php
    $level=Session::get('role');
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
            $photo=DB::table('users')->select('photo')->where('id',Session::get('id'))->first();
            if(!empty($photo->photo)){
                $url_img=asset('storage/images/users/'.$photo->photo);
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
                    <a href="{{route('dashboard')}}" class="navigation-list {{ request()->is('dashboard') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-display1"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{route('grafik')}}" class="navigation-list {{ request()->is('grafik') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-graph2"></i>
                        Grafik
                    </a>
                </li>
                @if ($level=='a' || $level=='p')
                <li class="app-sidebar__heading">Manajemen Logistik</li>

                <li>
                    <a href="{{route('stok.main')}}" class="navigation-list {{ request()->is('stok','stok/*') ? '' : '' }}">
                        <i class="metismenu-icon pe-7s-box1"></i>
                        Persediaan
                    </a>
                </li>
                <li>
                    <a href="{{route('transaksi.main')}}" class="navigation-list {{ request()->is('transaksi','transaksi/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-note2"></i>
                        Transaksi
                    </a>
                </li>

                <li class="{{ request()->is('kategoribarangupdate','barangupdate') ? 'mm-active' : '' }}">
                    <a href="#" class="navigation-list {{ request()->is('kategoribarangupdate','barangupdate') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-albums"></i>
                        Barang
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                    <ul class="mm-collapse">
                        <li>
                            <a href="{{route('barangupdate.main')}}" class="{{ request()->is('barangupdate') ? 'mm-active' : '' }}">
                                Data Barang
                            </a>
                        </li>
                        <li>
                            <a href="{{route('jenisbarangupdate.main')}}" class="{{ request()->is('jenisbarangupdate') ? 'mm-active' : '' }}">
                                Jenis Barang
                            </a>
                        </li>
                        <li>
                            <a href="{{route('kategoribarangupdate.main')}}" class="{{ request()->is('kategoribarangupdate') ? 'mm-active' : '' }}">
                                Kategori Barang
                            </a>
                        </li>
                        {{-- <li>
                            <a href="{{route('asetbmnupdate.main')}}" class="{{ request()->is('asetbmnupdate') ? 'mm-active' : '' }}">
                                Aset BMN
                            </a>
                        </li> --}}
                    </ul>
                </li>
                {{-- <li class="{{ request()->is('admin/laporan','admin/laporan/*') ? 'mm-active' : '' }}">
                    <a href="#" class="navigation-list {{ request()->is('admin/laporan','admin/laporan/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-print"></i>
                        Laporan
                        <i class="metismenu-state-icon pe-7s-angle-down caret-left"></i>
                    </a>
                    <ul class="mm-collapse">
                        <li>
                            <a href="#" class="{{ request()->is('admin/laporan') ? 'mm-active' : '' }}">
                                Persediaan
                            </a>
                        </li>
                        <li>
                            <a href="#" class="{{ request()->is('admin/laporan') ? 'mm-active' : '' }}">
                                Barang Masuk
                            </a>
                        </li>
                        <li>
                            <a href="#" class="{{ request()->is('admin/laporan') ? 'mm-active' : '' }}">
                                Transfer Keluar
                            </a>
                        </li>
                        <li>
                            <a href="#" class="{{ request()->is('admin/laporan') ? 'mm-active' : '' }}">
                                Habis Pakai
                            </a>
                        </li>
                        <li>
                            <a href="#" class="{{ request()->is('admin/laporan') ? 'mm-active' : '' }}">
                                Mutasi
                            </a>
                        </li>
                        <li>
                            <a href="#" class="{{ request()->is('admin/laporan') ? 'mm-active' : '' }}">
                                Buku Persediaan
                            </a>
                        </li>
                    </ul>
                </li> --}}
                <li class="app-sidebar__heading">Manajemen Bencana</li>

                <li>
                    <a href="{{route('bencana.laporan')}}" class="navigation-list {{ request()->is('laporan/bencana','laporan/bencana/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-info"></i>
                        Laporan Kejadian {!!$menunggu!!}
                    </a>
                </li>
                <li>
                    <a href="{{route('bencana.main')}}" class="navigation-list {{ request()->is('bencana','bencana/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Data Bencana
                    </a>
                </li>
                <li>
                    <a href="{{route('admin.kecamatan.main')}}" class="navigation-list {{ request()->is('admin/kecamatan','teams') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Daftar Operator
                    </a>
                </li>
                @endif



                @if ($level=='a')
                <li class="app-sidebar__heading">Master</li>

                <li>
                    <a href="{{route('jenisbencanaupdate.main')}}"  class="navigation-list {{ request()->is('jenisbencanaupdate','jenisbencanaupdate/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Jenis Bencana
                    </a>
                </li>
                <li>
                    <a href="{{route('infrastrukturupdate.main')}}"  class="navigation-list {{ request()->is('infrastruktur','infrastruktur/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Infrastruktur
                    </a>
                </li>
                <li>
                    <a href="{{route('sumberlogistikupdate.main')}}"  class="navigation-list {{ request()->is('sumberlogistikupdate','sumberlogistikupdate/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Sumber Logistik
                    </a>
                </li>
                <li>
                    <a href="{{route('gudangupdate.main')}}"  class="navigation-list {{ request()->is('gudangupdate','gudangupdate/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Gudang Tujuan
                    </a>
                </li>
                <li>
                    <a href="{{route('satuanupdate.main')}}"  class="navigation-list {{ request()->is('satuanupdate','satuanupdate/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Satuan Barang
                    </a>
                </li>
                <li>
                    <a href="{{route('bastupdate.main')}}"  class="navigation-list {{ request()->is('bastupdate','bastupdate/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-angle-right-circle"></i>
                        Pengaturan BAST
                    </a>
                </li>
                <li>
                    <a href="{{route('users.main')}}" class="navigation-list {{ request()->is('users','users/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-users"></i>
                        User
                    </a>
                </li>


                @endif


                <li class="app-sidebar__heading">Akun</li>
                <li>
                    <a href="{{route('accountupdate.main')}}" class="navigation-list {{ request()->is('accountupdate','accountupdate/*') ? 'mm-active' : '' }}">
                        <i class="metismenu-icon pe-7s-user"></i>
                        Akun
                    </a>
                </li>

                <li>
                    <a href="{{route('admin_login.logout')}}" class="navigation-list">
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
