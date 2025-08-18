@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #ffffffff; /* abu terang lembut */
    }

    .section-title {
        font-size: 24px;
        font-weight: 700;
        color: #111827;
    }

    .metric-card {
        background: #e0f2fe; /* biru pastel */
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.04);
        padding: 24px;
        transition: transform 0.2s ease;
        height: 100%;
        border: 1px solid #bae6fd; /* sedikit border */
    }

    .metric-card:hover {
        transform: translateY(-3px);
    }

    .metric-title {
        font-size: 13px;
        text-transform: uppercase;
        color: #0369a1;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .metric-value {
        font-size: 32px;
        font-weight: 700;
        color: #0c4a6e;
    }

    .metric-desc {
        font-size: 14px;
        color: #475569;
    }

    .chart-card {
        background-color: #ffffff;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.03);
        padding: 24px;
        margin-bottom: 24px;
        border: 1px solid #e5e7eb;
    }

    .chart-header {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 16px;
    }
</style>


<div class="container-fluid px-4 mt-4">
    <h2 class="section-title mb-4">📊 Dashboard Stock Opname</h2>

    <!-- Metrics -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-title">Total Barang</div>
                <div class="metric-value">{{ $totalBarang }}</div>
                <div class="metric-desc">Barang yang terdaftar</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-title">Total Pengguna</div>
                <div class="metric-value">{{ $totalUser }}</div>
                <div class="metric-desc">User aktif dalam sistem</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-card">
                <div class="metric-title">Total Batch</div>
                <div class="metric-value">{{ $totalBatch }}</div>
                <div class="metric-desc">Sesi stock opname terekam</div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <div class="col-lg-12">
            <div class="chart-card">
                <div class="chart-header">📈 Grafik Stock Opname & Batch</div>
                <canvas id="opnameChart" height="60"></canvas>
            </div>
        </div>

        <div class="col-lg-12">
            <div class="chart-card">
                <div class="chart-header">📦 Grafik Barang per Kategori</div>
                <canvas id="kategoriChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('opnameChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($labels),
            datasets: [
                {
                    label: 'Jumlah Opname',
                    data: @json($data),
                    backgroundColor: '#3b82f6',
                    borderRadius: 6,
                    barThickness: 12,
                },
                {
                    label: 'Jumlah Batch',
                    data: @json($batchData),
                    backgroundColor: '#f59e0b',
                    borderRadius: 6,
                    barThickness: 12,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 13 } } },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    const ctxKategori = document.getElementById('kategoriChart').getContext('2d');
    new Chart(ctxKategori, {
        type: 'bar',
        data: {
            labels: @json($kategoriLabels),
            datasets: [{
                label: 'Barang per Kategori',
                data: @json($kategoriData),
                backgroundColor: '#8b5cf6',
                borderRadius: 6,
                barThickness: 20
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { font: { size: 13 } } },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 }
                }
            }
        }
    });
</script>
@endpush
