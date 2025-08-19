@extends('layout.sourcelayout')
@section('title','data siswa')
@section('content')
<div style="text-align: center;">
    <h1>DATA SISWA</h1>
</div>
<div class="card">
    <div class="card-body">
        <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">+ Tambah Siswa</a>

        <table class="table table-striped">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>AKSI</th>
            
        </tr>
        @foreach ($siswas as $siswa)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $siswa->nama }}</td>
            <td>{{ $siswa->kelas }}</td>
            <td>
    <!-- Tombol Edit -->
    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">
        Edit
    </a>

    <!-- Tombol Hapus -->
    <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin mau hapus siswa ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">
            Hapus
        </button>
    </form>
</td>

  
        </tr>
        @endforeach
    </table>
    </div>
</div>


@endsection()
