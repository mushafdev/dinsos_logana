
<?php
$comp=Formatter::identity('');
?>
<h3 class="center bold">ASSESMENT KEJADIAN BENCANA </h3>
<div style="border:2px solid black; padding:-2px">

<table style="width: 100%;border-collapse: collapse;">
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;border-collapse: collapse;">
                <tr>
                    <td class="border" colspan="3">
                        JENIS BENCANA &emsp; : <b>{{$q->kategori. ' ('.$q->jenis_bencana.')'}}</b>
                    </td>
                    <td class="border center" colspan="3">
                        CONTACT PERSON
                    </td>
                </tr>
                <tr>
                    <td class="border-top-bottom">
                        DESA/KELUARAHAN
                    </td>
                    <td class="border-top-bottom center">:</td>
                    <td class="border-top-bottom">{{$q->desa}}</td>
                    <td style="" rowspan="3" colspan="3" class="border center uppercase">
                        {{$q->pelapor}}<br>
                        Telp.{{$q->pelapor_telephone}}
                    </td>
                </tr>
                <tr>
                    <td class="border-top-bottom">
                        KECAMATAN
                    </td>
                    <td class="border-top-bottom center">:</td>
                    <td class="border-top-bottom">{{$q->kecamatan}}</td>
                </tr>
                <tr>
                    <td class="border-top-bottom">
                        KABUPATEN/KOTA
                    </td>
                    <td class="border-top-bottom center">:</td>
                    <td class="border-top-bottom">GOWA</td>
                </tr>
                <tr>
                    <td class="border-top-bottom">
                        HARI/TANGGAL
                    </td>
                    <td class="border-top-bottom center">:</td>
                    <td class="border-top-bottom">{{Formatter::tgl_indo(Formatter::getDateDatetime($q->waktu))}}</td>
                    <td class="border-top-bottom">
                        PUKUL
                    </td>
                    <td class="border-top-bottom center">:</td>
                    <td class="border-top-bottom">{{Formatter::getTimeDatetime($q->waktu)}}</td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
            <td class="border center bold">DATA DAMPAK BENCANA</td>
    </tr>
    <tr>
            <td class="border bold">
                A. KORBAN
            </td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%">

                <tr style="margin: 0px;">
                    <td style="padding: 0px;">
                        <table style="width:100%">
                            <tr>
                                <td class="border center">
                                    KK
                                </td>
                                <td class="border center">
                                    JIWA
                                </td>
                                <td class="border center">
                                    MENINGGAL (JIWA)
                                </td>
                                <td class="border center">
                                    HILANG (JIWA)
                                </td>
                                <td class="border center">
                                    MENGUNGSI (JIWA)
                                </td>

                            </tr>
                            <tr>
                                @php
                                    $kk=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND kk_ak='KK'")->count();
                                    $jiwa=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id'")->count();
                                    $meninggal=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='m'")->count();
                                    $hilang=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='h'")->count();
                                    $mengungsi=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='ms'")->count();
                                @endphp
                                <td class="border center">{{$kk}}</td>
                                <td class="border center">{{$jiwa}}</td>
                                <td class="border center">{{$meninggal}}</td>
                                <td class="border center">{{$hilang}}</td>
                                <td class="border center">{{$mengungsi}}</td>


                            </tr>
                        </table>
                    </td>
                </tr>
                <tr style="">
                    <td style="padding: 0px;">
                        <table style="width:100%;">
                            <tr>
                                <td class="border middle center" width="30%" rowspan="2">
                                    LUKA
                                </td>
                                <td class="border center" width="30%">
                                    LUKA BERAT (JIWA)
                                </td>
                                <td class="border center" width="30%">
                                    LUKA RINGAN (JIWA)
                                </td>
                            </tr>
                            <tr>
                                @php
                                    $luka_berat=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='lb'")->count();
                                    $luka_ringan=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='lr'")->count();
                                @endphp
                                <td class="border center" width="30%">
                                    {{$luka_berat}}
                                </td>
                                <td class="border center" width="30%">
                                    {{$luka_ringan}}
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr style="">
                    <td style="padding: 0px;">
                        <table style="width:100%;">
                            <tr>
                                <td class="border middle center" width="30%" rowspan="3">
                                    KELOMPOK RENTAN
                                </td>
                                <td class="border center" colspan="2">
                                    BAYI
                                </td>
                                <td class="border center" colspan="2">
                                    DISABILITAS
                                </td>
                                <td class="border center" colspan="2">
                                    LANSIA 65>
                                </td>
                                <td class="border middle center" rowspan="2">
                                    IBU HAMIL
                                </td>
                            </tr>
                            <tr>
                                <td class="border center">
                                    L
                                </td>
                                <td class="border center" >
                                    P
                                </td>
                                <td class="border center">
                                    L
                                </td>
                                <td class="border center" >
                                    P
                                </td>
                                <td class="border center">
                                    L
                                </td>
                                <td class="border center" >
                                    P
                                </td>
                            </tr>
                            <tr>
                                @php
                                    $bayi_l=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND usia<=2 AND jenis_kelamin='L'")->count();
                                    $bayi_p=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND usia<=2 AND jenis_kelamin='P'")->count();
                                    $disabilitas_l=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND kelompok_rentan='d' AND jenis_kelamin='L'")->count();
                                    $disabilitas_p=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND kelompok_rentan='d' AND jenis_kelamin='P'")->count();
                                    $lansia_l=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND usia>=65 AND jenis_kelamin='L'")->count();
                                    $lansia_p=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND usia>=65 AND jenis_kelamin='P'")->count();
                                    $ibu_hamil=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND kelompok_rentan='ih'")->count();
                                @endphp
                                <td class="border center">{{$bayi_l}}</td>
                                <td class="border center">{{$bayi_p}}</td>
                                <td class="border center">{{$disabilitas_l}}</td>
                                <td class="border center">{{$disabilitas_p}}</td>
                                <td class="border center">{{$lansia_l}}</td>
                                <td class="border center">{{$lansia_p}}</td>
                                <td class="border center">{{$ibu_hamil}}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td class="border center bold">KELOMPOK SEKOLAH</td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                <tr>
                    <td class="border middle center bold" colspan="2">
                        SD
                    </td>
                    <td class="border center" width="30%">
                        JUMLAH
                    </td>
                </tr>
                @php
                    $sd_l=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND pendidikan='SD' AND jenis_kelamin='L'")->count();
                    $sd_p=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND pendidikan='SD' AND jenis_kelamin='P'")->count();
                    $smp_l=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND pendidikan='SMP' AND jenis_kelamin='L'")->count();
                    $smp_p=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND pendidikan='SMP' AND jenis_kelamin='P'")->count();
                    $sma_l=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND pendidikan='SMA' AND jenis_kelamin='L'")->count();
                    $sma_p=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND pendidikan='SMA' AND jenis_kelamin='P'")->count();

                @endphp
                <tr>
                    <td class="border center">
                        PUTRA
                    </td>
                    <td class="border center">
                        {{$sd_l}}
                    </td>
                    <td class="border center middle" rowspan="2">
                        {{$sd_l+$sd_p}}
                    </td>
                </tr>
                <tr>
                    <td class="border center">
                        PUTRI
                    </td>
                    <td class="border center">
                        {{$sd_p}}
                    </td>
                </tr>
                <tr>
                    <td class="border middle center bold" colspan="2">
                        SMP
                    </td>
                    <td class="border center" width="30%">
                        JUMLAH
                    </td>
                </tr>
                <tr>
                    <td class="border center">
                        PUTRA
                    </td>
                    <td class="border center">
                        {{$smp_l}}
                    </td>
                    <td class="border center middle" rowspan="2">
                        {{$smp_l+$smp_p}}
                    </td>
                </tr>
                <tr>
                    <td class="border center">
                        PUTRI
                    </td>
                    <td class="border center">
                        {{$smp_p}}
                    </td>
                </tr>
                <tr>
                    <td class="border middle center bold" colspan="2">
                        SMA
                    </td>
                    <td class="border center" width="30%">
                        JUMLAH
                    </td>
                </tr>
                <tr>
                    <td class="border center">
                        PUTRA
                    </td>
                    <td class="border center">
                        {{$sma_l}}
                    </td>
                    <td class="border center middle" rowspan="2">
                        {{$sma_l+$sma_p}}
                    </td>
                </tr>
                <tr>
                    <td class="border center">
                        PUTRI
                    </td>
                    <td class="border center">
                        {{$sma_p}}
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td class="border bold">
            B. INFRASTRUKTUR
        </td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                @php
                    $rumah_tinggal= array('rusak_ringan'=>'RUSAK RINGAN','rusak_berat'=>'RUSAK BERAT','rusak_total'=>'RUSAK TOTAL','jumlah'=>'JUMLAH','terendam'=>'TERENDAM');
                    $jumlah=0;
                @endphp
                <tr>
                    <td class="border middle center">
                        KONDISI
                    </td>
                    @foreach ($rumah_tinggal as $key=>$val )
                    @php
                        $val_show=DB::table('bencana_infrastruktur_rumah')->whereRaw("bencana_id='$q->id' AND kondisi='$key'")->first();
                        $perKondisi[$key]=0;
                        if($val_show){
                            $perKondisi[$key]=$val_show->jumlah;
                        }
                        $jumlah+=$perKondisi[$key];
                    @endphp
                    <td class="border center">
                        {{$val}}
                    </td>
                    @endforeach
                </tr>
                <tr>
                    <td class="border middle center">
                        RUMAH TINGGAL
                    </td>
                    @foreach ($rumah_tinggal as $key=>$val )
                    <td class="border center">
                        @php
                            if($key=='jumlah'){
                                echo $jumlah;
                            }else{
                                echo $perKondisi[$key];
                            }
                        @endphp
                    </td>
                    @endforeach
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td class="border bold">
            FASILITAS UMUM
        </td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                @php
                    $fasilitas_umum=DB::table('bencana_infrastruktur_umum')
                    ->leftJoin('infrastrukturs','infrastrukturs.id','=','bencana_infrastruktur_umum.infrastruktur_id')
                    ->select('bencana_infrastruktur_umum.*','infrastrukturs.infrastruktur')
                    ->whereRaw("bencana_id='$q->id'")->get();
                @endphp
                <tr>
                    @if ($fasilitas_umum->count()>0)
                    @foreach ($fasilitas_umum as $dt)
                    <td class="border middle center uppercase">
                        {{$dt->infrastruktur}}
                    </td>
                    @endforeach
                    @else
                    <td class="border middle center">
                        &nbsp;
                    </td>
                    @endif
                </tr>
                <tr>
                    @if ($fasilitas_umum->count()>0)
                    @foreach ($fasilitas_umum as $dt)
                    <td class="border middle center">
                        {{$dt->jumlah}}
                    </td>
                    @endforeach
                    @else
                    <td class="border middle center">
                        &nbsp;
                    </td>
                    @endif

                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td class="border bold">
            FASILITAS SOSIAL
        </td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                @php
                    $fasilitas_sosial=DB::table('bencana_infrastruktur_sosial')
                    ->leftJoin('infrastrukturs','infrastrukturs.id','=','bencana_infrastruktur_sosial.infrastruktur_id')
                    ->select('bencana_infrastruktur_sosial.*','infrastrukturs.infrastruktur')
                    ->whereRaw("bencana_id='$q->id'")->get();
                @endphp
                <tr>
                    @if ($fasilitas_sosial->count()>0)
                    @foreach ($fasilitas_sosial as $dt)
                    <td class="border middle center uppercase">
                        {{$dt->infrastruktur}}
                    </td>
                    @endforeach
                    @else
                    <td class="border middle center">
                        &nbsp;
                    </td>
                    @endif
                </tr>
                <tr>
                    @if ($fasilitas_sosial->count()>0)
                    @foreach ($fasilitas_sosial as $dt)
                    <td class="border middle center">
                        {{$dt->jumlah}}
                    </td>
                    @endforeach
                    @else
                    <td class="border middle center">
                        &nbsp;
                    </td>
                    @endif

                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                <tr>
                    <td class="border bold">
                        C. KEBUTUHAN MENDESAK
                    </td>
                    <td class="border bold">
                        D. KEBUTUHAN SARAN
                    </td>
                </tr>
                <tr>
                    <td class="border">
                        @if (!empty($q->kebutuhan_mendesak))
                        {{$q->kebutuhan_mendesak}}
                        @else
                        <br><br><br><br><br><br>
                        @endif
                    </td>
                    <td class="border">
                        @if (!empty($q->saran))
                        {{$q->saran}}
                        @else
                        <br><br><br><br><br><br>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                <tr>
                    <td class="border bold">
                        E. BANTUAN YANG TELAH DISALURKAN DINAS SOSIAL (DI ISI SETELAH PENYALURAN)
                    </td>
                </tr>
                <tr>
                    <td class="border bold">
                        <br><br><br><br><br><br>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</div>
<br>
<table style="width: 100%">
    <tr>
        <td style="padding: 0px;">
            <table style="width:100%;">
                <tr>
                    <td class="bold" width="60%"></td>
                    <td class="center">
                        Gowa, {{Formatter::tgl_indo(date('Y-m-d'))}}<br>
                        Petugas Assesment<br><br><br><br>(..............................)
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
{{-- <tocpagebreak>

<pagebreak> --}}

