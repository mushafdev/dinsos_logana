@extends('a.main')

@section('content')

<style>
    .table-form{
        font-size: 11pt !important;
        width: 100%;
    }
    .table-form td{
        padding: 3px 3px 3px 0px;
        vertical-align: top;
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
<div class="row mb-2 card">
    <div class="col-md-12">
        <form role="form" name="form-user" id="form-user" class="form-horizontal">
            {{ csrf_field() }}
            <input type="hidden" id="id" name="id"  readonly />
            <input type="hidden" id="jenis" name="jenis" value="{{$jenis}}"  readonly />
            <div class="row p-3">
                    <div class="col-md-6">
                        <h5 class="card-title">Data Transaksi</h5>
                        <table class="table-form">
                            <tr>
                                <td>Jenis Transaksi </td>
                                <td><input type="text" class="form-control" name="" id="" value="{{$jenis_show}}"  placeholder="Jenis Transaksi" required readonly> </td>
                            </tr>
                            <tr>
                                <td>Sumber Logistik<span class="text-danger">*</span> </td>
                                <td>
                                    <select class="form-control" id="sumber_logistik_id" name="sumber_logistik_id" required>
                                        <option value="">Pilih</option>
                                        @foreach ($sumber_logistik as $dt )
                                        <option value="{{$dt->id}}">{{$dt->sumber_logistik}}</option>
                                        @endforeach

                                    </select>
                                </td>
                            </tr>
                            @if($jenis=='penyerahan-bansos')
                            <tr>
                                <td>Bencana </td>
                                <td>
                                    <select class="form-control select2" id="bencana_id" name="bencana_id" style="width: 100%">
                                        <option value="">Pilih</option>
                                        @foreach ($bencana as $dt )
                                        <option value="{{$dt->id}}">{!!'('.Formatter::todate2(Formatter::getDateDateTime($dt->waktu)).')<b> '.$dt->kategori.'</b>, '.$dt->jenis_bencana!!}</option>
                                        @endforeach

                                    </select>
                                </td>
                            </tr>
                            @endif
                            @if($jenis=='transfer-keluar')
                            <tr>
                                <td>Gudang Tujuan<span class="text-danger">*</span> </td>
                                <td>
                                    <select class="form-control" id="gudang_tujuan_id" name="gudang_tujuan_id" required>
                                        <option value="">Pilih</option>
                                        @foreach ($gudang as $dt )
                                        <option value="{{$dt->id}}">{{$dt->gudang}}</option>
                                        @endforeach

                                    </select>
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td>Dasar<span class="text-danger">*</span> </td>
                                <td><input type="text" class="form-control" name="dasar" id="dasar" value=""  placeholder="Dasar Transaksi" required> </td>
                            </tr>
                            <tr>
                                <td>Tujuan<span class="text-danger">*</span> </td>
                                <td><input type="text" class="form-control" name="tujuan" id="tujuan" value=""  placeholder="Tujuan Transaksi" required> </td>
                            </tr>
                            <tr>
                                <td>Tanggal <span class="text-danger">*</span> </td>
                                <td><input type="date" class="form-control" name="tanggal" id="tanggal" value="{{date('Y-m-d')}}"  placeholder="Tujuan Transaksi" required> </td>
                            </tr>
                            <tr>
                                <td>No. BAST </td>
                                <td><input type="text" class="form-control" name="no_bast" id="no_bast" value=""  placeholder="No. BAST"> </td>
                            </tr>
                            <tr>
                                <td>Keterangan </td>
                                <td><textarea class="form-control" name="keterangan" id="keterangan" value=""  placeholder="Keterangan Lainnya"></textarea> </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5 class="card-title">Data Penerima Barang</h5>
                        <table class="table-form">
                            <tr>
                                <td>Nama</td>
                                <td><input type="text" class="form-control" name="penerima_nama" id="penerima_nama" value=""  placeholder="Nama Penerima Barang"> </td>
                            </tr>
                            <tr>
                                <td>NIP</td>
                                <td><input type="text" class="form-control" name="penerima_nip" id="penerima_nip" value=""  placeholder="NIP (Kalau Ada)"> </td>
                            </tr>
                            <tr>
                                <td>Jabatan </td>
                                <td><input type="text" class="form-control" name="penerima_jabatan" id="penerima_jabatan" value=""  placeholder="Jabatan Penerima Barang" > </td>
                            </tr>
                            <tr>
                                <td>Instansi </td>
                                <td><input type="text" class="form-control" name="penerima_instansi" id="penerima_instansi" value=""  placeholder="Instansi Penerima Barang" > </td>
                            </tr>
                            <tr>
                                <td>Alamat </td>
                                <td><textarea class="form-control" name="penerima_alamat" id="penerima_alamat" value=""  placeholder="Alamat Penerima Barang" ></textarea> </td>
                            </tr>

                        </table>
                        <hr>
                        <div class="hide">
                            <h5 class="card-title">Data Pengirim Barang</h5>
                            <table class="table-form">
                                <tr>
                                    <td>Ekspedisi Logistik </td>
                                    <td><input type="text" class="form-control" name="ekspedisi_nama" id="ekspedisi_nama" value=""  placeholder="Nama Ekspedisi Logistik Pengantar Barang" > </td>
                                </tr>
                                <tr>
                                    <td>No. Telpon </td>
                                    <td><input type="text" class="form-control" name="ekspedisi_telpon" id="ekspedisi_telpon" value=""  placeholder="081xxxxxxxx" > </td>
                                </tr>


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
                <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
</div>


<script>
    $('document').ready(function(){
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
                        location.replace("{{url('transaksi/atur-barang')}}/"+data.no_transaksi+"?act=add");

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

