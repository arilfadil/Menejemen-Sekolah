@extends('layouts.app')

@section('title', 'Absensi Siswa')

@section('content')
<h4 class="mb-3">Data Absensi</h4>

<a href="{{ route('absen.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Absensi
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-hover">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Siswa</th>
            <th>Kelas</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absen as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $a->tanggal }}</td>
            <td>{{ $a->siswa->nama }}</td>
            <td>{{ $a->kelas->nama_kelas }}</td>
            <td>
                <span class="badge bg-{{ $a->status == 'hadir' ? 'success' : 'danger' }}">
                    {{ ucfirst($a->status) }}
                </span>
            </td>
            <td>{{ $a->keterangan ?? '-' }}</td>
            <td>
                <form action="{{ route('absen.destroy', $a->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Hapus data?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
