@extends('layouts.app')

@section('content')
<h3>Jadwal Kelas</h3>

<a href="{{ route('jadwal.create') }}" class="btn btn-primary mb-3">
    Tambah Jadwal
</a>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Kelas</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Mata Pelajaran</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($jadwal as $j)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $j->kelas->nama_kelas }}</td>
            <td>{{ $j->hari }}</td>
            <td>
                Jam {{ $j->jamPelajaran->jam_ke }}
                ({{ $j->jamPelajaran->waktu_mulai }} - {{ $j->jamPelajaran->waktu_selesai }})
            </td>
            <td>{{ $j->mataPelajaran->nama_mapel }}</td>
            <td>
                <a href="{{ route('jadwal.edit', $j->id) }}"
                   class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('jadwal.destroy', $j->id) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus jadwal?')"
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
