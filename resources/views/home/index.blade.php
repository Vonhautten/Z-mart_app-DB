@extends('page.dashboard')

@section('title', 'Z-Mart')

@section('content')
<style>
    .badge-status {
        color: white !important;
    }
    .badge-menunggu { background-color: #ffc107; }
    .badge-diproses { background-color: #17a2b8; }
    .badge-dikirim { background-color: #007bff; }
    .badge-selesai { background-color: #28a745; }
    .badge-dibatalkan { background-color: #dc3545; }
    .badge-secondary { background-color: #6c757d; }
    .stat-card {
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: scale(1.05);
        box-shadow: 0 0 20px #e0e0e0;
    }
</style>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container-fluid">
    <h1> 
        <i class="mt-4 fas fa-home me-2"></i>Dashboard
    </h1>

    <div class="row mt-4">
        <!-- Statistik Cards -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Kategori</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 counter" data-count="{{ $totalCategories ?? 0 }}">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tags fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Produk</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 counter" data-count="{{ $totalProducts ?? 0 }}">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Pesanan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 counter" data-count="{{ $totalOrders ?? 0 }}">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2 stat-card">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Pemasukan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($totalRevenue ?? 0, 2, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Pesanan Bulanan -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Grafik Pesanan Bulanan</h6>
                </div>
                <div class="card-body">
                    <canvas id="ordersChart" height="100"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Ringkasan Pesanan</h6>
                </div>
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <div class="mb-3 text-center">
                        <i class="fas fa-chart-pie fa-3x text-info mb-2"></i>
                        <h5 class="font-weight-bold">Total Pesanan Tahun Ini</h5>
                        <div class="h3 text-primary">{{ $totalOrders ?? 0 }}</div>
                    </div>
                    <div class="mb-3 text-center">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                        <div>Selesai: <span class="font-weight-bold">{{ $ordersChartData['data'] ? max($ordersChartData['data']) : 0 }}</span></div>
                    </div>
                    <div class="mb-3 text-center">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                        <div>Menunggu: <span class="font-weight-bold">
                            {{ $recentOrders->where('status', 'menunggu pembayaran')->count() ?? 0 }}
                        </span></div>
                    </div>
                    <div class="mb-3 text-center">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                        <div>Dibatalkan: <span class="font-weight-bold">
                            {{ $recentOrders->where('status', 'dibatalkan')->count() ?? 0 }}
                        </span></div>
                    <a href="{{ route('pesanan.index') }}" class="btn btn-outline-primary btn-sm mt-2">Lihat Semua Pesanan</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Pesanan Terbaru</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders ?? [] as $order)
                        <tr>
                            <td>#{{ $order->id_orders }}</td>
                            <td>{{ $order->user->name ?? 'Pelanggan Tidak Dikenal' }}</td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>
                                @php
                                    $status = strtolower($order->status ?? 'secondary');
                                    $classMap = [
                                        'menunggu pembayaran' => 'badge-menunggu',
                                        'diproses' => 'badge-diproses',
                                        'dikirim' => 'badge-dikirim',
                                        'selesai' => 'badge-selesai',
                                        'dibatalkan' => 'badge-dibatalkan',
                                    ];
                                    $badgeClass = $classMap[$status] ?? 'badge-secondary';
                                @endphp
                                <span class="badge badge-status {{ $badgeClass }}">
                                    {{ $order->status ?? 'Status Kosong' }}
                                </span>
                            </td>
                            <td>
                                @if($order->created_at)
                                    {{ $order->created_at->format('d M Y H:i') }}
                                @else
                                    Tanggal tidak tersedia
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada pesanan terbaru</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// Animasi Counter
document.querySelectorAll('.counter').forEach(function(counter) {
    let count = parseInt(counter.getAttribute('data-count').replace(/\D/g, '')) || 0;
    let isRupiah = counter.innerText.includes('Rp');
    let start = 0;
    let duration = 1000;
    let step = Math.ceil(count / (duration / 20));
    let interval = setInterval(function() {
        start += step;
        if (start >= count) {
            start = count;
            clearInterval(interval);
        }
        counter.innerText = isRupiah ? 'Rp ' + start.toLocaleString('id-ID') : start.toLocaleString('id-ID');
    }, 20);
});

// Data grafik (dummy, ganti dengan data dari controller jika ada)
const ordersChart = document.getElementById('ordersChart').getContext('2d');
const ordersData = @json($ordersChartData);

new Chart(ordersChart, {
    type: 'line',
    data: {
        labels: ordersData.labels,
        datasets: [{
            label: 'Jumlah Pesanan',
            data: ordersData.data,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: '#007bff',
            borderWidth: 2,
            pointBackgroundColor: '#007bff',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
@endsection