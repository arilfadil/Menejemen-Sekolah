@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<h3>Edit Mata Pelajaran</h3>

<form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Kode Mapel</label>
        <input type="text" name="kode_mapel" class="form-control" value="{{ $mapel->kode_mapel }}" required>
    </div>

    <div class="mb-3">
        <label>Nama Mapel</label>
        <input type="text" name="nama_mapel" class="form-control" value="{{ $mapel->nama_mapel }}" required>
    </div>

    <div class="mb-3">
        <label>Kelas</label>
        <select name="kelas_id" class="form-control">
            @foreach($kelas as $k)
                <option value="{{ $k->id }}" {{ $mapel->kelas_id == $k->id ? 'selected' : '' }}>
                    {{ $k->nama_kelas }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control">{{ $mapel->keterangan }}</textarea>
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
