@extends('u.main')

@section('content')
<?php
$m=ltrim(date('m'), '0');
$month=date('m');
$year=date('Y');
$id_anggota=Session::get('id');
?>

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

<div class="row mb-2 pt-4">
    <div class="col-md-3">
        <a href="{{route('bencana.main')}}" class="card mb-3 widget-content bg-heavy-rain  text-dark widget-content-new">
            <i class="fa fa-folder-open" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-danger">
                <div class="widget-content-left">
                    <div class="widget-heading text-danger" style="color: #d92550 !important;">{{$belum_dikirim}}</div>
                    <div class="widget-subheading text-danger">Belum Dikirim</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{route('bencana.main')}}" class="card mb-3 widget-content bg-sunny-morning widget-content-new">
            <i class="fa fa-info-circle" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$menunggu}}</div>
                    <div class="widget-subheading">Menunggu</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{route('bencana.main')}}" class="card mb-3 widget-content bg-red-smile widget-content-new">
            <i class="fa fa-times-circle" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$ditolak}}</div>
                    <div class="widget-subheading">Ditolak</div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="{{route('bencana.main')}}" class="card mb-3 widget-content bg-night-sky widget-content-new">
            <i class="fa fa-check-square" aria-hidden="true"></i>
            <div class="widget-content-wrapper text-white">
                <div class="widget-content-left">
                    <div class="widget-heading">{{$diproses}}</div>
                    <div class="widget-subheading">Diproses</div>
                </div>
            </div>
        </a>
    </div>
</div>


@endsection

