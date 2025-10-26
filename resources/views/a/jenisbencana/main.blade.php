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
                <button type="button" class="btn-shadow btn btn-primary" id="add">
                    <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fa fa-plus-circle fa-w-20"></i>
                    </span>
                    Tambah
                </button>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-4 col-md-4 col-sm-12 mb-3">
        <div class="card p-2">
            <h5 class="ml-3 card-title mt-2">Filter</h5>
            <div class="form-group">
                <div class="col-sm-12">
                  <label>Kategori</label>
                  <select class="form-control" id="f_kategori" name="f_kategori">
                    <option value="Alam">Alam</option>
                    <option value="Non Alam">Non Alam</option>
                    <option value="Sosial">Sosial</option>
                  </select>
                </div>
                <div class="col-sm-12 mt-2">
                    <button type="button" class="btn btn-primary btn-md w-100" name="filter" id="filter">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </div>

    </div>
    <div class="col-lg-8 col-md-8 col-sm-12 mb-3">
        <div class="card p-3">
            <div class="table-action">
                <div class="text-right">
                </div>
              </div>
              <div class="table-place-full">
                  <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_jenisbencanaupdate">
                      <thead class="thead-light">
                          <tr>
                          <th scope="col">No</th>
                          <th scope="col">Jenis Bencana</th>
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

<div class="modal fade mt-3" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
    <div class="modal-dialog modal-sm mt-5" role="document">
      <div class="modal-content">
          <div class="modal-header tit-up">
            <h4 class="modal-title" id="form-title">Tambah Jenis Bencana</h4>
          </div>
          <div class="modal-body customer-box">
              <div class="buttonload modal-load">
                      <i class="fa fa-spinner fa-spin modal-load-spinner"></i>
              </div>
              <!-- Tab panes -->
              <form role="form" name="form" id="form" class="form-horizontal">
              {{csrf_field()}}
              <input type="hidden" id="id" name="id" readonly />
              <input type="hidden" id="param" name="param" readonly />
              <input type="hidden" id="kategori" name="kategori" readonly />
                  <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="col-sm-12">
                              <label>Kategori</label>
                                <input type="text" class="form-control" name="kategori_show" id="kategori_show" Placeholder="Kategori" required readonly>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="col-sm-12">
                              <label>Jenis Bencana</label>
                                <input type="text" class="form-control" name="jenis_bencana" id="jenis_bencana" Placeholder="Jenis Bencana" required >
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 form_surat_keluar hide">

                        <div class="form-group">
                            <div class="col-sm-12">
                              <label>Redaksi Surat</label>
                              <div id="toolbar-container"></div>
                            <div class="" id="editor"></div>
                            </div>
                        </div>
                    </div>
                  </div>
              </form>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-danger btn-md" name="cancel" id="cancel" data-dismiss="modal">
              <i class="fa fa-ban"></i> Batal</button>
              <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                  <i class="fa fa-save"></i> Simpan
              </button>
          </div>
      </div>
    </div>
  </div>
</div>


<!-- Menampilkan Data -->

<script src="{{asset('assets/vendor/ckeditor5Document/ckeditor.js')}}"></script>
<script>
    $('document').ready(function(){
        var myeditor;
        DecoupledEditor
        .create( document.querySelector( '#editor' ),{
            toolbar:  [
                            'heading', '|',
                            'fontfamily', 'fontsize', '|',
                            'alignment', '|',
                            'fontColor', 'fontBackgroundColor', '|',
                            'bold', 'italic', 'strikethrough', 'underline', 'subscript', 'superscript', '|',
                            'link', '|',
                            'outdent', 'indent', '|',
                            'bulletedList', 'numberedList', 'todoList', '|',
                            'code', 'codeBlock', '|',
                            'insertTable', '|',
                            'undo', 'redo','|','blockQuote', '-'
                            // 'ckfinder','uploadImage'
                        ]
        } )
        .then( editor => {
            const toolbarContainer = document.querySelector( '#toolbar-container' );

            toolbarContainer.appendChild( editor.ui.view.toolbar.element );
            myeditor = editor;
        } )
        .catch( error => {
            console.error( error );
        } );
        $('.modal-load').hide();

        $('#add').click(function(e){
            e.preventDefault();
            $('#form').parsley().reset();
            $("#param").val('add');
            $('#form-title').text('Tambah Jenis Bencana');
            process_done1('#simpan','<i class="fa fa-save"></i> Simpan');
            $('#form')[0].reset();
            $('#id').val('');
            $('#kategori').val($('#f_kategori').val());
            $('#kategori_show').val($('#f_kategori').val());
            $('.modal-load').hide();
            $("#modal").modal('show');
        });

        var ax_save;
        var ax_save_account;
        var table;
        table = $('#t_jenisbencanaupdate').DataTable({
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
                    "url": "{{route('jenisbencanaupdate.get_jenisbencanaupdate')}}",
                    "beforeSend" :function(){
                        process1($("#filter"));
                    },
                    "complete" : function(){
                        process_done1($("#filter"), '<i class="fa fa-filter"></i> Filter');
                    },
                    "data": function(d) {
                        d._token = "{{ csrf_token() }}";
                        d.x = $("#f_kategori").val();
                    }
                },
            columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex'},
            {data: 'jenis_bencana', name: 'jenis_bencana'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            "columnDefs": [
            {
                "targets": "datatable-nosort",
                "orderable": false,
            },
            ],

        });

        $("#filter").click(function(e) {
            table.ajax.reload(null, true);
        });

        $("#f_kategori").change(function(e) {
            table.ajax.reload(null, true);
        });


        $("#save").click(function(e) {
                e.preventDefault();
                if ($('#form').parsley().validate()) {
                    var param = this;
                    process1(param);
                    const editorData = myeditor.getData();
                    var form = $('form')[0];
                    var form_data = new FormData(form);
                    form_data.append("template_text", editorData);
                    ax_save = $.ajax({
                        type: 'POST',
                        data: form_data,
                        contentType : false,
                        processData : false,
                        cache: false,
                        async:true,
                        url: "{{ route('jenisbencanaupdate.store') }}",
                        DataType: 'json',
                        success: function(data) {
                            process_done1(param, '<i class="fa fa-save"></i> Simpan');
                            Swal.fire('Success!', data.text, 'success');
                            table.ajax.reload(null, false);
                            $('#modal').modal('toggle');
                        },
                        error: function(reject) {
                            process_done1(param, '<i class="fa fa-save"></i> Simpan');
                            $('#id').parsley().removeError('uniqueerror', {
                                updateClass: true
                            });
                            if (reject.status === 422) {
                                var data = reject.responseText;
                                var jsonResponse = JSON.parse(data);
                                var kodeError = jsonResponse.errors.kode;
                                $('#id').parsley().addError('uniqueerror', {
                                    message: kodeError,
                                    updateClass: true
                                });
                            } else {
                                Swal.fire("Error", "Maaf, terjadi kesalahan", "error");
                            }
                        }
                    });
                } else {
                    return false();
                }

            });

        $('#t_jenisbencanaupdate').on( 'click', 'tr .edit', function () {
                $('.modal-load').show();
                $('#form-title').text('Edit Jenis Bencana');
                $('#form').parsley().reset();
                var id = $(this).data("id");
                $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('jenisbencanaupdate.get_data')}}",
                dataType: 'json',
                success : function(data) {
                    $('#id').val(data.id);
                    $('#param').val('edit');
                    $("#kategori").val(data.kategori);
                    $("#kategori_show").val(data.kategori);
                    $("#jenis_bencana").val(data.jenis_bencana);

                    if(data.template_text!=undefined || data.template_text!=null){


                        $("#editor").html(myeditor.setData(data.template_text));
                    }
                    $('.modal-load').hide();
                }
                });

            });


            $('#t_jenisbencanaupdate').on( 'click', 'tr .delete', function () {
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
                        url     : "{{route('jenisbencanaupdate.destroy')}}",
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

