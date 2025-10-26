<?php
$comp=Formatter::identity('');
$kepala=DB::table('setting_basts')->where('kode','kepala')->first();
$pengelola=DB::table('setting_basts')->where('kode','pengelola')->first();
$sumber_logistik=DB::table('sumber_logistiks')->where('id',$transaksi->sumber_logistik_id)->first();
$jenis_barang=$list_barang->pluck('jenis_barang','jenis_barang_id')->unique();
$alphabet = range('A', 'Z');

?>

<h3 class=" mt-mb-0 font-light" style="">Daftar Lampiran Berita Acara Serah Terima</h3>
<h3 class=" mt-mb-0 font-light" style="">Nomor 	: {{$transaksi->no_bast}}</h3>
<h3 class=" mt-mb-0 font-light" style="">Tanggal	: {{Formatter::tgl_indo($transaksi->tanggal)}}</h3>
<br>
<h3 class="center font-light">REKAPITULASI PENGIRIMAN BANTUAN LOGISTIK BENCANA<br>
    KE {{Str::upper($transaksi->tujuan)}}</h3>
<br>
<table class="w-100 table">
    <thead>
        <tr>
            <th>NO</th>
            <th>URAIAN BARANG</th>
            <th>SATUAN</th>
            <th>JUMLAH</th>
            <th>HARGA SATUAN</th>
            <th>TOTAL HARGA</th>
        </tr>
    </thead>
    <tbody>
        @php
            $total=0;
            $a=0;
        @endphp
        @foreach($jenis_barang as $key=>$val)

        <tr>
            <td class="center bold">{{$alphabet[$a]}}</td>
            <td class="bold" colspan="5">{{$val}}</td>
        </tr>
            {{-- LIST --}}
            @foreach ($list_barang->where('jenis_barang_id',$key) as $lb )
            @php
                $total+=$lb->sub_total;
            @endphp
            <tr>
                <td class="center">{{$loop->iteration}}</td>
                <td>{{$lb->barang}}</td>
                <td class="center">{{$lb->satuan}}</td>
                <td class="center">{{$lb->qty}}</td>
                <td class="right">{{Formatter::toRp($lb->harga)}}</td>
                <td class="right">{{Formatter::toRp($lb->sub_total)}}</td>
            </tr>
            @endforeach
            {{-- END LIST --}}
            @php
                $a++;
            @endphp
        @endforeach

        {{-- <tr>
            <td class="center bold">A</td>
            <td class="bold" colspan="5">PERMAKANAN / MINUMAN</td>
        </tr>

        <tr>
            <td class="center">1</td>
            <td>Makanan Anak</td>
            <td class="center">Paket</td>
            <td class="center">50</td>
            <td class="right">10.000</td>
            <td class="right">50.000</td>
        </tr>
        <tr>
            <td class="center">2</td>
            <td>Air Minum Kemasan</td>
            <td class="center">Dus</td>
            <td class="center">40</td>
            <td class="right">10.000</td>
            <td class="right">40.000</td>
        </tr>
        <tr>
            <td class="center bold">B</td>
            <td class="bold" colspan="5">PERLENGKAPAN KELUARGA</td>
        </tr>
        <tr>
            <td class="center">1</td>
            <td>Family Kit</td>
            <td class="center">Paket</td>
            <td class="center">50</td>
            <td class="right">10.000</td>
            <td class="right">50.000</td>
        </tr> --}}
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5">JUMLAH TOTAL</th>
            <th class="right">{{Formatter::toRp($total)}}</th>
        </tr>
    </tfoot>


</table><br>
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
