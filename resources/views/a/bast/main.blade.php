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

<form role="form" name="form" id="form" class="form-horizontal">
    {{csrf_field()}}
<div class="row">

    <div class="col-md-6">
        <div class="card p-3">
            <div class="modal-content">
                <div class="modal-header tit-up">
                  <h4 class="modal-title" id="form-title">Pihak Pengelola Gudang</h4>
                </div>
                <div class="modal-body customer-box">
                    <!-- Tab panes -->
                    <input type="hidden" id="pengelola_kode" name="pengelola_kode" value="{{$pengelola->kode}}" readonly />
                    <input type="hidden" id="param" name="param" readonly />
                        <div class="row">
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Nama</label>
                                      <input type="text" class="form-control" name="pengelola_nama" id="pengelola_nama" value="{{$pengelola->nama}}" Placeholder="Nama" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>NIP</label>
                                      <input type="text" class="form-control" name="pengelola_nip" id="pengelola_nip" value="{{$pengelola->nip}}" Placeholder="NIP" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Jabatan</label>
                                      <input type="text" class="form-control" name="pengelola_jabatan" id="pengelola_jabatan" value="{{$pengelola->jabatan}}" Placeholder="Jabatan" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Instansi</label>
                                      <input type="text" class="form-control" name="pengelola_instansi" id="pengelola_instansi" value="{{$pengelola->instansi}}" Placeholder="Instansi" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Alamat</label>
                                      <textarea class="form-control" name="pengelola_alamat" id="pengelola_alamat" Placeholder="Alamat" required >{{$pengelola->alamat}}</textarea>
                                  </div>
                              </div>
                          </div>

                        </div>
                </div>
            </div>
        </div>

    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <div class="modal-content">
                <div class="modal-header tit-up">
                  <h4 class="modal-title" id="form-title">Kepala Bidang Perlindungan dan Jaminan Sosial </h4>
                </div>
                <div class="modal-body customer-box">
                    <!-- Tab panes -->
                    <input type="hidden" id="kepala_kode" name="kepala_kode" value="{{$kepala->kode}}" readonly />
                    <input type="hidden" id="param" name="param" readonly />
                        <div class="row">
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Nama</label>
                                      <input type="text" class="form-control" name="kepala_nama" id="kepala_nama" value="{{$kepala->nama}}" Placeholder="Nama" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>NIP</label>
                                      <input type="text" class="form-control" name="kepala_nip" id="kepala_nip" value="{{$kepala->nip}}" Placeholder="NIP" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Jabatan</label>
                                      <input type="text" class="form-control" name="kepala_jabatan" id="kepala_jabatan" value="{{$kepala->jabatan}}" Placeholder="Jabatan" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Instansi</label>
                                      <input type="text" class="form-control" name="kepala_instansi" id="kepala_instansi" value="{{$kepala->instansi}}" Placeholder="Instansi" required >
                                  </div>
                              </div>
                          </div>
                          <div class="col-md-12">
                              <div class="form-group">
                                  <div class="col-sm-12">
                                    <label>Alamat</label>
                                      <textarea class="form-control" name="kepala_alamat" id="kepala_alamat" Placeholder="Alamat" required >{{$kepala->alamat}}</textarea>
                                  </div>
                              </div>
                          </div>

                        </div>
                </div>
            </div>
        </div>

    </div>
    <div class="col-md-12">

        <div class="modal-footer">

            <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                <i class="fa fa-save"></i> Update
            </button>
        </div>
    </div>
</div>

</form>
<!-- Menampilkan Data -->

<script>
    $('document').ready(function(){
        $('.modal-load').hide();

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
                        url: "{{ route('bastupdate.store') }}",
                        DataType: 'json',
                        success: function(data) {
                            process_done1(param, '<i class="fa fa-save"></i> Update');
                            Swal.fire('Success!', data.text, 'success');
                            location.reload();
                            $('#modal').modal('toggle');
                        },
                        error: function(reject) {
                            process_done1(param, '<i class="fa fa-save"></i> Update');
                            Swal.fire("Error", "Maaf, terjadi kesalahan", "error");
                        }
                    });
                } else {
                    return false();
                }

            });

        $('#t_bastupdate').on( 'click', 'tr .edit', function () {
                $('.modal-load').show();
                $('#form-title').text('Edit Satuan');
                $('#form').parsley().reset();
                var id = $(this).data("id");
                $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('bastupdate.get_data')}}",
                dataType: 'json',
                success : function(data) {
                    $('#id').val(data.id);
                    $('#param').val('edit');
                    $("#bast").val(data.bast);

                    if(data.template_text!=undefined || data.template_text!=null){


                        $("#editor").html(myeditor.setData(data.template_text));
                    }
                    $('.modal-load').hide();
                }
                });

            });


            $('#t_bastupdate').on( 'click', 'tr .delete', function () {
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
                        url     : "{{route('bastupdate.destroy')}}",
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

