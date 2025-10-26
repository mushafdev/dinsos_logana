<div class="row p-2">
    <div class="col-md-12 mb-2">
        <h5 class="card-title">Kebutuhan Mendesak dan Saran</h5>
    </div>
    <div class="col-md-12">
        <form role="form" name="form" id="form" class="form-horizontal">
        {{csrf_field()}}
        <input type="hidden" id="id" name="id" value="{{Formatter::encrypt0($q->id)}}" readonly />
        <div class="row">
            <div class="col-md-12 mb-3">
                <h6 class=" font-weight-bold">Kebutuhan Mendesak</h6>
                <textarea class="form-control" rows="5" id="kebutuhan_mendesak" name="kebutuhan_mendesak">{{$q->kebutuhan_mendesak}}</textarea>
            </div>
            <div class="col-md-12 mb-3">
                <h6 class=" font-weight-bold">Saran</h6>
                <textarea class="form-control" rows="5" id="saran" name="saran">{{$q->saran}}</textarea>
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
                        url: "{{ route('bencana.update_kebutuhan_mendesak') }}",
                        DataType: 'json',
                        success: function(data) {
                            process_done1(param, '<i class="fa fa-save"></i> Update');
                            Swal.fire('Success!', 'Data sukses diupdate', 'success');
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
