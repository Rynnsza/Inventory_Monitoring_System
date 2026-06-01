@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Monitoring')
@section('page_subtitle', 'Tinjauan instan status stok, nilai aset, dan mutasi barang terbaru.')

@section('header_actions')
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>Produk Baru</span>
    </a>
@endsection

@section('content')
    <!-- Statistics Grid -->
    <div class="stats-grid">
        <!-- Total Produk -->
        <div class="glass-card stat-card">
            <div class="stat-title">Total Produk</div>
            <div class="stat-value">{{ $totalProducts }}</div>
            <div class="stat-desc">Macam variasi barang terdaftar</div>
        </div>

        <!-- Total Aset -->
        <div class="glass-card stat-card stat-card-indigo">
            <div class="stat-title">Nilai Aset Awal</div>
            <div class="stat-value" style="font-size: 1.6rem; padding-top: 0.5rem; padding-bottom: 0.3rem;">
                Rp {{ number_format($totalAssetValue, 0, ',', '.') }}
            </div>
            <div class="stat-desc">Akumulasi total harga beli</div>
        </div>

        <!-- Stok Rendah -->
        <div class="glass-card stat-card stat-card-warning">
            <div class="stat-title" style="color: var(--status-warning);">Peringatan Stok Rendah</div>
            <div class="stat-value" style="color: var(--status-warning);">{{ $lowStockCount }}</div>
            <div class="stat-desc">Segera lakukan restock barang</div>
        </div>

        <!-- Stok Habis -->
        <div class="glass-card stat-card stat-card-cyan" style="--accent-gradient: var(--status-danger);">
            <div class="stat-title" style="color: var(--status-danger);">Stok Habis</div>
            <div class="stat-value" style="color: var(--status-danger);">{{ $outOfStockCount }}</div>
            <div class="stat-desc">Barang tidak dapat dijual</div>
        </div>
    </div>

    <!-- Charts and Table layout -->
    <div class="dashboard-layout">
        <!-- Left Side: Movement Trend Chart -->
        <div class="glass-card" style="display: flex; flex-direction: column;">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-primary);"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Tren Mutasi Barang (7 Hari Terakhir)
            </h3>
            <div style="position: relative; flex-grow: 1; min-height: 280px;">
                <canvas id="movementTrendChart"></canvas>
            </div>
        </div>

        <!-- Right Side: Category Distribution Chart -->
        <div class="glass-card" style="display: flex; flex-direction: column;">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-secondary);"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"></path><path d="M22 12A10 10 0 0 0 12 2v10z"></path></svg>
                Distribusi Kategori
            </h3>
            <div style="position: relative; flex-grow: 1; display: flex; align-items: center; justify-content: center; min-height: 280px;">
                <canvas id="categoryDistributionChart" style="max-height: 260px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section -->
    <div class="glass-card">
        <h3 style="margin-bottom: 1.25rem; font-size: 1.1rem; display: flex; align-items: center; gap: 8px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--color-cyan);"><path d="M12 20h9"></path><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path></svg>
            Aktivitas Mutasi Stok Terbaru
        </h3>
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Kode/SKU</th>
                        <th>Nama Produk</th>
                        <th>Tipe</th>
                        <th>Jumlah</th>
                        <th>Alasan Penyesuaian</th>
                        <th>Operator</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentMovements as $movement)
                        <tr>
                            <td>{{ $movement->created_at->diffForHumans() }}</td>
                            <td style="font-family: monospace; font-weight: bold; color: var(--color-text-title);">{{ $movement->product->sku }}</td>
                            <td>
                                <a href="{{ route('products.show', $movement->product->id) }}" style="color: var(--color-text-light); hover:underline;">
                                    {{ $movement->product->name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge {{ $movement->type === 'in' ? 'badge-success' : 'badge-danger' }}">
                                    Stok {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td style="font-weight: 600; color: var(--color-text-title);">
                                {{ $movement->type === 'in' ? '+' : '-' }}{{ $movement->quantity }}
                            </td>
                            <td style="font-size: 0.85rem;">{{ $movement->reason }}</td>
                            <td>
                                <span style="font-size: 0.85rem; color: var(--color-primary);">{{ $movement->user->name ?? 'Sistem' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; color: var(--color-text-muted); padding: 2rem;">
                                Belum ada riwayat aktivitas mutasi stok barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Line Chart: Tren Mutasi 7 Hari Terakhir
        const ctxTrend = document.getElementById('movementTrendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: {!! json_encode($trendLabels) !!},
                datasets: [
                    {
                        label: 'Stok Masuk',
                        data: {!! json_encode($trendIn) !!},
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: '#10b981'
                    },
                    {
                        label: 'Stok Keluar',
                        data: {!! json_encode($trendOut) !!},
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: true,
                        tension: 0.3,
                        borderWidth: 2,
                        pointBackgroundColor: '#ef4444'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: { color: '#43474f', font: { family: 'Inter', weight: '500' } }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { color: '#737780' }
                    },
                    y: {
                        grid: { color: 'rgba(0, 0, 0, 0.05)' },
                        ticks: { color: '#737780', stepSize: 5 }
                    }
                }
            }
        });

        // 2. Doughnut Chart: Distribusi Kategori
        const ctxCat = document.getElementById('categoryDistributionChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartLabels) !!},
                datasets: [{
                    data: {!! json_encode($chartValues) !!},
                    backgroundColor: [
                        '#10b981', // Emerald
                        '#6366f1', // Indigo
                        '#06b6d4', // Cyan
                        '#f59e0b', // Amber
                        '#ec4899'  // Pink
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#43474f', boxWidth: 12, font: { family: 'Inter', weight: '500' } }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endsection
