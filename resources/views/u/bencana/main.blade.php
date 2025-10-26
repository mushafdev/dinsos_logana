@extends('u.main')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{ $icon }} text-white">
                </i>
            </div>
            <div>Daftar Laporan Anda
            </div>
        </div>
        <div class="page-title-actions">
            <div class="d-inline-block dropdown">
                <a href="{{route('bencana.print')}}" target="_blank"  class="btn-shadow btn btn-danger">
                    <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fa fa-print fa-w-20"></i>
                    </span>
                    Print
                </a>
                <a href="{{route('bencana.create')}}"   class="btn-shadow btn btn-primary">
                    <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fa fa-plus-circle fa-w-20"></i>
                    </span>
                    Tambah
                </a>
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
            <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_bencana">
                <thead class="thead-light">
                    <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Jenis Bencana</th>
                    <th scope="col">Waktu</th>
                    <th scope="col">Lokasi</th>
                    <th scope="col">Status</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col" class="text-center span2 datatable-nosort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade mt-3" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
    <div class="modal-dialog modal-md mt-5" role="document">
      <div class="modal-content">
          <div class="modal-header tit-up">
            <h4 class="modal-title" id="form-title">Timeline</h4>
          </div>
          <div class="modal-body customer-box">
              <div class="buttonload modal-load">
                      <i class="fa fa-spinner fa-spin modal-load-spinner"></i>
              </div>
              <div id="timeline_view" class="p-3">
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
<script>
    $('document').ready(function(){
        $('.modal-load').hide();
        var ax_save;
        var ax_save_account;
        var table;
        table = $('#t_bencana').DataTable({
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
            ajax: "{{route('bencana.get_bencana')}}",
            columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'kategori', name: 'kategori'},
            {data: 'jenis_bencana', name: 'jenis_bencana'},
            {data: 'waktu', name: 'waktu'},
            {data: 'lokasi', name: 'lokasi'},
            {data: 'status', name: 'status'},
            {data: 'keterangan_verifikasi', name: 'keterangan_verifikasi'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "columnDefs": [
            {
                "targets": "datatable-nosort",
                "orderable": false,
            },
            ],

        });






        $('#t_bencana').on( 'click', 'tr .delete', function () {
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
                    url     : "{{route('bencana.destroy')}}",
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

        $('#t_bencana').on( 'click', 'tr .timeline', function () {
                $('.modal-load').show();
                var id = $(this).data("id");
                $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('bencana.get_timeline')}}",
                dataType: 'json',
                success : function(data) {
                    $('#timeline_view').html(data.timeline);
                    $('.modal-load').hide();
                }
                });

        });



    });
</script>
@endsection

