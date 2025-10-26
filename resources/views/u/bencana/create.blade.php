@extends('u.main')

@section('content')

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{$icon}} text-white">
                </i>
            </div>
            <div>Buat Laporan Kejadian
            </div>
        </div>
        <div class="page-title-actions">
        <div class="text-right">
        </div>
        </div>
    </div>
</div>
<form role="form" name="form-user" id="form-user" class="form-horizontal">
                {{ csrf_field() }}
                <input type="hidden" id="id" name="id"  readonly />
                <div class="row mb-2 card p-0 pt-3">

                <div class="col-md-12 col-sm-12 p-md-4">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label>Waktu </label>
                                    <input type="datetime-local" class="form-control" name="waktu" id="waktu"  placeholder="" value="{{date('Y-m-d H:i')}}" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label>Jenis Bencana </label>
                                    <select class="form-control select2" name="jenis_bencana_id" id="jenis_bencana_id" style="width:100%" data-parsley-errors-container="#kategori_error" required>
                                        <option value="">--Pilih--</option>
                                        @foreach ($kategori as $key => $val )
                                        <optgroup label="{{$val}}">
                                            @foreach ($jenis_bencana->where('kategori',$val) as $dt )
                                                <option value="{{$dt->id}}">{{$dt->jenis_bencana}}</option>
                                            @endforeach
                                        </optgroup>
                                        @endforeach

                                    </select>

                                    <div id="kategori_error"></div>
                                </div>
                            </div>
                        </div>
                        @if(Session::get('role')=='kecamatan')
                        <input type="hidden" name="kecamatan_id" id="kecamatan_id" value="{{Session::get('kecamatan_id')}}">
                        <div class="col-md">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label>Desa </label>
                                    <select class="form-control select2 desa" name="desa_id" id="desa_id" style="width:100%" data-parsley-errors-container="#desa_error">
                                        <option value="">--Pilih--</option>
                                    </select>

                                    <div id="desa_error"></div>
                                </div>
                            </div>
                        </div>

                        @else

                        <input type="hidden" name="kecamatan_id" id="kecamatan_id" value="{{Session::get('kecamatan_id')}}">
                        <input type="hidden" name="desa_id" id="desa_id" value="{{Session::get('desa_id')}}">

                        @endif

                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label>Alamat </label>
                                    <input type="text" class="form-control" name="alamat" id="alamat"  placeholder="Alamat" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 form_deskripsi">

                            <div class="form-group">
                                <div class="col-sm-12">
                                    <label>Deskripsi (Penyebab Bencana)</label>
                                    <div id="toolbar-container"></div>
                                    <div class="" id="editor"></div>
                                </div>
                            </div>
                        </div>
                        <div class="ml-3 col-md-12">
                            <h5>Lampiran</h5>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group ">
                                <div class="col-sm-12" id="t_image">

                                </div>
                            </div>
                            <div class="form-group ">

                                <div class="col-sm-12">
                                    <label>Gambar <br><span class="text-info">*Upload dengan type file : jpeg,jpg,png</span> </label>
                                    <div class="input-group hdtuto control-group lst increment-image" >
                                        <input type="text" name="judul_image[]" class="form-control mr-2" placeholder="Nama File">
                                        <input type="file" name="fileimages[]" class="myfrm form-control" accept="image/*">
                                        <div class="input-group-btn">
                                            <button class="btn btn-success btn-clone-image btn-lg ml-2" type="button"><i class="fa fa-plus"></i> Tambah </button>
                                        </div>
                                    </div>
                                    <div class="clone-image hide">
                                        <div class="hdtuto control-group lst input-group" style="margin-top:10px">
                                            <input type="text" name="judul_image[]" class="form-control mr-2" placeholder="Nama File">
                                            <input type="file" name="fileimages[]" class="myfrm form-control" accept="image/*">
                                            <div class="input-group-btn">
                                                <button class="btn btn-danger btn-lg ml-2" type="button"><i class="fa fa-trash"></i> Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php
                            $dokumen=DB::table('jenis_dokuments')->whereRaw("status_aktif='Y' AND kategori='upload kecamatan'")->get();
                        @endphp
                        @if ($dokumen->count()>0)
                        <div class="col-md-12">
                            <div class="form-group">
                                <div class="col-sm-12" id="t_file">
                                </div>
                            </div>
                            <div class="form-group">

                                <div class="col-sm-12">
                                    <label>File <br><span class="text-info">*Upload dengan type file : pdf</span> </label>
                                        @foreach ($dokumen as $dok )
                                        <div class="input-group hdtuto control-group lst increment mb-1" >
                                            <input type="text" name="judul_file[]" class="form-control mr-2" placeholder="Nama File" value="{{$dok->nama_dokumen}}" readonly>
                                            <input type="hidden" name="jenis_dokumen_id[]" class="form-control mr-2" placeholder="Nama File" value="{{$dok->id}}" readonly>
                                            <input type="file" name="filenames[]" class="myfrm form-control" accept="application/pdf">
                                            <div class="input-group-btn">
                                                {{-- <button class="btn btn-success btn-clone btn-lg ml-2" type="button"><i class="fa fa-plus"></i> Tambah </button> --}}
                                            </div>
                                        </div>
                                        @endforeach
                                    {{-- <div class="clone hide">
                                    <div class="hdtuto control-group lst input-group" style="margin-top:10px">
                                        <input type="text" name="judul_file[]" class="form-control mr-2" placeholder="Nama File">
                                        <input type="file" name="filenames[]" class="myfrm form-control" accept="application/pdf">
                                        <div class="input-group-btn">
                                        <button class="btn btn-danger btn-lg ml-2" type="button"><i class="fa fa-trash"></i> Hapus</button>
                                        </div>
                                    </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>

                        @endif

                    </div>


                </div>

                </div>

</form>

<div class="row mb-5 card p-3">
            <div class="modal-footer">
                <a href="{{route('bencana.main')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a>
                <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
</div>


<script src="{{asset('assets/vendor/ckeditor5Document/ckeditor.js')}}"></script>
<script>
    $('document').ready(function(){
        @if(Session::get('role')=='kecamatan')
        getDesa("{{Session::get('kecamatan_id')}}");
        @endif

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

        $(".kecamatan").change(function(e) {
            var id = $(this).val();
            getDesa(id);
        });

        $(".btn-clone-image").click(function(){
            var lsthmtl = $(".clone-image").html();
            $(".increment-image").after(lsthmtl);
        });

        $("body").on("click",".btn-danger",function(){
            $(this).parents(".hdtuto").remove();
        });

        $("#save").click(function(e) {
            e.preventDefault();
            if($('#form-user').parsley().validate()){
            var param = this;
            process1(param);
            const editorData = myeditor.getData();
            var form = $('form')[0];
            var form_data = new FormData(form);
            form_data.append("deskripsi", editorData);
            ax_save = $.ajax({
                type    : 'POST',
                data    : form_data,
                contentType : false,
                processData : false,
                cache: false,
                async:true,
                url     : "{{route('bencana.store')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                Swal.fire({
                        title: "Success!",
                        text: data.text,
                        type: "success",
                        timer: 2000
                }).then((result) => {

                    location.replace("{{url('bencana/edit')}}/"+data.id);
                });
                },
                error: function (reject) {
                    process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    Swal.fire("Error", "There is an error", "error");
                }
            });
            }else {
            return false();
            }

        });


    });

    function getDesa(id){
        $.ajax({
                type    : 'GET',
                data    : {id:id},
                url     : "{{route('data.desa_by_kecamatan')}}",
                dataType: 'json',
                success : function(data) {
                    $('.desa').html(data.result);
                }
                });
    }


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

