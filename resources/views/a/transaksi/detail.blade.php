@extends('a.main')

@section('content')

<style>
    .table-form{
        font-size: 11pt !important;
    }
    .table-form td{
        padding: 3px 3px 3px 0px;
        vertical-align: top;
    }

    .btn-top-right{
        position: absolute;
        top: 0;
        right: 0;
        margin: 5px;
        z-index: 3;
    }
</style>

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{$icon}} text-white">
                </i>
            </div>
            <div>{!!$title!!}
                <div class="page-title-subheading">
                    {!!$sub_title!!}
                </div>
            </div>
        </div>
        <div class="page-title-actions">
        <div class="text-right">
        </div>
        </div>
    </div>
</div>
<div class="row mb-2">
    <div class="col-md-12 p-0">
        <form role="form" name="form-user" id="form-user" class="form-horizontal">
            {{ csrf_field() }}
            <input type="hidden" id="id" name="id"  readonly />
            <input type="hidden" id="jenis" name="jenis" value=""  readonly />
            <div class="row">
                    <div class="col-md-4">
                        <div class="card p-3">
                            <div class="">
                                <h5 class="card-title">Info Transaksi</h5>
                                <div class="btn-top-right">
                                    <a href="{{route('transaksi.edit',Formatter::encrypt0($transaksi->id))}}" class="btn btn-light btn-sm" name="" id="">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                </div>

                            </div>
                            <table class="table-form">
                                <tr>
                                    <td colspan="2">{!!$jenis_show!!} </td>
                                </tr>
                                <tr>
                                    <td>Tanggal <b>{{Formatter::tgl_indo($transaksi->tanggal)}}</b></td>
                                </tr>
                                <tr>
                                    <td>No. BAST <b>{{$transaksi->no_bast?$transaksi->no_bast:'-'}}</b>
                                        @if ($jenis=='penyerahan-bansos')
                                        <a href="#" class="badge badge-success" data-id="{{$transaksi->no_bast}}" data-toggle="modal" data-target="#modal-bast"><i class="fa fa-file"></i> Dokumen</a>

                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Dasar Transaksi</td>
                                </tr>
                                <tr>
                                    <th>{{$transaksi->dasar?$transaksi->dasar:'-'}}</th>
                                </tr>
                                <tr>
                                    <td>Keterangan</td>
                                </tr>
                                <tr>
                                    <th>{{$transaksi->keterangan?$transaksi->keterangan:'-'}}</th>
                                </tr>

                            </table>
                            <hr>
                            <h5 class="card-title">Info Tujuan - Gudang</h5>
                            <table class="table-form">
                                <tr>
                                    <td colspan="2">Sumber Logistik {!!$transaksi->sumber_logistik?'<span class="badge badge-info">'.$transaksi->sumber_logistik.'</span>':'-'!!} </td>
                                </tr>
                                <tr>
                                    <td colspan="2">{!!'Tujuan '.$to_gudang!!} </td>
                                </tr>
                                <tr>
                                    <td colspan="2">{!!'Dari '.$from_gudang!!} </td>
                                </tr>

                            </table>
                        </div>
                    </div>
                    <div class="col-md-8 pl-md-0">
                        <div class="card p-3">
                            <h5 class="card-title">Info Barang</h5>
                            <div class="btn-top-right">
                                <a href="{{route('transaksi.barang',$transaksi->no_transaksi)}}?act=edit" class="btn btn-light btn-sm" name="" id="">
                                    <i class="fa fa-edit"></i> Edit
                                </a>
                            </div>
                            <table class="table table-stripped" style="font-size: 10pt !important;">
                                <thead>
                                    <th class="text-center">#</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th class="text-right">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-right">Sub Total</th>
                                </thead>
                                <tbody>
                                    @php
                                        $qty_total=0;
                                    @endphp
                                    @foreach ($list_barang as $b )
                                    @php
                                        $qty_total+=$b->qty;
                                    @endphp
                                    <tr>
                                        <td class="text-center">{{$loop->iteration}}</td>
                                        <td>{{$b->kode}}</td>
                                        <td>{{$b->barang}}</td>
                                        <td class="text-right">Rp.{{Formatter::toRp($b->harga)}}</td>
                                        <td class="text-center">{{$b->qty}}</td>
                                        <td class="text-right">Rp.{{Formatter::toRp($b->sub_total)}}</td>
                                    </tr>
                                    @endforeach


                                </tbody>
                                <tfoot>
                                        <th colspan="4">TOTAL</th>
                                        <th class="text-center">{{$qty_total}}</th>
                                        <th class="text-right">Rp.{{Formatter::toRp($transaksi->total)}}</th>
                                </tfoot>
                            </table>
                        </div>
                    </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-5 card p-3">
            <div class="modal-footer">
                <a href="{{route('transaksi.main')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a>

            </div>
