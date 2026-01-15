@extends('layouts.app')

@section('content')
<h3>Ekspor Data</h3>

<div class="list-group">

    <a href="{{ route('export.siswa') }}" class="list-group-item list-group-item-action">
        📄 Ekspor Data Siswa
    </a>

    <a href="{{ route('export.kelas') }}" class="list-group-item list-group-item-action">
        📄 Ekspor Data Kelas
    </a>

    <a href="{{ route('export.poin') }}" class="list-group-item list-group-item-action">
        📄 Ekspor Data Poin Siswa
    </a>

</div>
@endsection
