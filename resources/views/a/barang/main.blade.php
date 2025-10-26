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
    <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
        <div class="card p-3">
            <div class="table-action">
                <div class="text-right">
                </div>
              </div>
              <div class="table-place-full">
                  <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_barangupdate">
                      <thead class="thead-light">
                          <tr>
                          <th scope="col">No</th>
                          <th scope="col">Kode</th>
                          <th scope="col">Nama</th>
                          <th scope="col">Kategori</th>
                          <th scope="col">Jenis</th>
                          <th scope="col">Satuan</th>
                          <th scope="col">Harga/Satuan</th>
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
    <div class="modal-dialog modal-md mt-5" role="document">
      <div class="modal-content">
          <div class="modal-header tit-up">
            <h4 class="modal-title" id="form-title">Tambah Barang</h4>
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
                  <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                              <label>Kode</label>
                            <input type="text" class="form-control" name="kode" id="kode" Placeholder="Kode Barang" required >
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="form-group">
                              <label>Nama Barang</label>
                                <input type="text" class="form-control" name="barang" id="barang" Placeholder="Nama Barang" required >
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                              <label>Kategori Barang</label>
                              @php
                                  $kategori=DB::table('kategori_barangs')->get();
                              @endphp
                              <select class="form-control" name="kategori_barang_id" id="kategori_barang_id" required>
                                <option value="">Pilih</option>
                                @foreach ($kategori as $dt )
                                <option value="{{$dt->id}}">{{$dt->kategori_barang}}</option>
                                @endforeach
                              </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                              <label>Jenis Barang</label>
                              @php
                                  $jenis=DB::table('jenis_barangs')->get();
                              @endphp
                              <select class="form-control" name="jenis_barang_id" id="jenis_barang_id" required>
                                <option value="">Pilih</option>
                                @foreach ($jenis as $dt )
                                <option value="{{$dt->id}}">{{$dt->jenis_barang}}</option>
                                @endforeach
                              </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Satuan</label>
                            @php
                                $satuan=DB::table('satuans')->get();
                            @endphp
                            <select class="form-control" name="satuan" id="satuan" required>
                              <option value="">Pilih</option>
                              @foreach ($satuan as $dt )
                              <option value="{{$dt->satuan}}">{{$dt->satuan}}</option>
                              @endforeach
                            </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                              <label>Harga/Satuan</label>
                                <input type="number" class="form-control" name="harga" id="harga" Placeholder="0" required >
                        </div>
                    </div>

                    <div class="col-md-12 form_surat_keluar hide">

                        <div class="form-group">
                              <label>Redaksi Surat</label>
                              <div id="toolbar-container"></div>
                            <div class="" id="editor"></div>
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
            $('#form-title').text('Tambah Barang');
            process_done1('#simpan','<i class="fa fa-save"></i> Simpan');
            $('#form')[0].reset();
            $('#id').val('');
            $('#kode').prop('readonly',false);
            $('.modal-load').hide();
            $("#modal").modal('show');
        });

        var ax_save;
        var ax_save_account;
        var table;
        table = $('#t_barangupdate').DataTable({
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
                    "url": "{{route('barangupdate.get_barangupdate')}}",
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
            {data: 'kode', name: 'kode'},
            {data: 'barang', name: 'barang'},
            {data: 'kategori_barang', name: 'kategori_barang'},
            {data: 'jenis_barang', name: 'jenis_barang'},
            {data: 'satuan', name: 'satuan'},
            {data: 'harga', name: 'harga'},
            {data: 'action', name: 'action', orderable: false, searchable: false},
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
                        url: "{{ route('barangupdate.store') }}",
                        DataType: 'json',
                        success: function(data) {
                            process_done1(param, '<i class="fa fa-save"></i> Simpan');
                            Swal.fire('Success!', data.text, 'success');
                            if($("#param").val()=='edit'){
                                table.ajax.reload(null, false);
                            }else{
                                table.ajax.reload(null, true);
                            }
                            $('#modal').modal('toggle');
                        },
                        error: function(reject) {
                            process_done1(param, '<i class="fa fa-save"></i> Simpan');
                            $('#kode').parsley().removeError('uniqueerror', {
                                updateClass: true
                            });
                            if (reject.status === 422) {
                                var data = reject.responseText;
                                var jsonResponse = JSON.parse(data);
                                var kodeError = jsonResponse.errors.kode;
                                $('#kode').parsley().addError('uniqueerror', {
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

        $('#t_barangupdate').on( 'click', 'tr .edit', function () {
                $('.modal-load').show();

                $('#kode').prop('readonly',true);
                $('#form-title').text('Edit Barang');
                $('#form').parsley().reset();
                var id = $(this).data("id");
                $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('barangupdate.get_data')}}",
                dataType: 'json',
                success : function(data) {
                    $('#id').val(data.id);
                    $('#param').val('edit');
                    $("#kode").val(data.result.kode);
                    $("#barang").val(data.result.barang);
                    $("#kategori_barang_id").val(data.result.kategori_barang_id);
                    $("#jenis_barang_id").val(data.result.jenis_barang_id);
                    $("#harga").val(data.result.harga);
                    $("#satuan").val(data.result.satuan);

                    if(data.template_text!=undefined || data.template_text!=null){


                        $("#editor").html(myeditor.setData(data.template_text));
                    }
                    $('.modal-load').hide();
                }
                });

        });


            $('#t_barangupdate').on( 'click', 'tr .delete', function () {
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
                        url     : "{{route('barangupdate.destroy')}}",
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

