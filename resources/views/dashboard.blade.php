@extends('layouts.app')

@section('title', 'Dashboard - Mofu Cafe')
@section('page-title', 'Dashboard')


@section('content')

<style>
     /* KPI CARD */
    .card.kpi-card {
        border-radius: 16px;
        background-color: #ffffff !important;
        transition: all 0.3s ease;
    }

    .card.kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
        background: linear-gradient(135deg, #b87352, #d18863) !important;
    }

    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    /* Text & icon berubah putih saat hover */
    .card.kpi-card:hover .card-title,
    .card.kpi-card:hover .card-subtitle {
        color: #ffffff !important;
    }

    /* Content card */
    .content-card {
        border-radius: 20px;
        border: none;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    }


    /* Grafik */
    .chart-container {
        position: relative;
        height: 280px;
        max-height: 280px;
    }

    /* List Aktivitas */
    .list-group-item {
        border: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 12px 0;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .fw-semibold {
        color: #1e293b;
    }

    .badge {
        font-size: 0.9rem;
        padding: 0.5em 0.8em;
    }

    /* Warna badge lembut */
    .bg-success-subtle {
        background-color: #d1fae5 !important;
    }

    .text-success-emphasis {
        color: #065f46 !important;
    }

    /* Responsif */
    @media (max-width: 768px) {
        .icon-circle {
            width: 45px;
            height: 45px;
            font-size: 20px;
        }
    }

    .activity-card {
    border: none;
    border-radius: 20px;
    margin-top: 24px;
    padding-top: 0;
    background-color: #fff;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
}

.activity-amount {
    background-color: #f3f4f6;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
}  
</style>

{{-- Header Sambutan --}}
<div class="content-card">
<div class="content-header">
    <h5 class="fw-bold">Selamat Datang, {{ Auth::user()->name }}! 👋</h5>
    <p class="text-muted">Berikut adalah ringkasan aktivitas di Mofu Cafe hari ini.</p>
</div>

{{-- Ganti bagian KPI Cards di dashboard kamu dengan ini --}}
<div class="row">
    {{-- Pendapatan --}}
    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('transactions.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-success text-white">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Pendapatan Hari Ini</h6>
                        <h4 class="card-title mb-0 text-dark">
                            Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Transaksi --}}
    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('transactions.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-primary text-white">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Transaksi Hari Ini</h6>
                        <h4 class="card-title mb-0 text-dark">
                            {{ $jumlahTransaksiHariIni }} Transaksi
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Menu/Produk --}}
    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('menu.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-warning text-white">
                        <i class="bi bi-cup-hot"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Total Menu</h6>
                        <h4 class="card-title mb-0 text-dark">
                            {{ $totalProduk }} Items
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>

    {{-- Promo --}}
    <div class="col-md-6 col-lg-3 mb-4">
        <a href="{{ route('promos.index') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm border-0 h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon-circle bg-danger text-white">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div>
                        <h6 class="card-subtitle mb-1 text-muted">Promo Aktif</h6>
                        <h4 class="card-title mb-0 text-dark">
                            {{ $totalPromo }} Promo
                        </h4>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

{{-- CHART & ACTIVITY --}}
<div class="row g-4 align-items-stretch mb-4">
    <div class="col-lg-8">
        <div class="card content-card bg-white h-100">
            <h6 class="fw-bold mb-3">Pendapatan 7 Hari Terakhir</h6>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>

{{-- Bagian Aktivitas Terbaru --}}
<div class="col-lg-4 mt-lg-4">
    <div class="card activity-card bg-white h-100">
        <div class="card-body">
            <h6 class="fw-bold mb-4">Aktivitas Terbaru</h6>
            <ul class="list-unstyled">
                @forelse($aktivitasTerbaru as $aktivitas)
                    <li class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <div class="fw-semibold">
                                {{ $aktivitas->invoice_code }}
                            </div>
                            <small class="text-muted">
                                {{ $aktivitas->details->count() }} item oleh {{ $aktivitas->user->name ?? 'Kasir' }}
                            </small>
                        </div>
                        <span class="activity-amount">
                            Rp {{ number_format($aktivitas->total_amount, 0, ',', '.') }}
                        </span>
                    </li>
                @empty
                    <li class="text-muted text-center py-4">Belum ada transaksi hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Gradient untuk Chart agar senada dengan UI
    const chartGradient = ctx.createLinearGradient(0, 0, 0, 400);
    chartGradient.addColorStop(0, 'rgba(139, 94, 60, 0.8)');
    chartGradient.addColorStop(1, 'rgba(139, 94, 60, 0.1)');

    new Chart(ctx, {
        type: 'line', // Diubah ke line agar lebih elegan seperti dashboard premium
        data: {
            labels: @json($chartLabels ?? []),
            datasets: [{
                label: 'Pendapatan',
                data: @json($chartData ?? []),
                borderColor: '#8B5E3C',
                backgroundColor: chartGradient,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#8B5E3C'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { borderDash: [5, 5] },
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
});
</script>

@endsection