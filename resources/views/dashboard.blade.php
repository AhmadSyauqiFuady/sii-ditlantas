@extends('adminlte::page')

@section('title', 'Dashboard')

@section('plugins.Chartjs', true)

@section('content_header')
<div class="d-flex justify-content-between">
    <div>
        <h2><b>SISTEM INFORMASI INTERNAL DITLANTAS</b></h2>
        <small>Polda Sulawesi Tengah</small>
    </div>

    <span class="badge badge-primary p-2">
        {{ date('d F Y') }}
    </span>
</div>
@stop

@section('content')

<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $totalOps }}</h3>
                <p>DATA OPS</p>
            </div>
            <div class="icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalGakkum }}</h3>
                <p>DATA GAKKUM</p>
            </div>
            <div class="icon">
                <i class="fas fa-gavel"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalRegident }}</h3>
                <p>REGIDENT</p>
            </div>
            <div class="icon">
                <i class="fas fa-id-card"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalUser }}</h3>
                <p>PENGGUNA</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

</div>

<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title">Informasi Sistem</h3>
    </div>

    <div class="card-body">

        <h4>Selamat Datang, <b>{{ Auth::user()->name }}</b></h4>

        <p>
            Sistem Informasi Internal Direktorat Lalu Lintas
            Polda Sulawesi Tengah digunakan untuk mengelola
            data OPS, GAKKUM dan REGIDENT secara terintegrasi.
        </p>

        <div class="row mt-3">

            <div class="col-md-4">
                <a href="{{ route('ops.index') }}" class="btn btn-primary btn-block">
                    <i class="fas fa-clipboard-list"></i>
                    Modul OPS
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('gakkum.index') }}" class="btn btn-success btn-block">
                    <i class="fas fa-gavel"></i>
                    Modul GAKKUM
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('regident.index') }}" class="btn btn-warning btn-block">
                    <i class="fas fa-id-card"></i>
                    Modul REGIDENT
                </a>
            </div>

        </div>

    </div>
</div>

<div class="card">
    <div class="card-header bg-info">
        <h3 class="card-title">Statistik Data</h3>
    </div>

    <div class="card-body">
        <canvas id="myChart" height="100"></canvas>
    </div>
</div>

@stop

@section('js')

<script>

const ctx=document.getElementById('myChart');

new Chart(ctx,{
    type:'bar',
    data:{
        labels:['OPS','GAKKUM','REGIDENT'],
        datasets:[{
            label:'Jumlah Data',
            data:[
                {{ $totalOps }},
                {{ $totalGakkum }},
                {{ $totalRegident }}
            ]
        }]
    }
});

</script>

@stop