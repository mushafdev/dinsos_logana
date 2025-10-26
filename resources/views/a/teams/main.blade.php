@extends('a.main')

@section('content')
<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{ $icon }} text-white">
                </i>
            </div>
            <div>
                {{$sub_title}}
                <div class="page-title-subheading">
                    {{$title}}
                </div>
            </div>
        </div>
        <div class="page-title-actions">
            <div class="d-inline-block dropdown">
                {{-- <a href="{{route('teams.export_excel')}}"   class="btn-shadow btn btn-success">
                    <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fa fa-file-excel fa-w-20"></i>
                    </span>
                    Export Excel
                </a> --}}
                <a href="{{$back_url}}" class="btn btn-info btn-md" name="cancel" id="cancel">
                    <i class="fa fa-arrow-left"></i> Kembali</a>
                <a href="{{route('teams.create')}}?role={{$role}}&param={{Formatter::encrypt0($param)}}"   class="btn-shadow btn btn-primary">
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
            <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_teams">
                <thead class="thead-light">
                    <tr>
                    <th scope="col" class="text-center">No</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col">Alamat</th>
                    <th scope="col">Telephone</th>
                    <th scope="col">Email</th>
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

<div class="modal fade mt-3" id="modal-account" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
	  <div class="modal-dialog modal-lg mt-5" role="document">
		<div class="modal-content">
			<div class="modal-header tit-up">
				<h4 class="modal-title">Update Akun</h4>
			</div>
			<div class="modal-body customer-box">
                <div class="buttonload modal-load">
                        <i class="fa fa-spinner fa-spin modal-load-spinner"></i>
                </div>
				<!-- Tab panes -->
				<form role="form" name="form_account" id="form_account" class="form-horizontal">
                {{csrf_field()}}
                <input type="hidden" id="id_team_a" name="id_team_a" readonly />
                    <div class="form-group">
						<div class="col-sm-12">
						  <label>Username</label>
							<input type="text" class="form-control" name="username_a" id="username_a" Placeholder="username" required readonly>
						</div>
                    </div>
                    <div class="form-group">
						<div class="col-sm-12">
						  <label>New Username</label>
							<input type="text" class="form-control" name="username" id="username_a2" Placeholder="New username">
						</div>
                    </div>
                    <div class="form-group">
						<div class="col-sm-12">
						  <label>Password</label>
							<input type="text" class="form-control" name="password1" id="password1" Placeholder="Password" required>
						</div>
                    </div>
                    <div class="form-group">
						<div class="col-sm-12">
						  <label>Confirm Password</label>
							<input type="text" class="form-control" name="password2" id="password2" Placeholder="Password" required data-parsley-equalto="#password1">
						</div>
                    </div>
				</form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btn-md" name="save_account" id="save_account">
                    <i class="fa fa-save"></i> Simpan
                </button>
                <button type="button" class="btn btn-danger btn-md" name="cancel_account" id="cancel_account" data-dismiss="modal">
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
        table = $('#t_teams').DataTable({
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
            ajax: "{{route('teams.get_teams')}}?role={{$role}}&param={{Formatter::encrypt0($param)}}",
            columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'user_photo', name: 'photo'},
            {data: 'nama', name: 'nama'},
            {data: 'jabatan', name: 'jabatan'},
            {data: 'alamat', name: 'alamat'},
            {data: 'telephone', name: 'telephone'},
            {data: 'email', name: 'email'},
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

        $("#save_account").click(function(e) {
            e.preventDefault();
            if($('#form_account').parsley().validate()){
            var param = this;
            process1(param);
            var form = $('#form_account').serialize();
            ax_save_account = $.ajax({
                type    : 'POST',
                data    : form,
                url     : "{{route('teams.update_account')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                Swal.fire('Success!','Akun Sukses diupdate','success');
                $('#modal-account').modal('toggle');
                },
                error: function (reject) {
                    process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    $('#username_a2').parsley().removeError('uniqueerror', {updateClass: true});
                    if( reject.status === 422 ) {
                        var data=reject.responseText;
                        var jsonResponse = JSON.parse(data);
                        var usernameError=jsonResponse.errors.username;
                        $('#username_a2').parsley().addError('uniqueerror', {message: usernameError, updateClass: true});
                    }else{
                        Swal.fire("Error", "There is an error", "error");
                    }
                }
            });
            }else {
            return false();
            }

        });


            $('#t_teams').on( 'click', 'tr .account', function () {
                $('.modal-load').show();
                $('#form_account').parsley().reset();
                var id = $(this).data("id");
                $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('teams.get_account')}}",
                dataType: 'json',
                success : function(data) {
                    $('#id_team_a').val(data.id_team);
                    $("#username_a").val(data.username);
                    $("#username_a2").val('');
                    $("#password1").val('');
                    $("#password2").val('');
                    $('.modal-load').hide();
                }
                });

            });

            $('#t_teams').on( 'click', 'tr .delete', function () {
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
                        url     : "{{route('teams.destroy')}}",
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



    });
</script>
@endsection

