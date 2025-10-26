@extends('a.main')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{ $icon }} text-white">
                </i>
            </div>
            <div>{{ $title }}
            </div>
        </div>
        <div class="page-title-actions">
            <div class="d-inline-block dropdown">
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
        <div class="card p-3">
            <div class="table-action mb-2">
                <div class="text-right ">
                    <form class="form-inline">
                        <div class="mb-2 mr-sm-2 mb-sm-0 position-relative form-group">
                            <label for="sumber_logistik_id" class="mr-sm-2">Sumber Logistik</label>
                            <select class="form-control" id="sumber_logistik_id" name="sumber_logistik_id">
                                <option value="">Semua</option>
                                @foreach ($sumber_logistik as $g )
                                    <option value="{{$g->id}}">{{$g->sumber_logistik}}</option>
                                @endforeach

                            </select>
                        </div>
                        {{-- <button class="btn btn-primary" id="filter"><i class="fa fa-filter"></i> Filter</button> --}}
                    </form>
                </div>
              </div>
              <div class="main-card mb-3 card">
                <div class="no-gutters row">
                    <div class="col-md-4">
                        <div class="widget-content">
                            <div class="widget-content-wrapper">
                                <div class="widget-content-right ml-0 mr-3">
                                </div>
                                <div class="widget-content-left">
                                    <div class="widget-heading">Total Persediaan</div>
                                    <div class="widget-numbers text-success" id="total_grand_total">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
              <div class="table-place-full">
                  <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_stok">
                      <thead class="thead-light">
                          <tr>
                          <th scope="col">No</th>
                          <th scope="col">Kode</th>
                          <th scope="col">Nama</th>
                          <th scope="col">Kategori</th>
                          <th scope="col">Stok</th>
                          <th scope="col">Nilai</th>
                          <th scope="col" class="text-center span2 datatable-nosort">Aksi</th>
                          </tr>
                      </thead>
                      <tbody>
                      </tbody>
                  </table>
              </div>
        </div>

    </div>
</div>

<div class="modal fade mt-3" id="modal-kartu-stok" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
    <div class="modal-dialog modal-xl mt-5" role="document">
      <div class="modal-content">
          <div class="modal-header tit-up">
            <h4 class="modal-title" id="form-title">Kartu Stok</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body customer-box">
              <div class="buttonload modal-load">
                      <i class="fa fa-spinner fa-spin modal-load-spinner"></i>
              </div>
              <div class="row">
                    <div class="col-md-12">
                        <table class="w-100">
                            <tr>
                                <td width="15%">Sumber Logistik</td>
                                <th id="sumber_logistik_show">-</th>
                            </tr>
                            <tr>
                                <td width="15%">Kode</td>
                                <th id="kode_show">-</th>
                            </tr>
                            <tr>
                                <td>Nama Barang</td>
                                <th id="nama_barang_show">-</th>
                            </tr>
                            <tr>
                                <td>Satuan</td>
                                <th id="satuan_show">-</th>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12">
                        <form class="form" target="_blank" action="{{route('stok.print_kartu_stok')}}" name="form_kartu_stok" id="form_kartu_stok">
                            <div class="row">
                                <input type="hidden" class="form-control" name="barang_id" id="barang_id" value="" placeholder="" required>
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group row">
                                        <label class="col-md-3 mt-2">Dari <span class="red"></span></label>
                                        <div class="col-md-8 p-0">
                                            <input type="date" class="form-control" name="start_date" id="start_date" value="{{date('Y-m-01')}}" placeholder="dd/mm/yyyy" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-12">
                                    <div class="form-group row">
                                        <label class="col-md-4 mt-2">Sampai <span class="red"></span></label>
                                        <div class="col-md-8 p-0">
                                            <input type="date" class="form-control" name="end_date" id="end_date" value="{{date('Y-m-d')}}" placeholder="dd/mm/yyyy" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="form-group row mr-2 ml-2">
                                        <button type="button" class="btn-shadow btn btn-md btn-info col-md-4 mr-2" id="filter">
                                            <i class="fa fa-filter"></i> Filter
                                        </button>
                                        <button type="submit" class="btn-shadow btn btn-md btn-warning col-md-4 mr-2" id="print">
                                            <i class="fa fa-print"></i> Print
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12">
                        <div class="table-place-full">
                            <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_kartu_stok" >
                                <thead class="thead-light">
                                    <tr>
                                    <th scope="col">Waktu</th>
                                    <th scope="col">No. Referensi</th>
                                    <th scope="col">Keterangan</th>
                                    <th scope="col">User</th>
                                    <th scope="col">Harga</th>
                                    <th scope="col">Masuk</th>
                                    <th scope="col">Keluar</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Saldo</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-md" name="cancel" id="cancel" data-dismiss="modal">
              <i class="fa fa-ban"></i> Batal</button>
               
          </div>
      </div>
    </div>
  </div>
</div>


<!-- Menampilkan Data -->

<script src="{{asset('assets/vendor/ckeditor5Document/ckeditor.js')}}"></script>
<script>
    $('document').ready(function(){

        $('.modal-load').hide();


        var ax_save;
        var ax_save_account;
        var table;
        table = $('#t_stok').DataTable({
            scrollCollapse: true,
            autoWidth: false,
            responsive: false,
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
                    "url": "{{route('stok.get_stok')}}",
                    "beforeSend" :function(){
                        process1($("#filter"));
                    },
                    "complete" : function(){
                        process_done1($("#filter"), '<i class="fa fa-filter"></i> Filter');
                    },
                    "data": function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.sumber_logistik_id = $("#sumber_logistik_id").val();
                    },
                    "dataSrc": function (json) {
                        $("#total_grand_total").html(json.total_grand_total);
                        return json.data;
                    }
                },
            columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'kode', name: 'kode'},
            {data: 'barang', name: 'barang'},
            {data: 'kategori_barang', name: 'kategori_barang'},
            {data: 'stok', name: 'stok'},
            {data: 'nilai', name: 'nilai'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "columnDefs": [
            {
                "targets": "datatable-nosort",
                "orderable": false,
            },
            ],

        });

        
        $("#sumber_logistik_id").change(function(e) {
            table.ajax.reload(null, true);
        });


        $("#filter").click(function(e) {
            getKartuStok();
        });


        $('#t_stok').on( 'click', 'tr .kartu-stok', function () {
            $("#barang_id").val($(this).data('id'));
            getKartuStok();
        });

        function getKartuStok(){
            $('.modal-load').show();

            $('#kode').prop('readonly',true);
            $('#form-title').text('Kartu Stok');
            $.ajax({
            type    : 'GET',
            data    : {id:$("#barang_id").val(),sumber_logistik_id:$("#sumber_logistik_id").val(),start_date:$('#start_date').val(),end_date:$('#end_date').val()},
            url     : "{{route('stok.get_kartu_stok')}}",
            dataType: 'json',
            beforeSend : function(){
                process1($("#filter"));
            },
            complete : function(){
                process_done1($("#filter"), '<i class="fa fa-filter"></i> Filter');
            },
            success : function(data) {
                $('#t_kartu_stok tbody').html(data.table);
                $('#sumber_logistik_show').html(data.sumber_logistik);
                $('#kode_show').html(data.detail_barang.kode);
                $('#nama_barang_show').html(data.detail_barang.barang);
                $('#satuan_show').html(data.detail_barang.satuan);
                $('.modal-load').hide();
            }
            });
        }

    });
</script>
@endsection

