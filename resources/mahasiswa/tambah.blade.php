@extends('layouts.app')
@section('title', 'Tambah Mahasiswa')
@section('content')
<h3 class="page-title">Form Tambah Mahasiswa</h3>
<div class="card">
<div class="card-body">
<form id="formMahasiswa">

<div class="mb-3">
<label class="form-label">NIM</label>

<input type="text" name="nim" class="form-
control"

placeholder="Masukkan NIM">
</div>
<div class="mb-3">
<label class="form-label">Nama
Mahasiswa</label>
<input type="text" id="nama" name="nama"
class="form-control"

placeholder="Masukkan nama

mahasiswa">
</div>
<div class="mb-3">
<label class="form-label">Pratinjau
Nama:</label>
<strong id="previewNama">-</strong>
</div>
<div class="mb-3">
<label class="form-label">Jenis
Kelamin</label>

<select name="jenis_kelamin" class="form-
select">

<option value="">Pilih jenis
kelamin</option>

<option value="Laki-laki">Laki-
laki</option>

<option
value="Perempuan">Perempuan</option>
</select>
</div>
<div class="mb-3">
<label class="form-label">Program
Studi</label>
<select id="program_studi"
name="program_studi"
class="form-select">
<option value="">Pilih Program Studi</option>
</select>
</div>
<div class="mb-3">
<label class="form-label">Email</label>
<input type="email" name="email"
class="form-control"
placeholder="Masukkan email">
</div>
<div class="mb-3">
<label class="form-label">Alamat</label>

<textarea name="alamat" class="form-
control" rows="3"

placeholder="Masukkan
alamat"></textarea>
</div>

<button type="submit" class="btn btn-
primary">Simpan</button>

<a href="/mahasiswa" class="btn btn-
secondary">Kembali</a>

</form>
</div>
</div>
@endsection
PHP – routes/web.php
<?php
use Illuminate\Support\Facades\Route;
// Halaman Dashboard
Route::get('/', function () {
return view('dashboard');
});
// Halaman Data Mahasiswa
Route::get('/mahasiswa', function () {
return view('mahasiswa.index');
});
// Halaman Form Tambah Mahasiswa
Route::get('/mahasiswa/tambah', function () {
return view('mahasiswa.tambah');
});