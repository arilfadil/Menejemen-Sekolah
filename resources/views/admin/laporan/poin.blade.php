<!DOCTYPE html>
<html>
<head>
    <title>Laporan Poin Siswa</title>
    <style>
        body { font-family: sans-serif; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #000; padding:6px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3 align="center">LAPORAN TOTAL POIN SISWA</h3>

<table>
    <tr>
        <th>No</th>
        <th>NIS</th>
        <th>Nama</th>
        <th>Total Poin</th>
    </tr>
    @foreach($data as $d)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $d->nis }}</td>
        <td>{{ $d->nama }}</td>
        <td>{{ $d->total_poin }}</td>
    </tr>
    @endforeach
</table>

</body>
</html>
