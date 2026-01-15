@extends('layouts.app')

@section('content')
<h3 class="mb-4">Dashboard </h3>

{{-- CARD STATISTIK --}}
<div class="row mb-4">

    <div class="col-md-4">
        <div class="card bg-primary text-white shadow">
            <div class="card-body text-center">
                <h6>Total Siswa</h6>
                <h2>{{ $totalSiswa }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-success text-white shadow">
            <div class="card-body text-center">
                <h6>Total Kelas</h6>
                <h2>{{ $totalKelas }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-warning text-white shadow">
            <div class="card-body text-center">
                <h6>Riwayat Poin</h6>
                <h2>{{ $totalPoin }}</h2>
            </div>
        </div>
    </div>

</div>

{{-- CHART --}}
<div class="row">

    {{-- BAR CHART --}}
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header">
                <strong>Top 5 Siswa Berdasarkan Poin</strong>
            </div>
            <div class="card-body">
                <canvas id="barChart"></canvas>
            </div>
        </div>
    </div>

    {{-- PIE CHART --}}
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header">
                <strong>Perbandingan Poin</strong>
            </div>
            <div class="card-body">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // DATA DARI CONTROLLER
    const siswaLabels = @json($topSiswa->pluck('nama'));
    const siswaPoin   = @json($topSiswa->pluck('total'));

    // BAR CHART
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: siswaLabels,
            datasets: [{
                label: 'Total Poin',
                data: siswaPoin,
                backgroundColor: '#0d6efd'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // PIE CHART
    new Chart(document.getElementById('pieChart'), {
        type: 'pie',
        data: {
            labels: ['Prestasi', 'Pelanggaran'],
            datasets: [{
                data: [{{ $prestasi }}, {{ $pelanggaran }}],
                backgroundColor: ['#198754', '#dc3545']
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
@endsection
