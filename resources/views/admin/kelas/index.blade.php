@extends('layouts.app')

@section('content')
<h3>Data Kelas</h3>
<a href="{{ route('kelas.create') }}" class="btn btn-primary mb-3">Tambah Kelas</a>

<table class="table table-bordered">
    <tr>
        <th>No</th>
        <th>Nama Kelas</th>
        <th>Wali Kelas</th>
        <th>Aksi</th>
    </tr>
    @foreach($kelas as $k)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $k->nama_kelas }}</td>
        <td>{{ $k->wali_kelas }}</td>
        <td>
            <a href="{{ route('kelas.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('kelas.destroy', $k->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" 
                        onclick="return confirm('Yakin ingin menghapus kelas ini?')">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
