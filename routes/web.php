<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\u\LoginController;
use App\Http\Controllers\u\AccountController;
use App\Http\Controllers\u\DataPortofolioController;
use App\Http\Controllers\u\DataPendidikanKursusController;
use App\Http\Controllers\u\DataPkbController;
use App\Http\Controllers\u\DataKeprofesianController;
use App\Http\Controllers\u\PesanController;
use App\Http\Controllers\u\InformasiController;

use App\Http\Controllers\a\AdminLoginController;
use App\Http\Controllers\a\AdminController;
use App\Http\Controllers\a\UsersController;
use App\Http\Controllers\a\TeamsController;
use App\Http\Controllers\a\ProfilesUpdateController;
use App\Http\Controllers\a\ProfilUpdateController;
use App\Http\Controllers\a\KegiatanUpdateController;
use App\Http\Controllers\a\KontakUpdateController;
use App\Http\Controllers\a\ReportKasController;
use App\Http\Controllers\a\AccountUpdateController;
use App\Http\Controllers\a\InformasiUpdateController;
use App\Http\Controllers\a\KecamatanController;
use App\Http\Controllers\a\DesaController;
use App\Http\Controllers\a\JenisBencanaUpdateController;
use App\Http\Controllers\a\InfrastrukturUpdateController;
use App\Http\Controllers\a\SumberLogistikUpdateController;
use App\Http\Controllers\a\BarangUpdateController;
use App\Http\Controllers\a\KategoriBarangUpdateController;
use App\Http\Controllers\a\JenisBarangUpdateController;
use App\Http\Controllers\a\GudangUpdateController;
use App\Http\Controllers\a\SatuanUpdateController;
use App\Http\Controllers\a\TransaksiController;
use App\Http\Controllers\a\StokController;
use App\Http\Controllers\a\BastUpdateController;
use App\Http\Controllers\a\DocumentController;

use App\Http\Controllers\m\DataController;
use App\Http\Controllers\m\GrafikController;
use App\Http\Controllers\m\BencanaController;
use App\Http\Controllers\m\BencanaKorbanController;
use App\Http\Controllers\m\BencanaInfrastrukturController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [LoginController::class, 'index'])->name('home');
Route::get('/registrasi', [LoginController::class, 'registrasi'])->name('registrasi');
Route::get('/registrasi/respone', [LoginController::class, 'respone'])->name('registrasi.respone');
Route::post('/registrasi/store', [LoginController::class, 'registrasi_store'])->name('registrasi.store');
Route::get('/registrasi/aktivasi/{any}', [LoginController::class, 'aktivasi'])->name('registrasi.aktivasi');
Route::get('/login/lupa-akun', [LoginController::class, 'lupa_akun'])->name('login.lupa_akun');
Route::post('/login/kirim-link', [LoginController::class, 'kirim_link'])->name('login.kirim_link');
Route::post('/login/update-akun', [LoginController::class, 'update_akun'])->name('login.update_akun');
Route::get('/login/form-update-akun', [LoginController::class, 'form_update_akun'])->name('login.form_update_akun');
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login/authenticate', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::get('/logout', [LoginController::class, 'logout'])->name('login.logout');

Route::get('/admin_login', [AdminLoginController::class, 'index'])->name('admin_login');
Route::post('/admin_login/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin_login.authenticate');
Route::get('/admin_logout', [AdminLoginController::class, 'logout'])->name('admin_login.logout');

