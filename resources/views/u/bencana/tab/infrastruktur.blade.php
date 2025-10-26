<div class="row p-2">
    <div class="col-md-12 mb-2">
        <h5 class="card-title">Infrastruktur</h5>
    </div>
    <div class="col-md-12">
        <form role="form" name="form" id="form" class="form-horizontal">
        {{csrf_field()}}
        <input type="hidden" id="bencana_id" name="bencana_id" value="{{Formatter::encrypt0($q->id)}}" readonly />
        <div class="row">
            <div class="col-md-12 mb-3">
                <h6 class=" font-weight-bold">Rumah Tinggal</h6>
                @php
                    $rumah_tinggal= array('rusak_ringan'=>'Rusak Ringan','rusak_berat'=>'Rusak Berat','rusak_total'=>'Rusak Total','terendam'=>'Terendam');
                @endphp
                <div class="form-inline">
                    @foreach ($rumah_tinggal as $key=>$val )
                    @php
                        $val_show=DB::table('bencana_infrastruktur_rumah')->whereRaw("bencana_id='$q->id' AND kondisi='$key'")->first();
                        $jumlah='';
                        if($val_show){
                            $jumlah=$val_show->jumlah;
                        }
                    @endphp
                    <div class="mb-2 mr-sm-2 mb-sm-0 position-relative form-group mr-2 mt-2">
                        <label for="{{$key}}" class="mr-sm-2">{{$val}}</label>
                        <input name="rumah[{{$key}}]" id="{{$key}}" placeholder="0" type="number" value="{{$jumlah}}" class="form-control text-right" style="width: 100px;">
                    </div>
                    @endforeach
                </div>

            </div>
            <div class="col-md-12 mb-3">
                <h6 class=" font-weight-bold">Fasilitas Umum</h6>
                @php
                    $umum=DB::table('infrastrukturs')->where('kategori','Umum')->get();
                @endphp
                <div class="form-inline">
                    @foreach ($umum as $dt )
                    @php
                        $val_show=DB::table('bencana_infrastruktur_umum')->whereRaw("bencana_id='$q->id' AND infrastruktur_id='$dt->id'")->first();
                        $jumlah='';
                        if($val_show){
                            $jumlah=$val_show->jumlah;
                        }
                    @endphp
                    <div class="mb-2 mr-sm-2 mb-sm-0 position-relative form-group mr-2 mt-2">
                        <label for="{{$dt->id}}" class="mr-sm-2">{{$dt->infrastruktur}}</label>
                        <input name="umum[{{$dt->id}}]" id="{{$dt->id}}" placeholder="0" type="number" value="{{$jumlah}}" class="form-control text-right" style="width: 100px;">
                    </div>
                    @endforeach
                </div>

            </div>
            <div class="col-md-12 mb-3">
                <h6 class=" font-weight-bold">Fasilitas Sosial</h6>
                @php
                    $sosial=DB::table('infrastrukturs')->where('kategori','Sosial')->get();
                @endphp
                <div class="form-inline">
                    @foreach ($sosial as $dt )
                    @php
                        $val_show=DB::table('bencana_infrastruktur_sosial')->whereRaw("bencana_id='$q->id' AND infrastruktur_id='$dt->id'")->first();
                        $jumlah='';
                        if($val_show){
                            $jumlah=$val_show->jumlah;
                        }
                    @endphp
                    <div class="mb-2 mr-sm-2 mb-sm-0 position-relative form-group mr-2 mt-2">
                        <label for="{{$dt->id}}" class="mr-sm-2">{{$dt->infrastruktur}}</label>
                        <input name="sosial[{{$dt->id}}]" id="{{$dt->id}}" placeholder="0" type="number"  value="{{$jumlah}}" class="form-control text-right" style="width: 100px;">
                    </div>
                    @endforeach
                </div>

            </div>
            <div class="col-md-12 mb-3">
                <h6 class=" font-weight-bold">Taksiran Kerugian</h6>
                @php
                $main=DB::table('bencana_infrastrukturs')->whereRaw("bencana_id='$q->id'")->first();
                    $jumlah='';
                    if($main){
                        $jumlah=$main->taksiran_kerugian;
                    }
                @endphp
                <div class="form-inline">
                    <div class="mb-2 mr-sm-2 mb-sm-0 position-relative form-group mr-2 mt-2">
                        <label for="taksiran_kerugian" class="mr-sm-2">Jumlah(Rp)</label>
                        <input name="taksiran_kerugian" id="taksiran_kerugian" placeholder="0" value="{{$jumlah}}" type="number" class="form-control text-right" style="">
                    </div>
                </div>

            </div>
        </div>
        </form>
        <div class="row">
            <div class="col-md-12">
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary btn-md" name="save" id="save">
                        <i class="fa fa-save"></i> Update
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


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
                        url: "{{ route('bencana.infrastruktur.store') }}",
                        DataType: 'json',
                        success: function(data) {
                            process_done1(param, '<i class="fa fa-save"></i> Update');
                            Swal.fire('Success!', data.text, 'success');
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



    });
</script>
