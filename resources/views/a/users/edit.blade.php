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
<div class="row mb-2 card p-0">
<form role="form" name="form-user" id="form-user" class="form-horizontal">
                {{ csrf_field() }}
                <input type="hidden" id="id" name="id" value="{{Formatter::encrypt0($q->id)}}"  readonly />
                <div class="row">
                        <div class="col-md-4 col-sm-12 bg-grey">
                            <div class="text-center p-xs-3 pt-4">
                                    <?php
                                    if(empty($q->photo)){
                                    ?>
                                    <img src="{{asset('assets/images/user.png')}}" id="img_show" class="avatar rounded-circle img-thumbnail mb-2" alt="avatar" style="height:200px;width:200px;object-fit: cover;">
                                    <?php
                                    }else{
                                    ?>
                                    <img src="{{asset('storage/images/users/'.$q->photo)}}" id="img_show" class="avatar rounded-circle img-thumbnail mb-2" alt="avatar" style="height:200px;width:200px;object-fit: cover;">
                                    <?php
                                    }
                                    ?>
                                    <h6 id="file_name">Upload Foto</h6>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="userfile" name="userfile" accept="image/*">
                                        <label class="custom-file-label text-md-left text-left" for="customFile">Browse File</label>
                                    </div>
                                </div>
                        </div>
                        <div class="col-md-8 col-sm-12 pt-3 pb-3">
                            <div class="form-group">
                                    <label>Nama </label>
                                        <input type="text" class="form-control" name="name" id="name"  placeholder="Nama" value="{{$q->name}}" required>

                                </div>
                                <div class="form-group">
                                    <label>Email <span class="red"></span></label>
                                        <input type="email" class="form-control" name="email" id="email" value="{{$q->email}}"  placeholder="email@email.com">

                                </div>
                                <div class="form-group">
                                    <label>Alamat <span class="red"></span></label>
                                        <textarea type="text" class="form-control" name="address" id="address" placeholder="Alamat" required>{{$q->address}}</textarea>

                                </div>
                            <div class="form-group">
                                    <label>Kontak</label>
                                        <input type="text" class="form-control" name="contact" id="contact" placeholder="Kontak" required value="{{$q->contact}}">

                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Level </label>
                                            <select class="form-control" id="level" name="level" required>
                                                <?php

                                                echo '<option value="" >--Pilih--</option>';
                                                $d_level=array('a' =>'Administrator' ,'p'=>'Petugas');
                                                foreach($d_level as $akt => $value):
                                                if($akt==$q->level){$selected='selected';}else{$selected='';}
                                                echo '<option value="'.$akt.'" '.$selected.'>'.$value.'</option>';
                                                endforeach;
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status </label>
                                            <select class="form-control" id="active" name="active">
                                                <?php
                                                $d_active=array('Aktif' =>'Y' ,'Tidak Aktif'=>'N');
                                                foreach($d_active as $akt => $value):
                                                if($value==$q->active){$selected='selected';}else{$selected='';}
                                                echo '<option value="'.$value.'" '.$selected.'>'.$akt.'</option>';
                                                endforeach;
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                </div>



                        </div>
                </div>
</form>
</div>

<div class="row mb-5 card p-3">
            <div class="modal-footer">
                <a href="{{route('users.main')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a>
                <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                    <i class="fa fa-save"></i> Simpan
                </button>
            </div>
</div>


<script>
    $('document').ready(function(){
        $("#save").click(function(e) {
            e.preventDefault();
            if($('#form-user').parsley().validate()){
            var param = this;
            process1(param);
            var form = $('form')[0];
            var form_data = new FormData(form);
            ax_save = $.ajax({
                type    : 'POST',
                data    : form_data,
                contentType : false,
                processData : false,
                cache: false,
                async:true,
                url     : "{{route('users.update')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    Swal.fire("Success!",'',"success");
                },
                error: function (reject) {
                    process_done1(param,'<i class="fa fa-save"></i> Simpan');
                    $('#username').parsley().removeError('uniqueerror', {updateClass: true});
                    if( reject.status === 422 ) {
                        var data=reject.responseText;
                        var jsonResponse = JSON.parse(data);
                        var usernameError=jsonResponse.errors.username;
                        $('#username').parsley().addError('uniqueerror', {message: usernameError, updateClass: true});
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

