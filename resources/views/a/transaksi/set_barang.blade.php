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
        z-index: 1000;
    }
</style>

@php
    if(Request::get('act')=='add'){
        $url_action= route('transaksi.store_barang');
    }elseif(Request::get('act')=='edit'){
        $url_action= route('transaksi.update_barang');
    }else{
        $url_action='#';
    }
@endphp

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
            <input type="hidden" id="transaksi_id" name="transaksi_id" value="{{Formatter::encrypt0($transaksi->id)}}"  readonly />
            <input type="hidden" id="jenis" name="jenis" value="{{$transaksi->jenis}}"  readonly />
            <div class="row">
                    <div class="col-md-12">
                        <div class="card p-3">
                            <div class="btn-top-right">
                                <a href="{{route('transaksi.detail',$transaksi->no_transaksi)}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                                    <i class="fa fa-arrow-left"></i> Kembali</a>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="">
                                        <h5 class="card-title">Info Transaksi</h5>

                                    </div>
                                    <table class="table-form">
                                        <tr>
                                            <td colspan="2">{!!$jenis_show!!} </td>
                                        </tr>
                                        @if(!empty($bencana))
                                        <tr>
                                            <td colspan="2">{!!'<span class="badge badge-info">'.Formatter::todate2(Formatter::getDateDateTime($bencana->waktu)).'</span><b> Bencana '.$bencana->kategori.'</b>, '.$bencana->jenis_bencana!!}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td>Tanggal <b>{{Formatter::tgl_indo($transaksi->tanggal)}}</b></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="card-title">Info Tujuan - Gudang</h5>
                                    <table class="table-form">
                                        <tr>
                                            <td colspan="2">Sumber Logistik {!!$transaksi->sumber_logistik?'<span class="badge badge-info">'.$transaksi->sumber_logistik.'</span>':'-'!!} </td>
                                        </tr>
                                        @if($transaksi->jenis=='transfer-keluar')
                                        <tr>
                                            <td colspan="2">{!!'Tujuan '.$to_gudang!!} {!!'Dari '.$from_gudang!!} </td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-12 mt-2">
                        <div class="card p-3">
                            <div class="table-action mb-2 d-flex justify-content-between">
                                <h5 class="card-title">Atur Barang</h5>
                                <div class="text-right">
                                    <button type="button"  class="btn btn-info btn-sm" name="" id="tambah-barang">
                                        <i class="fa fa-plus-circle"></i> Tambah
                                    </button>
                                </div>
                            </div>
                            <div class="table-place-full ">
                                <table class="table table-stripped" id="t_barang">
                                    <thead>
                                        <th>#</th>
                                        <th width="45%">Barang</th>
                                        <th width="20%">Harga</th>
                                        <th width="10%">Qty</th>
                                        <th width="20%">Sub Total</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @if ($list_barang->count()>0)
                                        @foreach ($list_barang as $lb )
                                        <tr>
                                            <td class="text-center no">{{$loop->iteration}}</td>

                                            <td class="text-left">
                                            <select class="form-control item select2" name="barang_id[]" style="width: 100%" required data-parsley-errors-container="#item-errors{{$loop->iteration}}">
                                            <option value=""></option>
                                            @foreach ($barangs as $b )
                                            <option value="{{$b->id}}" {{($b->id==$lb->barang_id)?'selected':''}} data-satuan="{{$b->satuan}}"  data-harga="{{Formatter::toRp($b->harga)}}">{{$b->kode}} - {{$b->barang}}</option>
                                            @endforeach
                                            </select>
                                            <span id="item-errors{{$loop->iteration}}"></span>
                                            </td>
                                            <td class="text-center"><input class="form-control text-right harga"  onkeyup="javascript:this.value=autoseparator(this.value);" type="text" name="harga[]" value="{{Formatter::toRp($lb->harga)}}" ></td>
                                            <td class="text-center"><input class="form-control text-center qty" type="number" min="1" name="qty[]" value="{{$lb->qty}}" ></td>
                                            <td class="text-center"><input class="form-control text-right subtotal" type="text" name="sub_total[]" value="{{Formatter::toRp($lb->sub_total)}}" readonly ></td>
                                            <td class="text-center"><button type="button" class="btn-shadow btn btn-danger delete_layanan"><span class="btn-icon-wrapper"><i class="fa fa-trash fa-w-20"></i></span></button></td>
                                        </tr>
                                        @endforeach
                                        @else
                                        @endif


                                    </tbody>
                                </table>
                            </div>
                            <div class="alert alert-info">
                                <div class="d-flex justify-content-between">
                                    <h3>Total</h3>
                                    <h3 id="total_show">{{Formatter::toRp($transaksi->total)}}</h3>
                                    <input type="hidden" id="total" name="total" value="{{$transaksi->total}}">
                                </div>

                            </div>

                        </div>
                    </div>
            </div>
        </form>
    </div>
</div>

<div class="row mb-5 card p-3">
            <div class="modal-footer">
                <a href="{{route('transaksi.detail',$transaksi->no_transaksi)}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                <i class="fa fa-arrow-left"></i> Kembali</a>
                <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
</div>


