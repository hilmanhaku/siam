@extends('layouts.app')

@section('title', isset($mahasiswa) ? 'Edit Mahasiswa' : 'Tambah Mahasiswa')

@section('content')
<h3 class="page-title">{{ isset($mahasiswa) ? 'Form Edit Mahasiswa' : 'Form Tambah Mahasiswa' }}</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <p class="mb-1">Periksa kembali data yang dimasukkan:</p>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-body">
        <form id="formMahasiswa" action="{{ isset($mahasiswa) ? route('mahasiswa.update', $mahasiswa) : route('mahasiswa.store') }}" method="POST">
            @csrf
            @isset($mahasiswa)
                @method('PUT')
            @endisset

            <div class="mb-3">
                <label class="form-label" for="nim">NIM</label>
                <input type="text" id="nim" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim ?? '') }}" maxlength="20" required>
                @error('nim')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="nama">Nama Mahasiswa</label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama ?? '') }}" maxlength="100" required>
                @error('nama')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Pratinjau Nama:</label>
                <strong id="previewNama">{{ old('nama', $mahasiswa->nama ?? '-') }}</strong>
            </div>

            <div class="mb-3">
                <label class="form-label" for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                    <option value="">Pilih jenis kelamin</option>
                    <option value="Laki-laki" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') === 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('jenis_kelamin', $mahasiswa->jenis_kelamin ?? '') === 'Perempuan')>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="program_studi">Program Studi</label>
                <select id="program_studi" name="program_studi_id" class="form-select" required>
                    <option value="">Pilih Program Studi</option>
                    @foreach ($programStudi as $prodi)
                        <option value="{{ $prodi->id }}" @selected((string) old('program_studi_id', $mahasiswa->program_studi_id ?? '') === (string) $prodi->id)>
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
                @error('program_studi_id')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $mahasiswa->email ?? '') }}" maxlength="100" required>
                @error('email')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" class="form-control" rows="3" required>{{ old('alamat', $mahasiswa->alamat ?? '') }}</textarea>
                @error('alamat')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">{{ isset($mahasiswa) ? 'Perbarui' : 'Simpan' }}</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
