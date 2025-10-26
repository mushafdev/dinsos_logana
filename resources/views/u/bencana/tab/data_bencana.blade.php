<div class="row p-2">
    <div class="col-md-12 mb-2">
        <h5 class="card-title">Data Bencana</h5>
    </div>
    <div class="col-md-12">
        <form role="form" name="form" id="form" class="form-horizontal">
        {{ csrf_field() }}
        <input type="hidden" id="id" name="id" value="{{Formatter::encrypt0($q->id)}}"  readonly />

        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                        <label>Waktu </label>
                        <input type="datetime-local" class="form-control" name="waktu" id="waktu" value="{{$q->waktu}}"  placeholder="" required>

                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                        <label>Jenis Bencana </label>
                        <select class="form-control select2" name="jenis_bencana_id" id="jenis_bencana_id" style="width:100%" data-parsley-errors-container="#kategori_error" required>
                            <option value="">--Pilih--</option>
                            @foreach ($kategori as $key => $val )
                            <optgroup label="{{$val}}">
                                @foreach ($jenis_bencana->where('kategori',$val) as $dt )
                                <option value="{{$dt->id}}" {{($q->jenis_bencana_id==$dt->id)?'selected':''}}>{{$dt->jenis_bencana}}</option>
                                @endforeach
                            </optgroup>
                            @endforeach

                        </select>

                        <div id="kategori_error"></div>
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
                    <label>Alamat </label>
                    <textarea type="text" class="form-control" name="alamat" id="alamat"  placeholder="Alamat" required>{{$q->alamat}}</textarea>

                </div>
            </div>
            <div class="col-md-12 form_deskripsi">

                <div class="form-group">
                      <label>Deskripsi (Penyebab Bencana)</label>
                      <div id="toolbar-container"></div>
                        <div class="" id="editor">{!!$q->deskripsi!!}</div>
                </div>
            </div>
        </div>
        <div class="row">

            <div class="col-md-12">
                <div class="form-group">
                    <div class="" id="t_image">

                    </div>
                </div>
                <div class="form-group">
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
            @php
                $dokumen=DB::table('jenis_dokuments')->whereRaw("status_aktif='Y' AND kategori='upload kecamatan'")->get();
            @endphp
            @if ($dokumen->count()>0)
            <div class="col-md-12">
                <div class="form-group">
                    <div class="" id="t_file">

                    </div>
                </div>
                <label>File <br><span class="text-info">*Upload dengan type file : pdf</span> </label>
                @foreach ($dokumen as $dok )
                <div class="input-group hdtuto control-group lst increment mb-1" >
                    <input type="text" name="judul_file[]" class="form-control mr-2" placeholder="Nama File" value="{{$dok->nama_dokumen}}" readonly>
                    <input type="hidden" name="jenis_dokumen_id[]" class="form-control mr-2" placeholder="Nama File" value="{{$dok->id}}" readonly>
                    <input type="file" name="filenames[]" class="myfrm form-control" accept="application/pdf">
                    <div class="input-group-btn">
                        {{-- <button class="btn btn-success btn-clone btn-lg ml-2" type="button"><i class="fa fa-plus"></i> Tambah </button> --}}
                        @php
                        $bencana_files=DB::table('bencana_files')->whereRaw("jenis_dokumen_id='$dok->id' AND bencana_id='$q->id'")->first();
                        if(!empty($bencana_files->file)){
                            echo '<a target="_blank" href="'.url('storage/files/bencana/'.$bencana_files->file).'" class="btn btn-info  btn-lg ml-2" type="button"> Lihat File </a>';
                        }else{
                            echo '<button class="btn btn-warning btn-lg ml-2" type="button"> Kosong </button>';
                        }

                        @endphp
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
            @endif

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
<script src="{{asset('assets/vendor/ckeditor5Document/ckeditor.js')}}"></script>
<script>
    $('document').ready(function(){

        getImageTable();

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
                        ],
                        shouldNotGroupWhenFull: false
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

        getDesa('{{$q->kecamatan_id}}','{{$q->desa_id}}');

        $(".kecamatan").change(function(e) {
            var id = $(this).val();
            getDesa(id,'');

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
            if($('#form').parsley().validate()){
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
                url     : "{{route('bencana.update')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Update');
                    Swal.fire({
                        title: "Success!",
                        text: 'Data sukses diupdate',
                        type: "success",
                        timer: 2000
                    }).then((result) => {
                        location.reload();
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

        $('#t_image').on( 'click', 'tr .delete', function () {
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
                    url     : "{{route('bencana.delete_image_table')}}",
                    success : function(data) {
                        Swal.fire('Success!','Deleted successfully.','success');
                        getImageTable();
                    },
                    error : function(){
                        Swal.fire("Error", "There is an error", "error");
                    }
                });
            }
            })
        });


    });

    function getImageTable(){
        $.ajax({
                type    : 'GET',
                data    : {id:'{{Formatter::encrypt0($q->id)}}'},
                url     : "{{route('bencana.get_image_table')}}",
                dataType: 'json',
                success : function(data) {
                    $('#t_image').html(data.table);
                }
                });
    }

    function getDesa(id,desa_id){
        $.ajax({
                type    : 'GET',
                data    : {id:id,desa_id:desa_id},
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
