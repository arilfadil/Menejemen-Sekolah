@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Siswa</h3>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary">
        <i class="fa fa-plus"></i> Tambah Siswa
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-striped align-middle">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Foto</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>JK</th>
            <th>Status</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($siswa as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td class="text-center">
                @if($item->foto)
                    <img src="{{ Storage::url($item->foto) }}"
                        width="45"
                        height="45"
                        class="rounded-circle border"
                        style="object-fit:cover">
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>

            <td>{{ $item->nis }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->kelas->nama_kelas }}</td>
            <td>{{ $item->jenis_kelamin }}</td>
            <td>
                <span class="badge {{ $item->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($item->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('siswa.edit', $item->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('siswa.destroy', $item->id) }}" 
                      method="POST" 
                      class="d-inline"
                      onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="8" class="text-center text-muted">
                Data siswa belum tersedia
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection
