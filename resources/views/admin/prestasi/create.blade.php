@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">Tambah Prestasi</h4>

    <a href="{{ route('prestasi.index') }}" class="btn btn-secondary mb-3">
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

    <form action="{{ route('prestasi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Prestasi</label>
            <input type="text" name="nama_prestasi"
                   class="form-control"
                   value="{{ old('nama_prestasi') }}"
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
