@extends('layouts.app')

@section('content')
<h3>Edit Jadwal Kelas</h3>

<a href="{{ route('jadwal.index') }}" class="btn btn-secondary mb-3">
    Kembali
</a>

<form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Kelas</label>
    <select name="kelas_id" class="form-control">
        @foreach($kelas as $k)
            <option value="{{ $k->id }}"
                {{ $jadwal->kelas_id == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kelas }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Hari</label>
    <select name="hari" class="form-control">
        @foreach($hari as $h)
            <option value="{{ $h }}"
                {{ $jadwal->hari == $h ? 'selected' : '' }}>
                {{ $h }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Jam Pelajaran</label>
    <select name="jam_pelajaran_id" class="form-control">
        @foreach($jam as $j)
            <option value="{{ $j->id }}"
                {{ $jadwal->jam_pelajaran_id == $j->id ? 'selected' : '' }}>
                Jam {{ $j->jam_ke }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Mata Pelajaran</label>
    <select name="mata_pelajaran_id" class="form-control">
        @foreach($mapel as $m)
            <option value="{{ $m->id }}"
                {{ $jadwal->mata_pelajaran_id == $m->id ? 'selected' : '' }}>
                {{ $m->nama_mapel }}
            </option>
        @endforeach
    </select>
</div>

<button class="btn btn-primary">Update</button>
</form>
@endsection
