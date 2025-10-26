@extends('a.main')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{ $icon }} text-white">
                </i>
            </div>
            <div>{!! $title !!}
            </div>
        </div>
        <div class="page-title-actions">
            <div class="d-inline-block dropdown">
                <div class="d-inline-block dropdown">
                    <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn-shadow dropdown-toggle btn btn-info">
                        <span class="btn-icon-wrapper pr-2 opacity-7">
                            <i class="fa fa-plus-circle fa-w-20"></i>
                        </span>
                        Buat Transaksi
                    </button>
                    <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right">
                        <ul class="nav flex-column">
                            <li class="nav-item bg-success">
                                <a href="{{route('transaksi.create','penyerahan-bansos')}}" class="nav-link text-white">
                                    <i class="nav-link-icon lnr-inbox"></i>
                                    <span>
                                        Penyerahan Bansos
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item bg-warning">
                                <a href="{{route('transaksi.create','barang-masuk')}}" class="nav-link text-white">
                                    <i class="nav-link-icon lnr-inbox"></i>
                                    <span>
                                        Barang Masuk
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item bg-danger">
                                <a href="{{route('transaksi.create','transfer-keluar')}}" class="nav-link text-white">
                                    <i class="nav-link-icon lnr-book"></i>
                                    <span>
                                        Transfer Keluar
                                    </span>
                                </a>
                            </li>
                            <li class="nav-item bg-info">
                                <a href="{{route('transaksi.create','saldo-awal')}}" class="nav-link text-white">
                                    <i class="nav-link-icon lnr-picture"></i>
                                    <span>
                                        Saldo Awal
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 p-4 mb-3 card">
        <div class="table-action">
          <div class="text-right">
          </div>
        </div>
        <div class="table-place-full">
            <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_transaksi">
                <thead class="thead-light">
                    <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">No. Transaksi</th>
                    <th scope="col">No. BAST</th>
                    <th scope="col">Jenis</th>
                    <th scope="col">Tujuan</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-center span2 datatable-nosort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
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
              <h5>Nomor <br><span class="badge badge-danger" id="no_bast_show" style="padding: 6px 12px;font-size: 14pt;"></span> </h5>
              <input type="hidden" id="no_bast" name="no_bast" value>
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



<!-- Menampilkan Data -->
<script>
    $('document').ready(function(){
        $('.modal-load').hide();
        var ax_save;
        var ax_save_account;
        var table;
        table = $('#t_transaksi').DataTable({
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
            ajax: "{{route('transaksi.get_transaksi')}}",
            columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'tanggal', name: 'tanggal'},
            {data: 'no_transaksi', name: 'no_transaksi'},
            {data: 'no_bast', name: 'no_bast'},
            {data: 'jenis', name: 'jenis'},
            {data: 'tujuan', name: 'tujuan'},
            {data: 'status', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "columnDefs": [
            {
                "targets": "datatable-nosort",
                "orderable": false,
            },
            ],

        });

        $("#dokumen_bast").click(function(){
            window.open("{{route('dokumen.bast')}}?nomor="+$("#no_bast").val());
        });
        $("#penerima_bantuan").click(function(){
            window.open("{{route('dokumen.penerima_bantuan')}}?nomor="+$("#no_bast").val());
        });
        $("#rekapitulasi_pengiriman").click(function(){
            window.open("{{route('dokumen.rekapitulasi_pengiriman')}}?nomor="+$("#no_bast").val());
        });


        $('#t_transaksi').on( 'click', 'tr .delete', function () {
            var id = $(this).data("id");
            Swal.fire({
            title: 'Are you sure?',
            text: "This record and it`s details will be permanantly deleted!",
            type: 'warning',
            allowOutsideClick: false,
            showCancelButton: true,
            showLoaderOnConfirm: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'No'
            }).then((result) => {
            if (result.value) {
                $.ajax({
                    type    : 'POST',
                    data    : {id:id,_token:"{{csrf_token()}}"},
                    url     : "{{route('transaksi.destroy')}}",
                    success : function(data) {
                        Swal.fire('Success!','Deleted successfully.','success');
                        table.ajax.reload( null, false );
                    },
                    error : function(){
                        Swal.fire("Error", "There is an error", "error");
                    }
                });
            }
            })
        });

        $('#t_transaksi').on( 'click', 'tr .bast', function () {
                $('.modal-load').show();
                var id = $(this).data("id");
                $('#no_bast').val(id);
                $('#no_bast_show').html(id);

        });



    });
</script>
@endsection

