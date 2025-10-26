
<?php
$comp=Formatter::identity('');
$kepala=DB::table('setting_basts')->where('kode','kepala')->first();
$pengelola=DB::table('setting_basts')->where('kode','pengelola')->first();
$sumber_logistik=DB::table('sumber_logistiks')->where('id',$transaksi->sumber_logistik_id)->first();

$kategori='';
if(isset($bencana->kategori)){
    $kategori=$bencana->kategori;
}

$jenis_bencana='';
if(isset($bencana->kategori)){
    $jenis_bencana=$bencana->jenis_bencana;
}

?>
<div style="text-align:center;">
    <img src="{{asset('assets/images/logo.png')}}" style="width:100px;">
        <h2 class="center mt-mb-0" >PEMERINTAH KABUPATEN GOWA</h2>
        <h2 class="center mt-mb-0" >DINAS SOSIAL</h2>
        <p class="center mt-mb-0">Jalan Mesjid Raya No. 30 Sungguminasa</p>
</div>
<hr class="s4">

<h3 class="center mt-mb-0" style="">BERITA ACARA SERAH TERIMA</h3>
<h3 class="center underline mt-mb-0" style="">BANTUAN LOGISTIK BENCANA {{Str::upper($kategori)}}</h3>
<h3 class="center mt-mb-0 font-light" style="">Nomor : {{$transaksi->no_bast}}</h3>
<br>
<p class="tab4">&emsp;&emsp;&emsp;Pada hari ini, {{Formatter::getDay($transaksi->tanggal)}} tanggal {{Formatter::tgl_indo($transaksi->tanggal)}}, yang bertanda tangan di bawah ini:</p>
<table class="table-identitas" style="width:100%">
    <tr>
        <td rowspan="5" width="5%">1</td>
    </tr>
    <tr>
        <td width="20%">Nama</td><td width="5%">:</td><td width="70%">{{$pengelola->nama}}</td>
    </tr>
    <tr>
        <td>Jabatan</td><td>:</td><td>{{$pengelola->jabatan}}</td>
    </tr>
    <tr>
        <td>Instansi</td><td>:</td><td>{{$pengelola->instansi}}</td>
    </tr>
    <tr>
        <td>Alamat</td><td>:</td><td>{{$pengelola->alamat}}</td>
    </tr>
</table>
<p class="tab4">&emsp;&emsp;&emsp;Selanjutnya disebut sebagai <b>PIHAK KESATU</b></p>

<table class="table-identitas" style="width:100%">
    <tr>
        <td rowspan="5" width="5%">2</td>
    </tr>
    <tr>
        <td width="20%">Nama</td><td width="5%">:</td><td width="70%">{{$transaksi->penerima_nama}}</td>
    </tr>
    <tr>
        <td>Jabatan</td><td>:</td><td>{{$transaksi->penerima_jabatan}}</td>
    </tr>
    <tr>
        <td>Instansi</td><td>:</td><td>{{$transaksi->penerima_instansi}}</td>
    </tr>
    <tr>
        <td>Alamat</td><td>:</td><td>{{$transaksi->penerima_alamat}}</td>
    </tr>
</table>
<p class="tab4">&emsp;&emsp;&emsp;Selanjutnya disebut sebagai <b>PIHAK KEDUA</b></p>
<br>
<p>
    PIHAK KESATU telah melaksanakan penyerahan barang bantuan penanggulangan bencana yang berasal dari {{$sumber_logistik->keterangan}} untuk Bantuan Tanggap Darurat Korban Bencana {{$kategori.' '.$jenis_bencana}} kepada PIHAK KEDUA dan PIHAK KEDUA menyatakan barang yang diterima dalam keadaan baik dan lengkap, berupa (daftar barang terlampir).
</p>
<br>
<p class="tab4">&emsp;&emsp;&emsp;Demikian Berita Acara Serah Terima ini dibuat untuk dipergunakan sebagaimana mestinya.</p>
<br>
<table class="w-100">
    <tr>
        <td class="center">
            <b>PIHAK KEDUA,</b>
            <br><br><br><br>
            <b class="underline">{{$transaksi->penerima_nama}}</b><br>
            @if(!empty($transaksi->penerima_nip))
            NIP. {{$transaksi->penerima_nip}}
            @endif
        </td>
        <td class="center">
            <b>PIHAK KESATU</b>,
            <br><br><br><br>
            <b class="underline">{{$pengelola->nama}}</b><br>
            NIP.  {{$pengelola->nip}}

        </td>
    </tr>
</table>
<br>
<table class="w-100">
    <tr>
        <td class="center">
            MENGETAHUI<br>
            {{$kepala->jabatan}}
            <br><br><br><br>
            <b class="underline">{{$kepala->nama}}</b><br>
            NIP. {{$kepala->nip}}
        </td>
    </tr>
</table>
