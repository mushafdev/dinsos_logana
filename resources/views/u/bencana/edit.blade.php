@extends('u.main')

@section('content')

<div class="app-page-title">
    <div class="page-title-wrapper">
        <div class="page-title-heading">
            <div class="page-title-icon-small bg-malibu-beach">
                <i class="{{$icon}} text-white">
                </i>
            </div>
            <div>Detail Laporan Kejadian
            </div>
        </div>
        <div class="page-title-actions">
            <div class="text-right">
                <a href="{{route('bencana.main')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                    <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a>
                <button type="button" class="btn btn-primary btn-md" name="send" id="send">
                    <i class="fa fa-paper-plane"></i> Kirim Laporan</button>
            </div>
        </div>
    </div>
</div>
<div class="row mb-2 card">
                @php
                    $data_bencana='';
                    $korban='';
                    $infrastruktur='';
                    $kebutuhan_saran='';

                    $view_data_bencana='';
                    $view_korban='';
                    $view_infrastruktur='';
                    $view_kebutuhan_saran='';
                    $tab= Request::Input('tab');
                    if($tab=='korban'){
                        $korban='show active';
                        $view_korban='u.bencana.tab.korban';
                    }elseif($tab=='infrastruktur'){
                        $infrastruktur='show active';
                        $view_infrastruktur='u.bencana.tab.infrastruktur';
                    }elseif($tab=='kebutuhan-saran'){
                        $kebutuhan_saran='show active';
                        $view_kebutuhan_saran='u.bencana.tab.kebutuhan_saran';
                    }else{
                        $data_bencana='show active';
                        $view_data_bencana='u.bencana.tab.data_bencana';
                    }
                @endphp

                <div class="col-md-12 col-sm-12">
                    <ul class="body-tabs body-tabs-layout tabs-animated body-tabs-animated nav">
                        <li class="nav-item">
                            <a  class="nav-link {{$data_bencana}}"  href="{{route('bencana.edit',Formatter::encrypt0($q->id))}}?tab=data-bencana" aria-selected="true">
                                <span>Data Bencana</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a  class="nav-link {{$korban}}" href="{{route('bencana.edit',Formatter::encrypt0($q->id))}}?tab=korban" aria-selected="false">
                                <span>Korban Bencana</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a  class="nav-link {{$infrastruktur}}"  href="{{route('bencana.edit',Formatter::encrypt0($q->id))}}?tab=infrastruktur" aria-selected="false">
                                <span>Infrastruktur</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a  class="nav-link {{$kebutuhan_saran}}" href="{{route('bencana.edit',Formatter::encrypt0($q->id))}}?tab=kebutuhan-saran" aria-selected="false">
                                <span>Kebutuhan dan Saran</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane tabs-animation fade {{$data_bencana}}" >
                            @if(!empty($view_data_bencana))
                                @include($view_data_bencana)
                            @endif
                        </div>

                        <div class="tab-pane tabs-animation fade {{$korban}}" >
                            @if(!empty($view_korban))
                                @include($view_korban)
                            @endif
                        </div>

                        <div class="tab-pane tabs-animation fade {{$infrastruktur}}">
                            @if(!empty($view_infrastruktur))
                                @include($view_infrastruktur)
                            @endif
                        </div>

                        <div class="tab-pane tabs-animation fade {{$kebutuhan_saran}}" >
                            @if(!empty($view_kebutuhan_saran))
                                @include($view_kebutuhan_saran)
                            @endif
                        </div>

                    </div>

                </div>
</div>

<div class="row mb-5 card p-3">
            <div class="modal-footer">
                <a href="{{route('bencana.main')}}" class="btn btn-success btn-md" name="cancel" id="cancel">
                <i class="fa fa-arrow-left"></i> Kembali Ke Daftar</a>
                <button type="button" class="btn btn-primary btn-md" name="send2" id="send2">
                    <i class="fa fa-paper-plane"></i> Kirim Laporan</button>
            </div>
</div>

<script>
    $('document').ready(function(){
        $("#send,#send2").click(function(e) {

            e.preventDefault();
            Swal.fire({
            title: 'Apa anda sudah yakin?',
            text: "Periksa Kembali data sebelum dikirim!",
            type: 'warning',
            allowOutsideClick: false,
            showCancelButton: true,
            showLoaderOnConfirm: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Saya yakin',
            cancelButtonText: 'No'
            }).then((result) => {
            if (result.value) {
                var param = this;
                process1(param);
                $.ajax({
                    type    : 'POST',
                    data    : {id:'{{Formatter::encrypt0($q->id)}}',_token:"{{csrf_token()}}"},
                    url     : "{{route('bencana.kirim_laporan')}}",
                    success : function(data) {
                        Swal.fire({
                                title: "Success!",
                                text: data.text,
                                type: "success",
                                timer: 2000
                        }).then((result) => {
                            location.replace("{{route('bencana.main')}}");
                        });
                    },
                    error : function(){
                        Swal.fire("Error", "There is an error", "error");
                        process_done1(param,'<i class="fa fa-paper-plane"></i> Kirim Laporan');
                    }
                });
            }
            });

        });
    });
</script>
@endsection

