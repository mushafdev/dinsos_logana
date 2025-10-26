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
                {{-- <a href="{{route('kategoriupdate.create')}}"   class="btn-shadow btn btn-primary">
                    <span class="btn-icon-wrapper pr-2 opacity-7">
                        <i class="fa fa-plus-circle fa-w-20"></i>
                    </span>
                    Tambah
                </a> --}}
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 p-4 mb-3 card">
        <div class="table-action">
            <form class="form">
                {{ csrf_field() }}
            <div class="row pl-2 pr-2">
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="issueinput3">Tgl Mulai</label>
                        <input type="date" id="start_date" name="start_date" class="form-control"  data-toggle="tooltip" data-trigger="hover" value="{{date('Y-m-01')}}" data-placement="top" data-title="Tgl Mulai" data-original-title="" title="">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label for="issueinput4">Tgl Akhir</label>
                        <input type="date" id="end_date" name="end_date" class="form-control"  data-toggle="tooltip" data-trigger="hover" value="{{date('Y-m-d')}}" data-placement="top" data-title="Tgl Akhir" data-original-title="" title="">
                    </div>
                </div>
                <div class="col-md-3">

                    <label for="issueinput4"></label>
                    <div class="form-group">
                    <button type="button" id="filter" class="btn-shadow btn btn-lg  btn-primary mt-2">
                        <i class="icon-filter"></i> Filter Data
                    </button>
                    </div>
                </div>
            </div>
            </form>
          <div class="text-right">
          </div>
        </div>

        <div class="row">
            <div class="col-md-6 col-xl-4">
                <div class="card mb-3 widget-content bg-midnight-bloom">
                    <div class="widget-content-wrapper text-white">
                        <div class="widget-content-left">
                            <div class="widget-heading">Saldo Kas</div>
                            <div class="widget-subheading">Saldo Kas Masjid</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-white"><span id="saldo_kas" style="font-size: 22px;color: #FFF;">0</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card mb-3 widget-content bg-arielle-smile">
                    <div class="widget-content-wrapper text-white">
                        <div class="widget-content-left">
                            <div class="widget-heading">Pemasukan</div>
                            <div class="widget-subheading">Total Pemasukan</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-white"><span id="tot_in" style="font-size: 22px;color: #FFF;">0</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-4">
                <div class="card mb-3 widget-content bg-grow-early">
                    <div class="widget-content-wrapper text-white">
                        <div class="widget-content-left">
                            <div class="widget-heading">Pengeluaran</div>
                            <div class="widget-subheading">Total Pengeluaran</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-white"><span id="tot_out" style="font-size: 22px;color: #FFF;">0</span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-xl-none d-lg-block col-md-6 col-xl-4">
                <div class="card mb-3 widget-content bg-premium-dark">
                    <div class="widget-content-wrapper text-white">
                        <div class="widget-content-left">
                            <div class="widget-heading">Products Sold</div>
                            <div class="widget-subheading">Revenue streams</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-warning"><span>$14M</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-place-full">
            <table class="table table-bordered nowrap table-striped table-hover" style="width:100%" id="t_kategoriupdate">

                <thead class="thead-light">
                    <tr>
                        <th scope="col" class="text-center">No</th>
                        <th scope="col">Tgl</th>
                        <th scope="col">Jam</th>
                        <th scope="col">Keterangan</th>
                        <th scope="col">Pemasukan</th>
                        <th scope="col">Pengeluaran</th>
                        <th scope="col">Saldo</th>
                        </tr>
                </thead>
                <tbody id="view">
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Menampilkan Data -->
<script>
    $('document').ready(function(){
        getData();
        $("#filter").click(function() {
            getData();
        });



    });

    function getData(){
        var param = $("#filter");
        process1(param);
        var form = $('form')[0];
        var form_data = new FormData(form);
        $.ajax({
            type: 'POST',
            data: form_data,
            contentType: false,
            processData: false,
            cache: false,
            async: true,
            dataType : 'json',
            url: "{{route('report.get_data_kas')}}",
            success: function (data) {
                $("#view").html(data.table);
                $("#tot_in").html(data.tot_in);
                $("#tot_out").html(data.tot_out);
                $("#saldo_kas").html(data.saldo);
                process_done1(param, '<i class="icon-filter"></i> Filter');
            }
        });
    }
</script>
@endsection

