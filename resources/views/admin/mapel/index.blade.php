@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Data Mata Pelajaran</h3>
    <a href="{{ route('mapel.create') }}" class="btn btn-primary">Tambah</a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama Mapel</th>
            <th>Kelas</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mapel as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->kode_mapel }}</td>
            <td>{{ $item->nama_mapel }}</td>
            <td>{{ $item->kelas->nama_kelas }}</td>
            <td>
                <a href="{{ route('mapel.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('mapel.destroy', $item->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Hapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Data kosong</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
