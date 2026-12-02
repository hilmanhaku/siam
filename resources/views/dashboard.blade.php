@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3 class="page-title">Dashboard SIAM</h3>
<p>Selamat datang, {{ Auth::user()->name }}, di Sistem Informasi Administrasi Mahasiswa.</p>
<div class="row">
<div class="col-md-4 mb-3">
<div class="card text-white bg-primary">
<div class="card-body">
<h5>Data Mahasiswa</h5>
<h2>{{ $jumlahMahasiswa }}</h2>
</div>
</div>
</div>
<div class="col-md-4 mb-3">
<div class="card text-white bg-success">
<div class="card-body">
<h5>Program Studi</h5>
<h2>{{ $jumlahProgramStudi }}</h2>
</div>
</div>
</div>
</div>
<a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-primary">Lihat Data Mahasiswa</a>
@endsection