//AUTH
    Route::group(['middleware' => 'multiuser'], function () {
        Route::post('/teams/update', [TeamsController::class, 'update'])->name('teams.update');
        Route::post('/teams/update_account', [TeamsController::class, 'update_account'])->name('teams.update_account');

        // Grafik

        Route::get('/grafik', [GrafikController::class, 'index'])->name('grafik');
        Route::post('/grafik/admin/dashboard', [GrafikController::class, 'dashboard_admin'])->name('grafik.admin.dashboard');
        // Grafik
        //Bencana
        Route::get('/bencana', [BencanaController::class, 'index'])->name('bencana.main');
        Route::get('/laporan/bencana', [BencanaController::class, 'laporan'])->name('bencana.laporan');
        Route::get('/getBencana', [BencanaController::class, 'get_bencana'])->name('bencana.get_bencana');
        Route::get('/bencana/getLaporan', [BencanaController::class, 'get_laporan'])->name('bencana.get_laporan');
        Route::get('/bencana/create', [BencanaController::class, 'create'])->name('bencana.create');
        Route::get('/bencana/edit/{any}', [BencanaController::class, 'edit'])->name('bencana.edit');
        Route::get('/laporan/bencana/{any}', [BencanaController::class, 'detail'])->name('bencana.detail');
        Route::get('/bencana/akumulasi/{any}', [BencanaController::class, 'akumulasi'])->name('bencana.akumulasi');
        Route::get('/bencana/print', [BencanaController::class, 'print'])->name('bencana.print');
        Route::post('/bencana/store', [BencanaController::class, 'store'])->name('bencana.store');
        Route::post('/bencana/update', [BencanaController::class, 'update'])->name('bencana.update');
        Route::post('/bencana/update-kebutuhan-mendesak', [BencanaController::class, 'update_kebutuhan_mendesak'])->name('bencana.update_kebutuhan_mendesak');
        Route::post('/bencana/update-status', [BencanaController::class, 'update_status'])->name('bencana.update_status');
        Route::post('/bencana/kirim-laporan', [BencanaController::class, 'kirim_laporan'])->name('bencana.kirim_laporan');
        Route::post('/bencana/destroy', [BencanaController::class, 'destroy'])->name('bencana.destroy');
        Route::get('/bencana/get-image-table', [BencanaController::class, 'get_image_table'])->name('bencana.get_image_table');
        Route::get('/bencana/get-timeline', [BencanaController::class, 'get_timeline'])->name('bencana.get_timeline');
        Route::post('/bencana/delete-image-table', [BencanaController::class, 'delete_image_table'])->name('bencana.delete_image_table');

        //End Bencana

        //Korban
        Route::get('bencana/korban', [BencanaKorbanController::class, 'index'])->name('bencana.korban.main');
        Route::get('bencana/getkorban', [BencanaKorbanController::class, 'get_korban'])->name('bencana.korban.get_korban');
        Route::get('bencana/korban/create', [BencanaKorbanController::class, 'create'])->name('bencana.korban.create');
        Route::get('bencana/korban/edit/{any}', [BencanaKorbanController::class, 'edit'])->name('bencana.korban.edit');
        Route::post('bencana/korban/store', [BencanaKorbanController::class, 'store'])->name('bencana.korban.store');
        Route::post('bencana/korban/update', [BencanaKorbanController::class, 'update'])->name('bencana.korban.update');
        Route::post('bencana/korban/destroy', [BencanaKorbanController::class, 'destroy'])->name('bencana.korban.destroy');
        Route::get('bencana/korban/get_data', [BencanaKorbanController::class, 'get_data'])->name('bencana.korban.get_data');
        //End Korban

        //Infrastruktur
        Route::get('bencana/infrastruktur', [BencanaInfrastrukturController::class, 'index'])->name('bencana.infrastruktur.main');
        Route::get('bencana/getinfrastruktur', [BencanaInfrastrukturController::class, 'get_infrastruktur'])->name('bencana.infrastruktur.get_infrastruktur');
        Route::get('bencana/infrastruktur/create', [BencanaInfrastrukturController::class, 'create'])->name('bencana.infrastruktur.create');
        Route::get('bencana/infrastruktur/edit/{any}', [BencanaInfrastrukturController::class, 'edit'])->name('bencana.infrastruktur.edit');
        Route::post('bencana/infrastruktur/store', [BencanaInfrastrukturController::class, 'store'])->name('bencana.infrastruktur.store');
        Route::post('bencana/infrastruktur/update', [BencanaInfrastrukturController::class, 'update'])->name('bencana.infrastruktur.update');
        Route::post('bencana/infrastruktur/destroy', [BencanaInfrastrukturController::class, 'destroy'])->name('bencana.infrastruktur.destroy');
        Route::get('bencana/infrastruktur/get_data', [BencanaInfrastrukturController::class, 'get_data'])->name('bencana.infrastruktur.get_data');
        //End Infrastruktur

        //Data
        Route::get('/kabupaten_by_provinsi', [DataController::class, 'kabupaten_by_provinsi'])->name('data.kabupaten_by_provinsi');
        Route::get('/kecamatan_by_kabupaten', [DataController::class, 'kecamatan_by_kabupaten'])->name('data.kecamatan_by_kabupaten');
        Route::get('/desa_by_kecamatan', [DataController::class, 'desa_by_kecamatan'])->name('data.desa_by_kecamatan');
        Route::get('/sub_metode_bayar', [DataController::class, 'sub_metode_bayar'])->name('data.sub_metode_bayar');
        Route::get('/data_pasien', [DataController::class, 'pasien'])->name('data.pasien');
        //End Data


         //Team
        Route::get('/teams', [TeamsController::class, 'index'])->name('teams.main');
        Route::get('/pendaftaran-anggota-baru', [TeamsController::class, 'new_list'])->name('teams.new_list');
        Route::get('/getTeam', [TeamsController::class, 'get_teams'])->name('teams.get_teams');
        Route::get('/get-new-list', [TeamsController::class, 'get_new_list'])->name('teams.get_new_list');
        Route::get('/getDataSyaratDokumen', [TeamsController::class, 'get_data_syarat_dokumen'])->name('teams.get_data_syarat_dokumen');
        Route::get('/getDataPendidikan', [TeamsController::class, 'get_data_pendidikan'])->name('teams.get_data_pendidikan');
        Route::get('/getPendidikan', [TeamsController::class, 'get_pendidikan'])->name('teams.get_pendidikan');
        Route::get('/teams/create', [TeamsController::class, 'create'])->name('teams.create');
        Route::get('/teams/edit/{any}', [TeamsController::class, 'edit'])->name('teams.edit');
        Route::get('/teams/get_account', [TeamsController::class, 'get_account'])->name('teams.get_account');
        Route::post('/teams/store', [TeamsController::class, 'store'])->name('teams.store');
        Route::post('/teams/update', [TeamsController::class, 'update'])->name('teams.update');
        Route::post('/teams/update_catatan', [TeamsController::class, 'update_catatan'])->name('teams.update_catatan');
        Route::post('/teams/store_pendidikan', [TeamsController::class, 'store_pendidikan'])->name('teams.store_pendidikan');
        Route::post('/teams/store_syarat_dokumen', [TeamsController::class, 'store_syarat_dokumen'])->name('teams.store_syarat_dokumen');
        Route::post('/teams/destroy', [TeamsController::class, 'destroy'])->name('teams.destroy');
        Route::post('/teams/destroy_pendidikan', [TeamsController::class, 'destroy_pendidikan'])->name('teams.destroy_pendidikan');
        Route::get('/teams/export_excel', [TeamsController::class, 'export_excel'])->name('teams.export_excel');
        Route::get('/teams/export_excel_new', [TeamsController::class, 'export_excel_new'])->name('teams.export_excel_new');
        //End Team


    });


    Route::group(['middleware' => 'check.user.login:a,user'], function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        Route::get('/dokumen/bast', [DocumentController::class, 'bast'])->name('dokumen.bast');
        Route::get('/dokumen/penerima-bantuan', [DocumentController::class, 'penerima_bantuan'])->name('dokumen.penerima_bantuan');
        Route::get('/dokumen/rekapitulasi-pengiriman', [DocumentController::class, 'rekapitulasi_pengiriman'])->name('dokumen.rekapitulasi_pengiriman');

        //Users
        Route::get('/users', [UsersController::class, 'index'])->name('users.main');
        Route::get('/getUsers', [UsersController::class, 'get_users'])->name('users.get_users');
        Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');
        Route::get('/users/edit/{any}', [UsersController::class, 'edit'])->name('users.edit');
        Route::get('/users/get_account', [UsersController::class, 'get_account'])->name('users.get_account');
        Route::post('/users/store', [UsersController::class, 'store'])->name('users.store');
        Route::post('/users/update', [UsersController::class, 'update'])->name('users.update');
        Route::post('/users/update_account', [UsersController::class, 'update_account'])->name('users.update_account');
        Route::post('/users/destroy', [UsersController::class, 'destroy'])->name('users.destroy');
        //End Users

        //Transaksi
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.main');
        Route::get('/get-transaksi', [TransaksiController::class, 'get_transaksi'])->name('transaksi.get_transaksi');
        Route::get('/transaksi/create/{any}', [TransaksiController::class, 'create'])->name('transaksi.create');
        Route::get('/transaksi/edit/{any}', [TransaksiController::class, 'edit'])->name('transaksi.edit');
        Route::get('/transaksi/detail/{any}', [TransaksiController::class, 'detail'])->name('transaksi.detail');
        Route::get('/transaksi/atur-barang/{any}', [TransaksiController::class, 'set_barang'])->name('transaksi.barang');
        Route::post('/transaksi/store', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::post('/transaksi/store-barang', [TransaksiController::class, 'store_barang'])->name('transaksi.store_barang');
        Route::post('/transaksi/update-barang', [TransaksiController::class, 'update_barang'])->name('transaksi.update_barang');
        Route::post('/transaksi/update', [TransaksiController::class, 'update'])->name('transaksi.update');
        Route::post('/transaksi/destroy', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
        //End Transaksi

        //AccountUpdate
        Route::get('/accountupdate', [AccountUpdateController::class, 'index'])->name('accountupdate.main');
        Route::get('/getAccountUpdate', [AccountUpdateController::class, 'get_accountupdate'])->name('accountupdate.get_accountupdate');
        Route::get('/accountupdate/create', [AccountUpdateController::class, 'create'])->name('accountupdate.create');
        Route::get('/accountupdate/edit/{any}', [AccountUpdateController::class, 'edit'])->name('accountupdate.edit');
        Route::get('/accountupdate/get_account', [AccountUpdateController::class, 'get_account'])->name('accountupdate.get_account');
        Route::post('/accountupdate/update', [AccountUpdateController::class, 'update'])->name('accountupdate.update');
        Route::post('/accountupdate/update_account', [AccountUpdateController::class, 'update_account'])->name('accountupdate.update_account');
        //End AccountUpdate

         //Kecamatan
         Route::get('/admin/kecamatan', [KecamatanController::class, 'index'])->name('admin.kecamatan.main');
         Route::get('/admin/getkecamatan', [KecamatanController::class, 'get_kecamatan'])->name('admin.kecamatan.get_kecamatan');
         Route::get('/admin/kecamatan/create', [KecamatanController::class, 'create'])->name('admin.kecamatan.create');
         Route::get('/admin/kecamatan/edit/{any}', [KecamatanController::class, 'edit'])->name('admin.kecamatan.edit');
         Route::post('/admin/kecamatan/store', [KecamatanController::class, 'store'])->name('admin.kecamatan.store');
         Route::post('/admin/kecamatan/update', [KecamatanController::class, 'update'])->name('admin.kecamatan.update');
         Route::post('/admin/kecamatan/destroy', [KecamatanController::class, 'destroy'])->name('admin.kecamatan.destroy');
         Route::get('/admin/kecamatan/get_data', [KecamatanController::class, 'get_data'])->name('admin.kecamatan.get_data');
         //End Kecamatan

         //Desa
         Route::get('/admin/desa', [DesaController::class, 'index'])->name('admin.desa.main');
         Route::get('/admin/getdesa', [DesaController::class, 'get_desa'])->name('admin.desa.get_desa');
         Route::get('/admin/desa/create', [DesaController::class, 'create'])->name('admin.desa.create');
         Route::get('/admin/desa/edit/{any}', [DesaController::class, 'edit'])->name('admin.desa.edit');
         Route::post('/admin/desa/store', [DesaController::class, 'store'])->name('admin.desa.store');
         Route::post('/admin/desa/update', [DesaController::class, 'update'])->name('admin.desa.update');
         Route::post('/admin/desa/destroy', [DesaController::class, 'destroy'])->name('admin.desa.destroy');
         Route::get('/admin/desa/get_data', [DesaController::class, 'get_data'])->name('admin.desa.get_data');
         //End Desa

        //Informasi
        Route::get('/informasiupdate', [InformasiUpdateController::class, 'index'])->name('informasiupdate.main');
        Route::get('/getinformasiupdate', [InformasiUpdateController::class, 'get_informasiupdate'])->name('informasiupdate.get_informasiupdate');
        Route::get('/informasiupdate/create', [InformasiUpdateController::class, 'create'])->name('informasiupdate.create');
        Route::get('/informasiupdate/edit/{any}', [InformasiUpdateController::class, 'edit'])->name('informasiupdate.edit');
        Route::post('/informasiupdate/store', [InformasiUpdateController::class, 'store'])->name('informasiupdate.store');
        Route::post('/informasiupdate/update', [InformasiUpdateController::class, 'update'])->name('informasiupdate.update');
        Route::post('/informasiupdate/destroy', [InformasiUpdateController::class, 'destroy'])->name('informasiupdate.destroy');
        Route::get('/informasiupdate/delete_file', [InformasiUpdateController::class, 'delete_file'])->name('informasiupdate.delete_file');
        //End Informasi



        //Profiles
        Route::get('/profilesupdate', [ProfilesUpdateController::class, 'index'])->name('profilesupdate');
        Route::get('/getprofilesupdate', [ProfilesUpdateController::class, 'get_profiles_update'])->name('profilesupdate.get_profiles_update');
        Route::post('/profilesupdate/update', [ProfilesUpdateController::class, 'update'])->name('profilesupdate.update');
        //End Profiles

         //JenisBencana
         Route::get('/jenisbencanaupdate', [JenisBencanaUpdateController::class, 'index'])->name('jenisbencanaupdate.main');
         Route::get('/getjenisbencanaupdate', [JenisBencanaUpdateController::class, 'get_jenisbencanaupdate'])->name('jenisbencanaupdate.get_jenisbencanaupdate');
         Route::get('/jenisbencanaupdate/create', [JenisBencanaUpdateController::class, 'create'])->name('jenisbencanaupdate.create');
         Route::get('/jenisbencanaupdate/edit/{any}', [JenisBencanaUpdateController::class, 'edit'])->name('jenisbencanaupdate.edit');
         Route::post('/jenisbencanaupdate/store', [JenisBencanaUpdateController::class, 'store'])->name('jenisbencanaupdate.store');
         Route::post('/jenisbencanaupdate/update', [JenisBencanaUpdateController::class, 'update'])->name('jenisbencanaupdate.update');
         Route::post('/jenisbencanaupdate/destroy', [JenisBencanaUpdateController::class, 'destroy'])->name('jenisbencanaupdate.destroy');
         Route::get('/jenisbencanaupdate/get_data', [JenisBencanaUpdateController::class, 'get_data'])->name('jenisbencanaupdate.get_data');
         //End JenisBencana

         //SumberLogistik
         Route::get('/sumberlogistikupdate', [SumberLogistikUpdateController::class, 'index'])->name('sumberlogistikupdate.main');
         Route::get('/getsumberlogistikupdate', [SumberLogistikUpdateController::class, 'get_sumberlogistikupdate'])->name('sumberlogistikupdate.get_sumberlogistikupdate');
         Route::get('/sumberlogistikupdate/create', [SumberLogistikUpdateController::class, 'create'])->name('sumberlogistikupdate.create');
         Route::get('/sumberlogistikupdate/edit/{any}', [SumberLogistikUpdateController::class, 'edit'])->name('sumberlogistikupdate.edit');
         Route::post('/sumberlogistikupdate/store', [SumberLogistikUpdateController::class, 'store'])->name('sumberlogistikupdate.store');
         Route::post('/sumberlogistikupdate/update', [SumberLogistikUpdateController::class, 'update'])->name('sumberlogistikupdate.update');
         Route::post('/sumberlogistikupdate/destroy', [SumberLogistikUpdateController::class, 'destroy'])->name('sumberlogistikupdate.destroy');
         Route::get('/sumberlogistikupdate/get_data', [SumberLogistikUpdateController::class, 'get_data'])->name('sumberlogistikupdate.get_data');
         //End SumberLogistik

         //KategoriBarang
         Route::get('/kategoribarangupdate', [KategoriBarangUpdateController::class, 'index'])->name('kategoribarangupdate.main');
         Route::get('/getkategoribarangupdate', [KategoriBarangUpdateController::class, 'get_kategoribarangupdate'])->name('kategoribarangupdate.get_kategoribarangupdate');
         Route::get('/kategoribarangupdate/create', [KategoriBarangUpdateController::class, 'create'])->name('kategoribarangupdate.create');
         Route::get('/kategoribarangupdate/edit/{any}', [KategoriBarangUpdateController::class, 'edit'])->name('kategoribarangupdate.edit');
         Route::post('/kategoribarangupdate/store', [KategoriBarangUpdateController::class, 'store'])->name('kategoribarangupdate.store');
         Route::post('/kategoribarangupdate/update', [KategoriBarangUpdateController::class, 'update'])->name('kategoribarangupdate.update');
         Route::post('/kategoribarangupdate/destroy', [KategoriBarangUpdateController::class, 'destroy'])->name('kategoribarangupdate.destroy');
         Route::get('/kategoribarangupdate/get_data', [KategoriBarangUpdateController::class, 'get_data'])->name('kategoribarangupdate.get_data');
         //End KategoriBarang

         //JenisBarang
         Route::get('/jenisbarangupdate', [JenisBarangUpdateController::class, 'index'])->name('jenisbarangupdate.main');
         Route::get('/getjenisbarangupdate', [JenisBarangUpdateController::class, 'get_jenisbarangupdate'])->name('jenisbarangupdate.get_jenisbarangupdate');
         Route::get('/jenisbarangupdate/create', [JenisBarangUpdateController::class, 'create'])->name('jenisbarangupdate.create');
         Route::get('/jenisbarangupdate/edit/{any}', [JenisBarangUpdateController::class, 'edit'])->name('jenisbarangupdate.edit');
         Route::post('/jenisbarangupdate/store', [JenisBarangUpdateController::class, 'store'])->name('jenisbarangupdate.store');
         Route::post('/jenisbarangupdate/update', [JenisBarangUpdateController::class, 'update'])->name('jenisbarangupdate.update');
         Route::post('/jenisbarangupdate/destroy', [JenisBarangUpdateController::class, 'destroy'])->name('jenisbarangupdate.destroy');
         Route::get('/jenisbarangupdate/get_data', [JenisBarangUpdateController::class, 'get_data'])->name('jenisbarangupdate.get_data');
         //End JenisBarang

         //Gudang
         Route::get('/gudangupdate', [GudangUpdateController::class, 'index'])->name('gudangupdate.main');
         Route::get('/getgudangupdate', [GudangUpdateController::class, 'get_gudangupdate'])->name('gudangupdate.get_gudangupdate');
         Route::get('/gudangupdate/create', [GudangUpdateController::class, 'create'])->name('gudangupdate.create');
         Route::get('/gudangupdate/edit/{any}', [GudangUpdateController::class, 'edit'])->name('gudangupdate.edit');
         Route::post('/gudangupdate/store', [GudangUpdateController::class, 'store'])->name('gudangupdate.store');
         Route::post('/gudangupdate/update', [GudangUpdateController::class, 'update'])->name('gudangupdate.update');
         Route::post('/gudangupdate/destroy', [GudangUpdateController::class, 'destroy'])->name('gudangupdate.destroy');
         Route::get('/gudangupdate/get_data', [GudangUpdateController::class, 'get_data'])->name('gudangupdate.get_data');
         //End Gudang

         //Satuan
         Route::get('/satuanupdate', [SatuanUpdateController::class, 'index'])->name('satuanupdate.main');
         Route::get('/getsatuanupdate', [SatuanUpdateController::class, 'get_satuanupdate'])->name('satuanupdate.get_satuanupdate');
         Route::get('/satuanupdate/create', [SatuanUpdateController::class, 'create'])->name('satuanupdate.create');
         Route::get('/satuanupdate/edit/{any}', [SatuanUpdateController::class, 'edit'])->name('satuanupdate.edit');
         Route::post('/satuanupdate/store', [SatuanUpdateController::class, 'store'])->name('satuanupdate.store');
         Route::post('/satuanupdate/update', [SatuanUpdateController::class, 'update'])->name('satuanupdate.update');
         Route::post('/satuanupdate/destroy', [SatuanUpdateController::class, 'destroy'])->name('satuanupdate.destroy');
         Route::get('/satuanupdate/get_data', [SatuanUpdateController::class, 'get_data'])->name('satuanupdate.get_data');
         //End Satuan

         //Bast
         Route::get('/bastupdate', [BastUpdateController::class, 'index'])->name('bastupdate.main');
         Route::get('/getbastupdate', [BastUpdateController::class, 'get_bastupdate'])->name('bastupdate.get_bastupdate');
         Route::get('/bastupdate/create', [BastUpdateController::class, 'create'])->name('bastupdate.create');
         Route::get('/bastupdate/edit/{any}', [BastUpdateController::class, 'edit'])->name('bastupdate.edit');
         Route::post('/bastupdate/store', [BastUpdateController::class, 'store'])->name('bastupdate.store');
         Route::post('/bastupdate/update', [BastUpdateController::class, 'update'])->name('bastupdate.update');
         Route::post('/bastupdate/destroy', [BastUpdateController::class, 'destroy'])->name('bastupdate.destroy');
         Route::get('/bastupdate/get_data', [BastUpdateController::class, 'get_data'])->name('bastupdate.get_data');
         //End Bast

         //Barang
         Route::get('/barangupdate', [BarangUpdateController::class, 'index'])->name('barangupdate.main');
         Route::get('/getbarangupdate', [BarangUpdateController::class, 'get_barangupdate'])->name('barangupdate.get_barangupdate');
         Route::get('/barangupdate/create', [BarangUpdateController::class, 'create'])->name('barangupdate.create');
         Route::get('/barangupdate/edit/{any}', [BarangUpdateController::class, 'edit'])->name('barangupdate.edit');
         Route::post('/barangupdate/store', [BarangUpdateController::class, 'store'])->name('barangupdate.store');
         Route::post('/barangupdate/update', [BarangUpdateController::class, 'update'])->name('barangupdate.update');
         Route::post('/barangupdate/destroy', [BarangUpdateController::class, 'destroy'])->name('barangupdate.destroy');
         Route::get('/barangupdate/get_data', [BarangUpdateController::class, 'get_data'])->name('barangupdate.get_data');
         //End Barang

         //Stok
         Route::get('/stok', [StokController::class, 'index'])->name('stok.main');
         Route::get('/getstok', [StokController::class, 'get_stok'])->name('stok.get_stok');
         Route::get('/stok/get_data', [StokController::class, 'get_data'])->name('stok.get_data');
         Route::get('/stok/get-kartu-stok', [StokController::class, 'get_kartu_stok'])->name('stok.get_kartu_stok');
         Route::get('/stok/print-kartu-stok', [StokController::class, 'print_kartu_stok'])->name('stok.print_kartu_stok');
         //End Stok

         //Infrastruktur
         Route::get('/infrastrukturupdate', [InfrastrukturUpdateController::class, 'index'])->name('infrastrukturupdate.main');
         Route::get('/getinfrastrukturupdate', [InfrastrukturUpdateController::class, 'get_infrastrukturupdate'])->name('infrastrukturupdate.get_infrastrukturupdate');
         Route::get('/infrastrukturupdate/create', [InfrastrukturUpdateController::class, 'create'])->name('infrastrukturupdate.create');
         Route::get('/infrastrukturupdate/edit/{any}', [InfrastrukturUpdateController::class, 'edit'])->name('infrastrukturupdate.edit');
         Route::post('/infrastrukturupdate/store', [InfrastrukturUpdateController::class, 'store'])->name('infrastrukturupdate.store');
         Route::post('/infrastrukturupdate/update', [InfrastrukturUpdateController::class, 'update'])->name('infrastrukturupdate.update');
         Route::post('/infrastrukturupdate/destroy', [InfrastrukturUpdateController::class, 'destroy'])->name('infrastrukturupdate.destroy');
         Route::get('/infrastrukturupdate/get_data', [InfrastrukturUpdateController::class, 'get_data'])->name('infrastrukturupdate.get_data');
         //End Infrastruktur



         //Profil
        Route::get('/profilupdate', [ProfilUpdateController::class, 'index'])->name('profilupdate.main');
        Route::get('/getprofilupdate', [ProfilUpdateController::class, 'get_profilupdate'])->name('profilupdate.get_profilupdate');
        Route::get('/profilupdate/create', [ProfilUpdateController::class, 'create'])->name('profilupdate.create');
        Route::get('/profilupdate/edit/{any}', [ProfilUpdateController::class, 'edit'])->name('profilupdate.edit');
        Route::post('/profilupdate/store', [ProfilUpdateController::class, 'store'])->name('profilupdate.store');
        Route::post('/profilupdate/update', [ProfilUpdateController::class, 'update'])->name('profilupdate.update');
        Route::post('/profilupdate/destroy', [ProfilUpdateController::class, 'destroy'])->name('profilupdate.destroy');
         //End Profil

         //Kegiatan
        Route::get('/kegiatanupdate', [KegiatanUpdateController::class, 'index'])->name('kegiatanupdate.main');
        Route::get('/getkegiatanupdate', [KegiatanUpdateController::class, 'get_kegiatanupdate'])->name('kegiatanupdate.get_kegiatanupdate');
        Route::get('/kegiatanupdate/create', [KegiatanUpdateController::class, 'create'])->name('kegiatanupdate.create');
        Route::get('/kegiatanupdate/edit/{any}', [KegiatanUpdateController::class, 'edit'])->name('kegiatanupdate.edit');
        Route::post('/kegiatanupdate/store', [KegiatanUpdateController::class, 'store'])->name('kegiatanupdate.store');
        Route::post('/kegiatanupdate/update', [KegiatanUpdateController::class, 'update'])->name('kegiatanupdate.update');
        Route::post('/kegiatanupdate/destroy', [KegiatanUpdateController::class, 'destroy'])->name('kegiatanupdate.destroy');
         //End Kegiatan



          //Kontak
        Route::get('/kontakupdate', [KontakUpdateController::class, 'index'])->name('kontakupdate.main');
        Route::get('/getkontakupdate', [KontakUpdateController::class, 'get_kontakupdate'])->name('kontakupdate.get_kontakupdate');
        Route::get('/kontakupdate/create', [KontakUpdateController::class, 'create'])->name('kontakupdate.create');
        Route::get('/kontakupdate/edit/{any}', [KontakUpdateController::class, 'edit'])->name('kontakupdate.edit');
        Route::post('/kontakupdate/store', [KontakUpdateController::class, 'store'])->name('kontakupdate.store');
        Route::post('/kontakupdate/update', [KontakUpdateController::class, 'update'])->name('kontakupdate.update');
        Route::post('/kontakupdate/destroy', [KontakUpdateController::class, 'destroy'])->name('kontakupdate.destroy');
         //End Kontak




         //Kas
         Route::get('/report_kas', [ReportKasController::class, 'index'])->name('report.kas');
         Route::post('/get_report_kas', [ReportKasController::class, 'get_data_kas'])->name('report.get_data_kas');
         Route::get('/report_kas_print', [ReportKasController::class, 'print'])->name('report.kas_print');
         //End Kas
    });


    Route::group(['middleware' => 'check.user.login:x,team'], function () {
        Route::get('account/{any}', [AccountController::class, 'index'])->name('account');
        Route::get('data_pribadi/{any}', [AccountController::class, 'data_pribadi'])->name('data_pribadi');
        Route::get('data_pendidikan_kursus', [DataPendidikanKursusController::class, 'index'])->name('data_pendidikan_kursus');
        Route::get('data_portofolio', [DataPortofolioController::class, 'index'])->name('data_portofolio');
        Route::get('data_pkb', [DataPkbController::class, 'index'])->name('data_pkb');
        Route::get('data_keprofesian', [DataKeprofesianController::class, 'index'])->name('data_keprofesian');

        Route::get('inbox', [PesanController::class, 'inbox'])->name('inbox');
        Route::get('informasi', [InformasiController::class, 'index'])->name('informasi');

        //AccountUpdate
        Route::get('/accountview', [AccountController::class, 'view'])->name('account.view');
        Route::post('/account/update', [AccountController::class, 'update'])->name('account.update');
        //End AccountUpdate
    });
