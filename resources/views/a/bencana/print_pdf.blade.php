<?php
// $comp=Formatter::identity('');
?>
<table style="width:100%">
    <tr>
        <td width="12%">
            <img class="logo" src="{{asset('assets/images/logo.png')}}" style="width: 10%;"></img>
        </td>
        <td>

            <h3 class="grey">DINAS SOSIAL KABUPATEN GOWA</h3>
            {{-- <h4 class="grey"></h4> --}}
            <p>Jalan Mesjid Raya No. 30 Sungguminasa</p>
            <h2 style="color: #2796f7;text-transform:uppercase"><?=$title?></h2>
            <h4 class="grey"><?=$subtitle?></h4>
            <p></p>
        </td>
        <td style="text-align:right;">
        </td>
    </tr>
</table>
<table class="bpmTopic">
<thead>
    <tr class="oddrow">
        <th scope="col" class="text-center">No</th>
        <th scope="col">Kategori</th>
        <th scope="col">Jenis Bencana</th>
        <th scope="col">Waktu</th>
        <th scope="col">Lokasi</th>
        <th scope="col">Status</th>
        <th scope="col">Keterangan</th>
    </tr>
</thead>
<tbody>
    <?php
    $no=1;
    $cek_row=$q->count();
    if($cek_row>0){
        foreach($q as $dt){
            echo '<tr>';
            echo '<td class="center">'.$no++.'</td>';
            echo '<td class="left">'. $dt->kategori.'</td>';
            echo '<td class="left">'. $dt->jenis_bencana.'</td>';
            echo '<td class="left">'. $dt->waktu.'</td>';
            echo '<td class="left">'. $dt->lokasi.'</td>';
            echo '<td class="left">'. $dt->status.'</td>';
            echo '<td class="left">'. $dt->keterangan_verifikasi.'</td>';
            echo '</tr>';
        }
    }else{
        echo '<tr>';
        echo '<td class="center" colspan="7"><i>Data Kosong</i></td>';
        echo '</tr>';
    }

    ?>
</tbody>
</table>

