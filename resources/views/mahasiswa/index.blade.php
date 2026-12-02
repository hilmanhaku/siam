@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
<h3 class="page-title">Data Mahasiswa</h3>
<p>Halaman ini digunakan untuk mengelola data mahasiswa.</p>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
    + Tambah Mahasiswa
</a>

<div class="card">
    <div class="card-body">
        <form action="{{ route('mahasiswa.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-md-5">
                <label for="search" class="form-label">Cari NIM atau Nama</label>
                <input type="search" id="search" name="search" class="form-control"
                    value="{{ $search }}" placeholder="Masukkan NIM atau nama">
            </div>
            <div class="col-md-5">
                <label for="program_studi_id" class="form-label">Program Studi</label>
                <select id="program_studi_id" name="program_studi_id" class="form-select">
                    <option value="">Semua Program Studi</option>
                    @foreach ($programStudi as $prodi)
                        <option value="{{ $prodi->id }}" @selected((string) $programStudiId === (string) $prodi->id)>
                            {{ $prodi->nama_prodi }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">Cari / Filter</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Nama Mahasiswa</th>
                    <th scope="col">Jenis Kelamin</th>
                    <th scope="col">Program Studi</th>
                    <th scope="col">Email</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mahasiswa as $item)
                    <tr>
                        <td>{{ $mahasiswa->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nim }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->programStudi->nama_prodi }}</td>
                        <td>{{ $item->email }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('mahasiswa.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $item) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data mahasiswa yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        {{ $mahasiswa->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
