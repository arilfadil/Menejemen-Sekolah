@extends('layouts.app')

@section('content')
<h3>Tambah Kelas</h3>

<a href="{{ route('kelas.index') }}" class="btn btn-secondary mb-3">
    Kembali
</a>

<form action="{{ route('kelas.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Kelas</label>
        <input type="text"
               name="nama_kelas"
               class="form-control @error('nama_kelas') is-invalid @enderror"
               value="{{ old('nama_kelas') }}"
               placeholder="Contoh: X RPL 1"
               required>

        @error('nama_kelas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Wali Kelas</label>
        <input type="text"
               name="wali_kelas"
               class="form-control @error('wali_kelas') is-invalid @enderror"
               value="{{ old('wali_kelas') }}"
               placeholder="Nama wali kelas"
               required>

        @error('wali_kelas')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">
        Simpan
    </button>
</form>
@endsection
