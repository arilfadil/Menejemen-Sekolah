@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">Tambah Pelanggaran</h4>

    <a href="{{ route('pelanggaran.index') }}" class="btn btn-secondary mb-3">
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

    <form action="{{ route('pelanggaran.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Pelanggaran</label>
            <input type="text" name="nama_pelanggaran"
                   class="form-control"
                   value="{{ old('nama_pelanggaran') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Poin</label>
            <input type="number" name="poin"
                   class="form-control"
                   value="{{ old('poin') }}"
                   required>
        </div>

        <button class="btn btn-primary">
            Simpan
        </button>
    </form>

</div>
@endsection
