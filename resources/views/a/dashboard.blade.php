@extends('a.main')

@section('content')
<?php
$m=ltrim(date('m'), '0');
$month=date('m');
$year=date('Y');
?>
<script src="https://cdn.amcharts.com/lib/4/core.js"></script>
<script src="https://cdn.amcharts.com/lib/4/charts.js"></script>
<script src="https://cdn.amcharts.com/lib/4/themes/animated.js"></script>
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
{{-- Total Admin --}}
{{-- Total Anggota --}}
{{-- Total Pengurus --}}
{{-- Total Notifikasi --}}

<div class="row mb-2 pt-4">
    <div class="col-md-3">
        <div class="card mb-3 widget-content bg-red-smile widget-content-new">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$menunggu}}</div>
                    <div class="widget-subheading">Laporan Kejadian</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card mb-3 widget-content bg-red-smile widget-content-new">
            <i class="fa fa-users" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$tot_operator}}</div>
                    <div class="widget-subheading">Operator</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card mb-3 widget-content bg-red-smile widget-content-new">
            <i class="fa fa-th-list" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$tot_kecamatan}}</div>
                    <div class="widget-subheading">Kecamatan</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card mb-3 widget-content bg-red-smile widget-content-new">
            <i class="fa fa-list" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$tot_desa}}</div>
                    <div class="widget-subheading">Desa</div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row hide">
    <div class="col-lg-12 col-md-12">
        <div class="widget-card">
            <div class="col-lg-12 col-md-12 pl-0 pr-0 mb-0">
                <form class="form ml-1 mr-1" id="form-filter" class="form-vertical" style="">
                {{ csrf_field() }}
                <div class="form-body">
                <div class="form-group row">
                    <label for="year" class="col-md-2 col-form-label">Tahun</label>
                    <div class="col-md-2">
                        <select class="form-control" name="tahun" id="tahun">
                            <option value="{{date('Y')}}">{{date('Y')}}</option>
                        </select>
                    </div>
                    <div class="ccol-sm-2 pl-3 pt-3 pt-md-0 pt-lg-0">
                        <button type="button" name="filter" id="filter" class="btn btn-info btn-md"><i
                                class="fa fa-check"></i> Filter</button>
                        <button type="button" name="print" id="print" class="btn btn-danger btn-md"><i
                                class="fa fa-print"></i> Print</button>
                    </div>
                </div>
                </div>
                </div>
                </form>
            </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card" id="barChart" style="width: 100%;height: 400px;"></div>
    </div>
    <div class="col-md-12">
        <div class="card p-4" id="pieChart" style="width: 100%;height: 400px;"></div>
    </div>
</div>

<script>

$('document').ready(function(){
    get_data();

    $("#filter").click(function() {
        get_data();
    });

    function get_data(){
            var param = $("#filter");
            var form = $('#form-filter')[0];
            var form_data = new FormData(form);
            $.ajax({
                type    : 'POST',
                data    : form_data,
                contentType : false,
                processData : false,
                cache: false,
                async:true,
                url     : "{{route('grafik.admin.dashboard')}}",
                dataType: 'json',
                beforeSend: function() {
                    process1(param);
                },
                success : function(data) {
                    barChart(data);
                    pieChart(data);
                    // process_done1(param,'<i class="icon-check"></i> Filter');
                }
            });
    }

});

