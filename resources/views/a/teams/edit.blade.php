@extends('a.main')

@section('content')

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{$icon}} text-white">
                </i>
            </div>
            <div>
                {{$title}}
                <div class="page-title-subheading">
                    {{$sub_title}}
                </div>
            </div>
        </div>
        <div class="page-title-actions">
        <div class="text-right">
        </div>
        </div>
    </div>
</div>
<div class="row mb-2 card p-0">
<form role="form" name="form-team" id="form-team" class="form-horizontal">
                {{ csrf_field() }}
                <input type="hidden" id="id" name="id" value="{{Formatter::encrypt0($q->id)}}"  readonly />
                <input type="hidden" id="role" name="role" value="{{$role}}"  readonly />
                <input type="hidden" id="kecamatan_id" name="kecamatan_id" value="{{$q->kecamatan_id}}"  readonly />
                <input type="hidden" id="desa_id" name="desa_id" value="{{$q->desa_id}}"  readonly />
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
                                <img src="{{asset('storage/images/teams/'.$q->photo)}}" id="img_show" class="avatar rounded-circle img-thumbnail mb-2" alt="avatar" style="height:200px;width:200px;object-fit: cover;">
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
                            <div class="row p-2">
                                <div class="col-md-12 mb-2">
                                    <h5 class="card-title">Data Pribadi</h5>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                            <label>Nama<span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="nama" id="nama" value="{{$q->nama}}"  placeholder="Nama" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                            <label>Jabatan<span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="jabatan" id="jabatan" value="{{$q->jabatan}}"   placeholder="Jabatan" required>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                            <label>Tempat dan Tanggal Lahir </label>
                                            <div class="row">
                                                <div class="col-7 pr-1">
                                                    <input type="text" class="form-control" name="tempat_lahir" id="tempat_lahir" value="{{$q->tempat_lahir}}"   placeholder="Tempat Lahir" >
                                                </div>
                                                <div class="col-5 pl-1">
                                                    <input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir" value="{{$q->tanggal_lahir}}"   placeholder="DD/MM/YYYY" >
                                                </div>
                                            </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>No. KTP <span class="red"></span></label>
                                        <input type="text" class="form-control" name="no_ktp" id="no_ktp" value="{{$q->no_ktp}}"   placeholder="No. KTP">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email <span class="red"></span></label>
                                        <input type="email" class="form-control" name="email" id="email" value="{{$q->email}}"   placeholder="email@email.com">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Telphone (No. WA) <span class="red"></span></label>
                                        <input type="number" class="form-control" name="telephone" id="telephone"  value="{{$q->telephone}}"  placeholder="Telephone">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Alamat <span class="red"></span></label>
                                        <textarea type="text" class="form-control" name="alamat" id="alamat" placeholder="Alamat" >{{$q->alamat}} </textarea>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <h5 class="card-title">Akun</h5>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                            <label>Status Aktif</label>
                                            <select class="form-control col-lg-12 col-md-12 col-12" id="aktif" name="aktif">
                                                @php
                                                $d_active=array('Aktif' =>'Y' ,'Tidak Aktif'=>'N');
                                                @endphp
                                                @foreach($d_active as $akt => $value)
                                                <option value="{{$value}}" {{($value==$q->aktif)?'selected':''}}>{{$akt}}</option>
                                                @endforeach
                                            </select>
                                    </div>

                                </div>
                            </div>
                            <div class="row p-3">
                                <div class="modal-footer w-100">
                                    <a href="{{route('teams.main')}}?role={{$role}}&param={{Formatter::encrypt0($param)}}" class="btn btn-info btn-md" name="cancel" id="cancel">
                                    <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a>
                                    <a href="{{route('teams.create')}}" class="btn btn-success btn-md" name="new" id="new">
                                    <i class="fa fa-plus"></i> Buat Baru</a>
                                    <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                                        <i class="fa fa-save"></i> Simpan
                                    </button>
                                </div>
                            </div>
                        </div>
                </div>

</form>
</div>



<script>
    $('document').ready(function(){
        $("#save").click(function(e) {
            e.preventDefault();
            if($('#form-team').parsley().validate()){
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
                dataType:'json',
                url     : "{{route('teams.update')}}",
                success : function(data) {
                process_done1(param,'<i class="fa fa-save"></i> Simpan');
                Swal.fire({
                        title: "Success!",
                        text: data.text,
                        type: "success",
                        timer: 2000
                    }).then((result) => {

                        location.replace("{{route('teams.main')}}?role={{$role}}&param={{Formatter::encrypt0($param)}}");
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

        $("#pengurus").change(function() {
            if($(this).val()=='y'){
                $("#jabatan").prop('readonly',false);
                $("#jabatan").prop('required',true);
            }else{
                $("#jabatan").prop('readonly',true);
                $("#jabatan").prop('required',false);
                $("#jabatan").val('');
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

