<table style="width:100%;margin-bottom:10px;">
    <tr>
        {{-- <td width="12%">
        </td> --}}
        <td>

            <h2 class="grey">{{Formatter::identity()['title']}}</h2>
            <p>{{Formatter::identity()['sub_title']}}</p>
            <h2 style="color: #2796f7;text-transform:uppercase"><?=$title?></h2>
            <h4 class="grey"><?=$subtitle?></h4>
            <p></p>
        </td>
        <td style="text-align:right;">
        </td>
    </tr>
</table>
<table>
    <tr>
        <td>Sumber Logistik</td><td> : </td><td> {{$sumber_logistik}} </td>
    </tr>
    <tr>
        <td>Kode Barang</td><td> : </td><td> {{$detail_barang->kode}} </td>
    </tr>
    <tr>
        <td>Nama Barang</td><td> : </td><td> {{$detail_barang->barang}} </td>
    </tr>
    <tr>
        <td>Satuan</td><td> : </td><td> {{$detail_barang->satuan}} </td>
    </tr>
</table>
<table class="bpmTopic">
<thead>
    <tr class="oddrow">
        <th scope="col" class="left">Waktu</th>
        <th scope="col" class="left">No. Referensi</th>
        <th scope="col" class="left">Keterangan</th>
        <th scope="col" class="left">User</th>
        <th scope="col" class="right">Harga</th>
        <th scope="col" class="left">Masuk</th>
        <th scope="col" class="left">Keluar</th>
        <th scope="col" class="right">Total</th>
        <th scope="col" class="left">Saldo</th>
    </tr>
</thead>
<tbody>
    <?php
    $no=1;
    if($q_awal->count()>0){
            echo '<tr class="bg-info text-white">';
            echo '<td colspan="7">Saldo Awal</td>';
            echo '<td class="right">'.Formatter::toRp($nilai_persediaan).'</td>';
            echo '<td class="center">'.$saldo.'</td>';
            echo '</tr>';
        }
       
        foreach($q as $dt){
            $keterangan=$jenis_transaksi[$dt->jenis];
            $text='';
            $harga=$dt->harga;
            echo '<tr>';
            echo '<td>'.Formatter::todate2($dt->tanggal).'</td>';
            echo '<td>'.$dt->no_transaksi.'</td>';
            echo '<td>'.$keterangan.'</td>';
            echo '<td>'.$dt->user.'</td>';
            echo '<td class="right">'.Formatter::toRp($harga).'</td>';
            $reset='';
            if($in_out[$dt->jenis]=='in'){

                $sub_total=$dt->sub_total;
                $nilai_persediaan+=$sub_total;
                $saldo+=$dt->qty;
                echo '<td class="center">'.$dt->qty.'</td>';
                echo  '<td></td>';
            }elseif($in_out[$dt->jenis]=='out'){
                $text='text-danger';
                $sub_total=$dt->sub_total*-1;
                $nilai_persediaan+=$sub_total;
                $saldo-=$dt->qty;
                echo '<td></td>';
                echo  '<td class="center text-danger">'.$dt->qty.'</td>';
            }else{
                $sub_total=$dt->sub_total;
                $nilai_persediaan=$sub_total;
                $saldo=$dt->qty;
                $reset='bg-info text-white';
                echo '<td></td>';
                echo '<td></td>';
            }
            echo '<td class="right '.$text.'">'.Formatter::toRp($sub_total).'</td>';
            echo '<td class="center '.$reset.'">'.$saldo.'</td>';
            echo '</tr>';
        }
        echo '<tr class="alert alert-success">';
        echo '<th class="center" colspan="7"></th>';
        echo '<th class="right">'.Formatter::toRp($nilai_persediaan).'</th>';
        echo '<th class="center">'.$saldo.'</th>';
        echo '</tr>';

    ?>
</tbody>
</table>

