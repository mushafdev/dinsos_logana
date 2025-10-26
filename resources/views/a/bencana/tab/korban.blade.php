<div class="row p-2">
    <div class="col-md-12">
            <div class="table-action table-title-action">
                <div class="text-left">
                    <h5 class="card-title">Data Korban</h5>
                </div>
                <div class="text-right">
                    <button type="button" class="btn-shadow btn btn-primary" id="add">
                        <span class="btn-icon-wrapper pr-2 opacity-7">
                            <i class="fa fa-plus-circle fa-w-20"></i>
                        </span>
                        Tambah
                    </button>
                </div>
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
                        <th scope="col">Alamat</th>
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


<div class="modal fade mt-3" id="modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" data-backdrop="static">
    <div class="modal-dialog modal-md mt-5" role="document">
      <div class="modal-content">
          <div class="modal-header tit-up">
            <h4 class="modal-title" id="form-title">Tambah Data Korban</h4>
          </div>
          <div class="modal-body customer-box">
              <div class="buttonload modal-load">
                      <i class="fa fa-spinner fa-spin modal-load-spinner"></i>
              </div>
              <!-- Tab panes -->
              <form role="form" name="form" id="form" class="form-horizontal">
              {{csrf_field()}}
              <input type="hidden" id="bencana_id" name="bencana_id" value="{{Formatter::encrypt0($q->id)}}" readonly />
              <input type="hidden" id="id" name="id" readonly />
              <input type="hidden" id="param" name="param" readonly />
                  <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                      <label>Nama</label>
                                        <input type="text" class="form-control" name="nama" id="nama" Placeholder="Nama" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                      <label>KK/AK</label>
                                      <fieldset class="position-relative form-group d-flex">
                                        <div class="position-relative form-check mr-2"><label class="form-check-label"><input name="kk_ak" type="radio" value="AK" id="kk_ak_ak" class="form-check-input" checked> AK</label>
                                        </div>
                                        <div class="position-relative form-check"><label class="form-check-label"><input name="kk_ak" type="radio" value="KK" id="kk_ak_kk" class="form-check-input">KK</label></div>
                                      </fieldset>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                      <label>Jenis Kelamin</label>
                                      <fieldset class="position-relative form-group d-flex">
                                        <div class="position-relative form-check mr-2"><label class="form-check-label"><input name="jenis_kelamin" type="radio" value="L" id="jenis_kelamin_l" class="form-check-input" checked> L</label>
                                        </div>
                                        <div class="position-relative form-check"><label class="form-check-label"><input name="jenis_kelamin" type="radio" value="P" id="jenis_kelamin_p" class="form-check-input">P</label></div>
                                      </fieldset>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                      <label>Usia(Tahun)</label>
                                        <input type="number" class="form-control" name="usia" id="usia" Placeholder="0" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                      <label>Pendidikan</label>
                                      @php
                                          $pendidikan=array('SD','SMP','SMA','S1','S2','S3');
                                      @endphp
                                        <select class="form-control" name="pendidikan" id="pendidikan">
                                            <option value="">Pilih</option>
                                            @foreach ($pendidikan as $key=>$value)
                                                <option value="{{$value}}">{{$value}}</option>
                                            @endforeach
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                      <label>Kelompok Rentan</label>
                                      @php
                                          $kelompok=array('d'=>'Disabilitas','l'=>'Lansia','ih'=>'Ibu Hamil');
                                      @endphp
                                        <select class="form-control" name="kelompok_rentan" id="kelompok_rentan">
                                            <option value="">Pilih</option>
                                            @foreach ($kelompok as $key=>$value)
                                                <option value="{{$key}}">{{$value}}</option>
                                            @endforeach
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                      <label>Status</label>
                                      @php
                                          $status=array('m'=>'Meninggal','h'=>'Hilang','lb'=>'Luka Berat','lr'=>'Luka Ringan','ms'=>'Mengungsi');
                                      @endphp
                                        <select class="form-control" name="status" id="status">
                                            <option value="">Pilih</option>
                                            @foreach ($status as $key=>$value)
                                                <option value="{{$key}}">{{$value}}</option>
                                            @endforeach
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                      <label>Alamat</label>
                                      <textarea class="form-control" id="alamat" name="alamat"></textarea>
                                </div>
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

<script>
    $('document').ready(function(){
        $('.modal-load').hide();

        $('#add').click(function(e){
            e.preventDefault();
            $('#form').parsley().reset();
            $("#param").val('add');
            $('#form-title').text('Tambah Data Korban');
            process_done1('#simpan','<i class="fa fa-save"></i> Simpan');
            $('#form')[0].reset();
            $('#id').val('');
            $('.modal-load').hide();
            $("#modal").modal('show');
        });

        var ax_save;
        var ax_save_account;
        var table;
        table = $('#t_korban').DataTable({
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
            {data: 'alamat', name: 'alamat'},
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



        $("#save").click(function(e) {
                e.preventDefault();
                if ($('#form').parsley().validate()) {
                    var param = this;
                    process1(param);
                    var form = $('form')[0];
                    var form_data = new FormData(form);
                    ax_save = $.ajax({
                        type: 'POST',
                        data: form_data,
                        contentType : false,
                        processData : false,
                        cache: false,
                        async:true,
                        url: "{{ route('bencana.korban.store') }}",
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

        $('#t_korban').on( 'click', 'tr .edit', function () {
                $('.modal-load').show();
                $('#form-title').text('Edit Jenis Bencana');
                $('#form').parsley().reset();
                var id = $(this).data("id");
                $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('bencana.korban.get_data')}}",
                dataType: 'json',
                success : function(data) {
                    $('#id').val(data.id);
                    $('#param').val('edit');
                    $("#nama").val(data.result.nama);
                    $('input:radio[name=kk_ak]').prop('checked',false);
                    if(data.result.kk_ak=='KK'){
                        $("#kk_ak_kk").prop('checked',true);
                    }else{
                        $("#kk_ak_ak").prop('checked',true);
                    }
                    $('input:radio[name=jenis_kelamin]').prop('checked',false);
                    if(data.result.jenis_kelamin=='L'){
                        $("#jenis_kelamin_l").prop('checked',true);
                    }else{
                        $("#jenis_kelamin_p").prop('checked',true);
                    }
                    $("#jenis_kelamin").val(data.result.jenis_kelamin);
                    $("#usia").val(data.result.usia);
                    $("#pendidikan").val(data.result.pendidikan);
                    $("#kelompok_rentan").val(data.result.kelompok_rentan);
                    $("#alamat").val(data.result.alamat);
                    $("#status").val(data.result.status);

                    if(data.template_text!=undefined || data.template_text!=null){


                        $("#editor").html(myeditor.setData(data.template_text));
                    }
                    $('.modal-load').hide();
                }
                });

            });


            $('#t_korban').on( 'click', 'tr .delete', function () {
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
                        url     : "{{route('bencana.korban.destroy')}}",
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
