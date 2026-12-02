@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<h3 class="page-title">Data Mahasiswa</h3>
<p>Halaman ini digunakan untuk mengelola data
mahasiswa.</p>

<a href="/mahasiswa/tambah" class="btn btn-primary mb-
3">

+ Tambah Mahasiswa
</a>
<div class="card">
<div class="card-body">

<table class="table table-bordered table-
striped">

<thead class="table-primary">
<tr>
<th>No</th>
<th>NIM</th>
<th>Nama Mahasiswa</th>
<th>Program Studi</th>

</tr>
</thead>
<tbody>
<tr>
<td colspan="4" class="text-center">
Belum ada data mahasiswa.
</td>
</tr>
</tbody>
</table>
</div>
</div>
@endsection