</div>

<div class="modal fade mt-3" id="modal-bast" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
    <div class="modal-dialog modal-md mt-5" role="document">
      <div class="modal-content">
          <div class="modal-header tit-up">
            <h4 class="modal-title" id="form-title">Daftar Dokumen</h4>
          </div>
          <div class="modal-body customer-box text-center">
              {{-- <div class="buttonload modal-load">
                      <i class="fa fa-spinner fa-spin modal-load-spinner"></i>
              </div> --}}
              <h5>Nomor <br><span class="badge badge-danger" id="no_bast_show" style="padding: 6px 12px;font-size: 14pt;">{{$transaksi->no_bast}}</span> </h5>
              <input type="hidden" id="no_bast" name="no_bast" value="{{$transaksi->no_bast}}">
              <input type="hidden" id="bencana_id" name="bencana_id" value="{{Formatter::encrypt0($transaksi->bencana_id)}}">
              <input type="hidden" id="transaksi_id" name="transaksi_id" value="{{Formatter::encrypt0($transaksi->id)}}">
              <button type="button" class="btn btn-success btn-lg w-100 mt-3" name="dokumen_bast" id="dokumen_bast">
                <i class="fa fa-print"></i> DOKUMEN BAST</button>
              <button type="button" class="btn btn-warning btn-lg w-100 mt-3" name="rekapitulasi_pengiriman" id="rekapitulasi_pengiriman">
                <i class="fa fa-print"></i> REKAPITULASI PENGIRIMAN BANTUAN LOGISTIK</button>
              <button type="button" class="btn btn-info btn-lg w-100 mt-3" name="penerima_bantuan" id="penerima_bantuan">
                <i class="fa fa-print"></i> DAFTAR NAMA PENERIMA BANTUAN LOGISTIK </button>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-md" name="cancel" id="cancel" data-dismiss="modal">
              <i class="fa fa-ban"></i> Batal</button>
          </div>
      </div>
    </div>
  </div>
</div>


<script>
    $('document').ready(function(){

        $("#dokumen_bast").click(function(){
            window.open("{{route('dokumen.bast')}}?nomor="+$("#no_bast").val()+"&bid="+$("#bencana_id").val()+"&tid="+$("#transaksi_id").val());
        });
        $("#penerima_bantuan").click(function(){
            window.open("{{route('dokumen.penerima_bantuan')}}?nomor="+$("#no_bast").val()+"&bid="+$("#bencana_id").val()+"&tid="+$("#transaksi_id").val());
        });
        $("#rekapitulasi_pengiriman").click(function(){
            window.open("{{route('dokumen.rekapitulasi_pengiriman')}}?nomor="+$("#no_bast").val()+"&bid="+$("#bencana_id").val()+"&tid="+$("#transaksi_id").val());
        });

        $("#save").click(function(e) {
            e.preventDefault();
            if($('#form-user').parsley().validate()){
            var param = this;
            process1(param);
            var form = $('form')[0];
            var form_data = new FormData(form);
            ax_save = $.ajax({
                type    : 'POST',
                data    : form_data,
                contentType : false,
                processData : false,
                cache: false,
                async:true,
                url     : "{{route('transaksi.store')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                Swal.fire({
                        title: "Success!",
                        text: data.text,
                        type: "success",
                        timer: 2000
                    }).then((result) => {
                        location.replace("{{route('transaksi.main')}}");

                    });
                },
                error: function (reject) {
                    process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    $('#username').parsley().removeError('uniqueerror', {updateClass: true});
                    if( reject.status === 422 ) {
                        var data=reject.responseText;
                        var jsonResponse = JSON.parse(data);
                        var usernameError=jsonResponse.errors.username;
                        $('#username').parsley().addError('uniqueerror', {message: usernameError, updateClass: true});
                    }else{
                        Swal.fire("Error", "There is an error", "error");
                    }
                }
            });
            }else {
            return false();
            }

        });


    });


    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.fileName = input.files[0].name;
            reader.onload = function(e) {
                $('#img_show').attr('src', e.target.result);
                $('#file_name').text(e.target.fileName);
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    $("#userfile").change(function() {
        readURL(this);
    });
</script>
@endsection

