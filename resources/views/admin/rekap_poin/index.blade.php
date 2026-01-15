@extends('layouts.app')

@section('content')
<h3>Rekap Total Poin Siswa</h3>

<a href="{{ route('laporan.poin') }}" class="btn btn-danger mb-3">
    Cetak PDF
</a>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Total Poin</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->nis }}</td>
            <td>{{ $d->nama }}</td>
            <td>
                <span class="badge {{ $d->total_poin >= 0 ? 'bg-success' : 'bg-danger' }}">
                    {{ $d->total_poin }}
                </span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
