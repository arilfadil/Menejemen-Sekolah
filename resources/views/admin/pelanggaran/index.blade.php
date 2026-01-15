@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Data Pelanggaran</h4>
        <a href="{{ route('pelanggaran.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Pelanggaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-hover">
        <thead class="table-light">
            <tr>
                <th width="50">No</th>
                <th>Nama Pelanggaran</th>
                <th width="120">Poin</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pelanggaran as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_pelanggaran }}</td>
                <td>{{ $item->poin }}</td>
                <td>
                    <a href="{{ route('pelanggaran.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('pelanggaran.destroy', $item->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin hapus data ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Data pelanggaran belum tersedia
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection
