@extends('layouts.app')
@section('content')
<h3>Poin Siswa</h3>
<a href="{{ route('poin.create') }}" class="btn btn-primary mb-3">Tambah Poin</a>

<table class="table table-bordered">
<tr>
    <th>Siswa</th>
    <th>Jenis</th>
    <th>Poin</th>
    <th>Tanggal</th>
</tr>
@foreach($data as $d)
<tr>
    <td>{{ $d->siswa->nama }}</td>
    <td>{{ ucfirst($d->jenis) }}</td>
    <td>{{ $d->poin }}</td>
    <td>{{ $d->tanggal }}</td>
</tr>
@endforeach
</table>
@endsection
