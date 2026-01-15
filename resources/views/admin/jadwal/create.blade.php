@extends('layouts.app')

@section('content')
<h3>Tambah Jadwal Kelas</h3>

<a href="{{ route('jadwal.index') }}" class="btn btn-secondary mb-3">
    Kembali
</a>

<form action="{{ route('jadwal.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Kelas</label>
    <select name="kelas_id" class="form-control">
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Hari</label>
    <select name="hari" class="form-control">
        @foreach($hari as $h)
            <option value="{{ $h }}">{{ $h }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Jam Pelajaran</label>
    <select name="jam_pelajaran_id" class="form-control">
        @foreach($jam as $j)
            <option value="{{ $j->id }}">
                Jam {{ $j->jam_ke }} ({{ $j->waktu_mulai }} - {{ $j->waktu_selesai }})
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Mata Pelajaran</label>
    <select name="mata_pelajaran_id" class="form-control">
        @foreach($mapel as $m)
            <option value="{{ $m->id }}">{{ $m->nama_mapel }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">Simpan</button>
</form>
@endsection
