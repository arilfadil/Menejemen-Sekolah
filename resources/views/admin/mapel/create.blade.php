@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<h3>Tambah Mata Pelajaran</h3>

<form action="{{ route('mapel.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Kode Mapel</label>
        <input type="text" name="kode_mapel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nama Mapel</label>
        <input type="text" name="nama_mapel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Kelas</label>
        <select name="kelas_id" class="form-control" required>
            <option value="">-- Pilih --</option>
            @foreach($kelas as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Keterangan</label>
        <textarea name="keterangan" class="form-control"></textarea>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('mapel.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
