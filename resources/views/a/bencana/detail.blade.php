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

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{$icon}} text-white">
                </i>
            </div>
            <div>Detail Laporan Kejadian
            </div>
        </div>
        <div class="page-title-actions">
            <div class="text-right">
                {{-- <a href="{{route('bencana.laporan')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                    <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a> --}}
                    <a href="{{route('bencana.edit',Formatter::encrypt0($q->id))}}" class="btn btn-info btn-md" name="" id="">
                        <i class="fa fa-edit"></i> Edit</a>

            </div>
        </div>
    </div>
</div>

<div class="row mb-2">
    <div class="col-md-12 p-0">
            <div class="row">
                    <div class="col-md-4">
                        <div class="card p-3" style="height: 100%">
                            <div class="">
                                <h5 class="card-title">Info Bencana</h5>
                                <div class="btn-top-right">
                                </div>

                            </div>
                            <table class="table-form">
                                <tr>
                                    <th colspan="2">{!!'Bencana '.'<span class="badge badge-info">'.$q->kategori.'-'.$q->jenis_bencana.'</span>'!!} </th>
                                </tr>
                                <tr>
                                    <td>Tanggal <span class="badge badge-warning"><b>{{Formatter::tgl_indo(Formatter::getDateDatetime($q->waktu))}}</b></span></td>
                                </tr>
                                <tr>
                                    <td>Pukul <span class="badge badge-warning"><b>{{Formatter::getTimeDatetime($q->waktu)}}</b></span></td>
                                </tr>
                                <tr>
                                    <td>Kecamatan</td>
                                </tr>
                                <tr>
                                    <th>{{$q->kecamatan?$q->kecamatan:'-'}}</th>
                                </tr>
                                <tr>
                                    <td>Desa</td>
                                </tr>
                                <tr>
                                    <th>{{$q->desa?$q->desa:'-'}}</th>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                </tr>
                                <tr>
                                    <th>{{$q->alamat?$q->alamat:'-'}}</th>
                                </tr>
                                <tr>
                                    <td>Pelapor</td>
                                </tr>
                                <tr>
                                    <th>{{$q->pelapor}}.
                                        Telp.{{$q->pelapor_telephone}}</th>
                                </tr>

                            </table>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="row card p-3">

                            <div class="col-md-12">
                                <h5 class="card-title">Data Korban</h5>
                                @php
                                    $kk=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND kk_ak='KK'")->count();
                                    $jiwa=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id'")->count();
                                    $meninggal=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='m'")->count();
                                    $hilang=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='h'")->count();
                                    $mengungsi=DB::table('bencana_korbans')->whereRaw("bencana_id='$q->id' AND status='ms'")->count();
                                @endphp
                                <div class="row ml-1">
                                        <h6 class="mr-3">KK <span class="badge badge-primary">{{$kk}}</span></h6>

                                        <h6 class="mr-3">Jiwa <span class="badge badge-primary">{{$jiwa}}</span></h6>

                                        <h6 class="mr-3">Meninggal <span class="badge badge-primary">{{$meninggal}}</span></h6>

                                        <h6 class="mr-3">Hilang <span class="badge badge-primary">{{$hilang}}</span></h6>

                                        <h6 class="mr-3">Mengungsi <span class="badge badge-primary">{{$mengungsi}}</span></h6>

                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_korban">
                                        <thead class="thead-light">
                                            <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">KK/AK</th>
                                            <th scope="col">JK</th>
                                            <th scope="col">Usia</th>
                                            <th scope="col">Pendidikan</th>
                                            <th scope="col">Kelompok Rentan</th>
                                            <th scope="col">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <hr>
                            <div class="col-md-12">
                                <h2 class="card-title">Lampiran</h2>
                                <h6 class="">Foto</h6>

                                @php
                                    $images=DB::table('bencana_images')->where('bencana_id',$q->id);
                                @endphp
                                @if ($images->count()>0)
                                <div class="row">
                                    @foreach ($images->get() as $dt )
                                        <div class="col-md-4">
                                            <a target="_blank" href="{{asset('storage/images/bencana/'.$dt->image)}}"><img src="{{asset('storage/images/bencana_middle/'.$dt->image)}}" class="w-100 mb-5"></a>
                                        </div>
                                    @endforeach
                                </div>
                                @else
                                <h6 class="text-danger text-center">Tidak ada foto </h6>
                                @endif
                                <h6 class="">Dokumen</h6>

                                @php
                                    $files=DB::table('bencana_files')->leftJoin('jenis_dokuments','jenis_dokuments.id','=','bencana_files.jenis_dokumen_id')->where('bencana_id',$q->id);
                                @endphp
                                @if ($files->count()>0)
                                <div class="row">
                                    @foreach ($files->get() as $dt )
                                        <div class="col-md-12">
                                            <a target="_blank" class="btn btn-info btn-sm mb-1" href="{{asset('storage/files/bencana/'.$dt->file)}}">{{$dt->nama_dokumen}}</a>
                                        </div>
                                    @endforeach
                                </div>
                                @else
                                <h6 class="text-danger text-center">Tidak ada foto </h6>
                                @endif
                            </div>
                            <hr>
                        </div>
                    </div>
            </div>
    </div>
</div>

<div class="row mb-2 card">


                <div class="col-md-12 col-sm-12">
                    <div class="row p-3">
                        <div class="col-md-12 mb-2">
                            <h5 class="card-title">Verifikasi Laporan</h5>
                        </div>
                        <div class="col-md-12">
                            <form role="form" name="form" id="form" class="form-horizontal">
                            {{ csrf_field() }}
                            <input type="hidden" id="id" name="id" value="{{Formatter::encrypt0($q->id)}}"  readonly />
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                            <label>Status Verifikasi </label>
                                            <select class="form-control" name="status" id="status" style="width:100%" required>
                                                <option value="">--Pilih--</option>
                                                @foreach ($status_verifikasi as $dt => $val )
                                                    <option value="{{$dt}}" {{($q->status==$dt)?'selected':''}}>{{$val}}</option>
                                                @endforeach

                                            </select>

                                            <div id="kategori_error"></div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Keterangan</label>
                                        <textarea class="form-control" name="keterangan_verifikasi" id="keterangan_verifikasi"></textarea>
                                    </div>
                                </div>
                            </div>

                            </form>
                        </div>
                        <div class="col-md-12">
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                                    <i class="fa fa-save"></i> Update
                                </button>
                            </div>
                        </div>
                    </div>



                </div>
</div>

<div class="row mb-5 card p-3">
            <div class="modal-footer">
                {{-- <a href="{{route('bencana.main')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a> --}}
                <a href="{{route('bencana.edit',Formatter::encrypt0($q->id))}}" class="btn btn-info btn-md" name="" id="">
                    <i class="fa fa-edit"></i> Edit</a>
            </div>
</div>
<script>
    $('document').ready(function(){
        $('.modal-load').hide();

        table_korban = $('#t_korban').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: true,
            "scrollX": true,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "language": {
                "info": "_START_-_END_ of _TOTAL_ entries",
                searchPlaceholder: "Search"
            },
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "stateSave": true,
            ajax: {
                    "type": "GET",
                    "url": "{{route('bencana.korban.get_korban')}}",
                    "beforeSend" :function(){
                        process1($("#filter"));
                    },
                    "complete" : function(){
                        process_done1($("#filter"), '<i class="fa fa-filter"></i> Filter');
                    },
                    "data": function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.x = '{{Formatter::encrypt0($q->id)}}';
                    }
                },
            columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'nama', name: 'nama'},
            {data: 'kk_ak', name: 'kk_ak'},
            {data: 'jenis_kelamin', name: 'jenis_kelamin'},
            {data: 'usia', name: 'usia'},
            {data: 'pendidikan', name: 'pendidikan'},
            {data: 'kelompok_rentan', name: 'kelompok_rentan'},
            {data: 'status', name: 'status'},
            ],
            "columnDefs": [
            {
                "targets": "datatable-nosort",
                "orderable": false,
            },
            ],

        });


        $("#save").click(function(e) {
            e.preventDefault();
            if($('#form').parsley().validate()){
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
                url     : "{{route('bencana.update_status')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Update');
                    Swal.fire({
                        title: "Success!",
                        text: 'Data sukses diupdate',
                        type: "success",
                        timer: 2000
                    }).then((result) => {
                        location.replace("{{route('bencana.laporan')}}");
                    });
                },
                error: function (reject) {
                    process_done1(param,'<i class="fa fa-save"></i> Update');

                    Swal.fire("Error", "There is an error", "error");
                }
            });
            }else {
            return false();
            }

        });
    });


</script>
@endsection

