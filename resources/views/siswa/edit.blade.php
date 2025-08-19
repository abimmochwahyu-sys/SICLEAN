@extends('layout.sourcelayout')
@section('title', 'Edit Siswa')
@section('content')

<h2>Edit Data Siswa</h2>

<form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="{{ $siswa->nama }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kelas</label>
        <input type="text" name="kelas" value="{{ $siswa->kelas }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
</form>

@endsection
