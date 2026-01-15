@extends('layouts.app')

@section('title', 'Tambah Absensi')

@section('content')
<h4 class="mb-3">Tambah Absensi</h4>

<a href="{{ route('absen.index') }}" class="btn btn-secondary mb-3">Kembali</a>

<form action="{{ route('absen.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Siswa</label>
    <select name="siswa_id" class="form-control" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach($siswa as $s)
            <option value="{{ $s->id }}">
                {{ $s->nama }} ({{ $s->kelas->nama_kelas }})
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Kelas</label>
    <select name="kelas_id" class="form-control" required>
        @foreach($kelas as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal"
           value="{{ date('Y-m-d') }}" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-control">
        <option value="hadir">Hadir</option>
        <option value="izin">Izin</option>
        <option value="sakit">Sakit</option>
        <option value="alpa">Alpa</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control"></textarea>
</div>

<button class="btn btn-primary">Simpan</button>
</form>
@endsection
