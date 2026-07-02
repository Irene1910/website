@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
.card-dashboard {
    background: #ffffff;
    border: 1px solid #f1f1f1;
    border-radius: 12px;
    transition: transform 0.2s ease;
}

.card-dashboard:hover {
    transform: translateY(-5px);
}

.icon-box {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.bg-soft-success {
    background: #e8f5e9;
    color: #2e7d32;
}

.bg-soft-primary {
    background: #e3f2fd;
    color: #1565c0;
}

.bg-soft-danger {
    background: #ffebee;
    color: #c62828;
}

.bg-soft-warning {
    background: #fff8e1;
    color: #f9a825;
}

.stat-label {
    color: #8898aa;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.stat-value {
    color: #32325d;
    font-size: 1.25rem;
    font-weight: 700;
}
</style>

<div class="container-fluid py-4">
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="p-3 bg-white rounded shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-soft-success me-3"><i class="fas fa-wallet"></i></div>
                        <div>
                            <div class="stat-label">Pendapatan Hari Ini</div>
                            <div class="stat-value">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="p-3 bg-white rounded shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-soft-primary me-3"><i class="fas fa-shopping-cart"></i></div>
                        <div>
                            <div class="stat-label">Total Penjualan</div>
                            <div class="stat-value">{{ $totalTransaksi }} Transaksi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="p-3 bg-white rounded shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-soft-danger me-3"><i class="fas fa-clock"></i></div>
                        <div>
                            <div class="stat-label">Belum Bayar</div>
                            <div class="stat-value">{{ $totalBelumBayar }} Transaksi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="p-3 bg-white rounded shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="icon-box bg-soft-warning me-3"><i class="fas fa-box-open"></i></div>
                        <div>
                            <div class="stat-label">Stok Terjual</div>
                            <div class="stat-value">{{ $totalStokTerjual }} Stok</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Grafik Pendapatan</h5>
                    <div style="height: 350px;">
                        <canvas id="pendapatanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Top 5 Menu</h5>
                    <p class="text-muted small mb-4">Penjualan tertinggi hari ini</p>

                    @forelse($topItems as $index => $item)
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 hover-light">
                        <div class="flex-shrink-0">
                            <span
                                class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">#{{ $index + 1 }}</span>
                        </div>
                        <div class="ms-3 flex-grow-1">
                            <h6 class="mb-0 fw-bold">{{ $item->nama_menu }}</h6>
                            <small class="text-muted">{{ $item->total_terjual }}x Terjual</small>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-light mb-3"></i>
                        <p class="text-muted">Belum ada data penjualan.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('pendapatanChart').getContext('2d');

    const chartLabels = @json($chartLabels);
    const chartData = @json($chartData);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels.map(date => {
                const d = new Date(date);
                return d.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'short'
                });
            }),
            datasets: [{
                label: 'Pendapatan',
                data: chartData,
                fill: true,
                borderColor: '#1565c0',
                backgroundColor: 'rgba(21, 101, 192, 0.05)',
                borderWidth: 3,
                tension: 0.4,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointBackgroundColor: '#1565c0'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    callbacks: {
                        label: function(context) {
                            return ' Pendapatan: Rp' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        borderDash: [5, 5],
                        color: '#f1f1f1'
                    },
                    ticks: {
                        callback: value => 'Rp' + value.toLocaleString('id-ID')
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
@endsection