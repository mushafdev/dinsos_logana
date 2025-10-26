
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

<h3 class=" mt-mb-0 font-light" style="">Daftar Lampiran Berita Acara Serah Terima</h3>
<h3 class=" mt-mb-0 font-light" style="">Nomor 	: {{$transaksi->no_bast}}</h3>
<h3 class=" mt-mb-0 font-light" style="">Tanggal	: {{Formatter::tgl_indo($transaksi->tanggal)}}</h3>
<br>
<h3 class="center font-light">DAFTAR NAMA PENERIMA BANTUAN LOGISTIK<br>
    BANTUAN TANGGAP DARURAT KORBAN BENCANA {{Str::upper($kategori)}}<br>
    {{Str::upper($transaksi->tujuan)}}</h3>
<br>
<table class="w-100 table">
    <thead>
        <tr>
            <th width="8%">NO</th>
            <th width="30%">NAMA PENERIMA</th>
            <th width="50%">ALAMAT PENERIMA</th>
            <th width="10%">TTD</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($list_korban as $k )
        <tr>
            <td class="center">{{$loop->iteration}}</td>
            <td>{{$k->nama}}</td>
            <td>{{$k->alamat}}</td>
            <td></td>
        </tr>
        @endforeach
    </tbody>


</table><br>
<table class="w-100">
    <tr>
        <td class="center" width="50%">
        </td>
        <td class="center">
            MENGETAHUI<br>
            <br><br><br><br>
            <b class="underline">{{$transaksi->penerima_nama}}</b><br>
            @if(!empty($transaksi->penerima_nip))
            NIP. {{$transaksi->penerima_nip}}
            @endif

        </td>
    </tr>
</table>
