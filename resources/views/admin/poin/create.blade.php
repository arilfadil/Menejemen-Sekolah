@extends('layouts.app')

@section('content')
<h3>Tambah Poin Siswa</h3>

<a href="{{ route('poin.index') }}" class="btn btn-secondary mb-3">
    Kembali
</a>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('poin.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Siswa</label>
    <select name="siswa_id" class="form-control" required>
        <option value="">-- Pilih Siswa --</option>
        @foreach($siswa as $s)
            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->nis }})</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Jenis Poin</label>
    <select name="jenis" id="jenis" class="form-control" required>
        <option value="">-- Pilih Jenis --</option>
        <option value="prestasi">Prestasi</option>
        <option value="pelanggaran">Pelanggaran</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Prestasi / Pelanggaran</label>
    <select name="referensi_id" id="referensi" class="form-control" required>
        <option value="">-- Pilih --</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Poin</label>
    <input type="number" name="poin" class="form-control" required>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control"
           value="{{ date('Y-m-d') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control"></textarea>
</div>

<button class="btn btn-primary">
    Simpan
</button>

</form>

{{-- SCRIPT DINAMIS --}}
<script>
    const jenisSelect = document.getElementById('jenis');
    const referensiSelect = document.getElementById('referensi');

    const prestasi = @json($prestasi);
    const pelanggaran = @json($pelanggaran);

    jenisSelect.addEventListener('change', function () {
        referensiSelect.innerHTML = '<option value="">-- Pilih --</option>';

        let data = this.value === 'prestasi' ? prestasi : pelanggaran;

        data.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.text  = item.nama_prestasi ?? item.nama_pelanggaran;
            referensiSelect.appendChild(option);
        });
    });
</script>
@endsection
