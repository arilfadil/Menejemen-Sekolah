@extends('layouts.app')

@section('content')
<h3>Data Jam Pelajaran</h3>

<a href="{{ route('jam.create') }}" class="btn btn-primary mb-3">
    Tambah Jam
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Jam Ke</th>
            <th>Waktu</th>
            <th>Keterangan</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jam as $j)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $j->jam_ke }}</td>
            <td>{{ $j->waktu_mulai }} - {{ $j->waktu_selesai }}</td>
            <td>{{ $j->keterangan ?? '-' }}</td>
            <td>
                <a href="{{ route('jam.edit', $j->id) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('jam.destroy', $j->id) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus data?')"
                            class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