function barChart(resp){

    am4core.ready(function() {

    // Themes begin
    am4core.useTheme(am4themes_animated);
    // Themes end



    var chart = am4core.create('barChart', am4charts.XYChart)
    chart.colors.step = 2;

    let title = chart.titles.create();
    title.text = "Total Kejadian Bencana Per Bulan Pada Tahun {{date('Y')}}";
    title.fontSize = 14;
    title.marginBottom = 30;

    chart.legend = new am4charts.Legend()
    chart.legend.position = 'top'
    chart.legend.paddingBottom = 20
    chart.legend.labels.template.maxWidth = 95

    var xAxis = chart.xAxes.push(new am4charts.CategoryAxis())
    xAxis.dataFields.category = 'category'
    xAxis.renderer.cellStartLocation = 0.1
    xAxis.renderer.cellEndLocation = 0.9
    xAxis.renderer.grid.template.location = 0;

    var yAxis = chart.yAxes.push(new am4charts.ValueAxis());
    yAxis.min = 0;

    function createSeries(value, name) {
        var series = chart.series.push(new am4charts.ColumnSeries())
        series.dataFields.valueY = value
        series.dataFields.categoryX = 'category'
        series.name = name

        series.events.on("hidden", arrangeColumns);
        series.events.on("shown", arrangeColumns);

        var bullet = series.bullets.push(new am4charts.LabelBullet())
        bullet.interactionsEnabled = false
        bullet.dy = 30;
        bullet.label.text = '{valueY}'
        bullet.label.fill = am4core.color('#ffffff')

        return series;
    }

    chart.data = resp.bar;

    Object.keys(resp.jenis_bencana).forEach(key => {
        var series = createSeries(key, resp.jenis_bencana[key]);
        series.columns.template.tooltipText = "{name} : {valueY}";
    });
    // @foreach ($jenis_bencana as $jb )
    // var series{{$jb->id}} =createSeries('{{$jb->id}}', '{{$jb->jenis_bencana}}');
    // series{{$jb->id}}.columns.template.tooltipText = "{name}:{valueY}";
    // @endforeach

    function arrangeColumns() {

        var series = chart.series.getIndex(0);

        var w = 1 - xAxis.renderer.cellStartLocation - (1 - xAxis.renderer.cellEndLocation);
        if (series.dataItems.length > 1) {
            var x0 = xAxis.getX(series.dataItems.getIndex(0), "categoryX");
            var x1 = xAxis.getX(series.dataItems.getIndex(1), "categoryX");
            var delta = ((x1 - x0) / chart.series.length) * w;
            if (am4core.isNumber(delta)) {
                var middle = chart.series.length / 2;

                var newIndex = 0;
                chart.series.each(function(series) {
                    if (!series.isHidden && !series.isHiding) {
                        series.dummyData = newIndex;
                        newIndex++;
                    }
                    else {
                        series.dummyData = chart.series.indexOf(series);
                    }
                })
                var visibleCount = newIndex;
                var newMiddle = visibleCount / 2;

                chart.series.each(function(series) {
                    var trueIndex = chart.series.indexOf(series);
                    var newIndex = series.dummyData;

                    var dx = (newIndex - trueIndex + middle - newMiddle) * delta

                    series.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                    series.bulletsContainer.animate({ property: "dx", to: dx }, series.interpolationDuration, series.interpolationEasing);
                })
            }
        }
    }

    });
}

function pieChart(resp){
    am4core.ready(function() {

    // Themes begin
    am4core.useTheme(am4themes_animated);
    // Themes end

    // Create chart instance
    var chart = am4core.create("pieChart", am4charts.PieChart);

    let title = chart.titles.create();
    title.text = "Perbandingan Kejadian Bencana Pada Tahun {{date('Y')}}";
    title.fontSize = 14;
    title.marginBottom = 30;
    // Add data
    chart.data = resp.pie;

    // Add and configure Series
    var pieSeries = chart.series.push(new am4charts.PieSeries());
    pieSeries.dataFields.value = "total";
    pieSeries.dataFields.category = "jenis_bencana";
    pieSeries.slices.template.stroke = am4core.color("#fff");
    pieSeries.slices.template.strokeOpacity = 1;
    pieSeries.labels.template.disabled = true;

    // This creates initial animation
    pieSeries.hiddenState.properties.opacity = 1;
    pieSeries.hiddenState.properties.endAngle = -90;
    pieSeries.hiddenState.properties.startAngle = -90;

    chart.hiddenState.properties.radius = am4core.percent(0);

    chart.legend = new am4charts.Legend();


    });
}
 // end am4core.ready()
</script>


@endsection

