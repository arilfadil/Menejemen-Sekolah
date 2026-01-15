@extends('layouts.app')

@section('content')
<h3>Tambah Jam Pelajaran</h3>

<a href="{{ route('jam.index') }}" class="btn btn-secondary mb-3">
    Kembali
</a>

<form action="{{ route('jam.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Jam Ke</label>
    <input type="number" name="jam_ke" class="form-control" required>
</div>

<div class="mb-3">
    <label>Waktu Mulai</label>
    <input type="time" name="waktu_mulai" class="form-control" required>
</div>

<div class="mb-3">
    <label>Waktu Selesai</label>
    <input type="time" name="waktu_selesai" class="form-control" required>
</div>

<div class="mb-3">
    <label>Keterangan</label>
    <input type="text" name="keterangan" class="form-control">
</div>

<button class="btn btn-primary">Simpan</button>
</form>
@endsection
