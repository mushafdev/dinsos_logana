@extends('a.main')

@section('content')

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{$icon}} text-white">
                </i>
            </div>
            <div>{{$title}}
            </div>
        </div>
        <div class="page-title-actions">
        <div class="text-right">
        </div>
        </div>
    </div>
</div>
<div class="row mb-2 card p-3">
    <form role="form" name="form-kontakupdate" id="form-kontakupdate" class="form-horizontal">
    {{ csrf_field() }}
    <input type="hidden" id="id" name="id" value="{{Formatter::encrypt0($q->id)}}"  readonly />
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="form-group">
                    <div class="col-sm-12">
                        <label>Alamat </label>
                            <input type="text" class="form-control" name="alamat" id="alamat" value="{{$q->alamat}}"  placeholder="Alamat" required>
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>No. Hp </label>
                            <input type="text" class="form-control" name="phone" id="phone" value="{{$q->phone}}"   placeholder="No. Hp" required>
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Email </label>
                            <input type="email" class="form-control" name="email" id="email" value="{{$q->email}}"  placeholder="Email" required>
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Facebook </label>
                            <input type="text" class="form-control" name="facebook" id="facebook" value="{{$q->facebook}}"  placeholder="Facebook" required>
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Link Facebook </label>
                            <input type="text" class="form-control" name="facebook_link" id="facebook_link" value="{{$q->facebook_link}}"  placeholder="Link Facebook ">
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Instagram </label>
                            <input type="text" class="form-control" name="instagram" id="instagram" value="{{$q->instagram}}"  placeholder="Instagram" required>
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Link Instagram </label>
                            <input type="text" class="form-control" name="instagram_link" id="instagram_link"  value="{{$q->instagram_link}}" placeholder="Link Instagram ">
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Whatsapp </label>
                            <input type="text" class="form-control" name="whatsapp" id="whatsapp" value="{{$q->whatsapp}}"  placeholder="Whatsapp" required>
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Link Whatsapp </label>
                            <input type="text" class="form-control" name="whatsapp_link" id="whatsapp_link" value="{{$q->whatsapp_link}}"  placeholder="Link Whatsapp">
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Link Map</label>
                            <input type="text" class="form-control" name="map" id="map" value="{{$q->map}}"  placeholder="Link Map">
                        </div>
                    </div>

                    <div class="form-group">
                    <div class="col-sm-12">
                        <label>Tax</label>
                            <input type="text" class="form-control" name="tax" id="tax" value="{{$q->tax}}"  placeholder="Tax">
                        </div>
                    </div>

            </div>
        </div>
    </form>
</div>

<div class="row mb-5 card p-3">
    <div class="modal-footer">
        <button type="button" class="btn btn-primary btn-md" name="save" id="save">
            <i class="fa fa-save"></i> Simpan
        </button>
    </div>
</div>

<script src="{{asset('assets/vendor/tinymce/tinymce.min.js')}}"></script>
<script>
    tinymce.init({selector:'#content',menubar:'',theme:'modern'});
    $('document').ready(function(){
        $("#save").click(function(e) {
            e.preventDefault();
            if($('#form-kontakupdate').parsley().validate()){
            var param = this;
            process1(param);
            tinymce.triggerSave(true,true);
            var form = $('form')[0];
            var form_data = new FormData(form);
            ax_save = $.ajax({
                type    : 'POST',
                data    : form_data,
                contentType : false,
                processData : false,
                cache: false,
                async:true,
                url     : "{{route('kontakupdate.update')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    Swal.fire("Success!",'',"success");
                },
                error: function (reject) {
                    process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    if( reject.status === 422 ) {
                        var data=reject.responseText;
                        var jsonResponse = JSON.parse(data);
                    }else{
                        Swal.fire("Error", "There is an error", "error");
                    }
                }
            });
            }else {
            return false();
            }

        });


    });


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