<script>
    $('document').ready(function(){

        $("#tambah-barang").click(function() {
            var i = $("#t_barang .no").length;
            i++;
            var html='';
            html+='<tr>';
            html+='<td class="text-center no">'+i+'</td>';

            html+='<td class="text-left">';
            html+='<select class="form-control item select2" name="barang_id[]" style="width: 100%" required data-parsley-errors-container="#item-errors'+i+'">';
            html+='<option value=""></option>';
            @foreach ($barangs as $b )
            html+='<option value="{{$b->id}}" data-satuan="{{$b->satuan}}"  data-harga="{{Formatter::toRp($b->harga)}}">{{$b->kode}} - {{$b->barang}}</option>';
            @endforeach
            html+='</select>';
            html+='<span id="item-errors'+i+'"></span>';
            html+='</td>';
            html+='<td class="text-center"><input class="form-control text-right harga"  onkeyup="javascript:this.value=autoseparator(this.value);" type="text" name="harga[]" value="0" ></td>';
            html+='<td class="text-center"><input class="form-control text-center qty" type="number" min="1" name="qty[]" value="1" ></td>';
            html+='<td class="text-center"><input class="form-control text-right subtotal" type="text" name="sub_total[]" value="0" readonly ></td>';
            html+='<td class="text-center">'+'<button type="button" class="btn-shadow btn btn-danger delete_layanan"><span class="btn-icon-wrapper"><i class="fa fa-trash fa-w-20"></i></span></button>'+'</td>';
            html+='</tr>';
            $('#t_barang tbody').append(html);
            $(".tr-empty").hide();

            $('.select2').select2({
                placeholder: "Ketik Kode/Nama Barang"
            });

            $(".item").change(function() {
                var harga=$(this).select2().find(":selected").data("harga")||0;
                var qty=$(this).closest('tr').find('td:eq(3) .qty').val();
                var harga_clean=parseFloat(removeSeparator(harga));

                var sub_total = parseFloat((harga_clean)*qty).toFixed(2);
                $(this).closest('tr').find('td:eq(2) .harga').val(autoseparatorShow(harga_clean));
                $(this).closest('tr').find('td:eq(4) .subtotal').val(autoseparatorShow(sub_total));
                update_total();
            });

            $(".qty,.harga").on('keyup change', function() {
                calcSubTotal($(this));
            })

            function calcSubTotal(param){
                var harga=param.closest('tr').find('td:eq(2) .harga').val()||0;
                var qty=param.closest('tr').find('td:eq(3) .qty').val();
                var harga_clean=parseFloat(removeSeparator(harga));
                var sub_total = parseFloat((harga_clean)*qty).toFixed(2);
                param.closest('tr').find('td:eq(4) .subtotal').val(autoseparatorShow(sub_total));
                update_total();
            }

            $(".delete_layanan").click(function() {
              var y = $("#t_barang .no").length;
              for(var x = 0; x <= y; x++){
                  $("#t_barang tbody tr:eq("+x+") .no").text(x);
              }
              $(this).closest('tr').remove();
              var z = $("#t_barang .no").length;
              if(z<=0){
                $(".tr-empty").show();
              }
              update_total();
            });
        });

        $(".item").change(function() {
                var harga=$(this).select2().find(":selected").data("harga")||0;
                var qty=$(this).closest('tr').find('td:eq(3) .qty').val();
                var harga_clean=parseFloat(removeSeparator(harga));

                var sub_total = parseFloat((harga_clean)*qty).toFixed(2);
                $(this).closest('tr').find('td:eq(2) .harga').val(autoseparatorShow(harga_clean));
                $(this).closest('tr').find('td:eq(4) .subtotal').val(autoseparatorShow(sub_total));
                update_total();
            });

            $(".qty,.harga").on('keyup change', function() {
                calcSubTotal($(this));
            })

            function calcSubTotal(param){
                var harga=param.closest('tr').find('td:eq(2) .harga').val()||0;
                var qty=param.closest('tr').find('td:eq(3) .qty').val();
                var harga_clean=parseFloat(removeSeparator(harga));
                var sub_total = parseFloat((harga_clean)*qty).toFixed(2);
                param.closest('tr').find('td:eq(4) .subtotal').val(autoseparatorShow(sub_total));
                update_total();
            }

            $(".delete_layanan").click(function() {
              var y = $("#t_barang .no").length;
              for(var x = 0; x <= y; x++){
                  $("#t_barang tbody tr:eq("+x+") .no").text(x);
              }
              $(this).closest('tr').remove();
              var z = $("#t_barang .no").length;
              if(z<=0){
                $(".tr-empty").show();
              }
              update_total();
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
                url     : "{{$url_action}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                Swal.fire({
                        title: "Success!",
                        text: data.text,
                        type: "success",
                        timer: 2000
                    }).then((result) => {
                        location.replace("{{url('transaksi/detail')}}/"+data.no_transaksi);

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


        function update_total() {
            var total = 0;
            var y = $("#t_barang tbody .subtotal").length;
            for (var x = 0; x < y; x++) {
                list_sub_total = removeSeparator($("#t_barang tbody tr:eq("+x+") .subtotal").val());
                console.log(x);
                total += parseFloat(list_sub_total);
            }

            $("#total").val(total);
            $("#total_show").html(autoseparatorShow(total));

        }
    });


</script>
@endsection

