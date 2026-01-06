@extends('layout')

@section('title', 'Home - Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 group">
            <div class="w-14 h-14 rounded-md bg-gray-800 flex items-center justify-center mb-4 shadow-sm group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-rupiah-sign text-2xl text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">Penjualan Hari Ini</div>
            <div class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 group">
            <div class="w-14 h-14 rounded-md bg-gray-800 flex items-center justify-center mb-4 shadow-sm group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-box-open text-2xl text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">Stok Barang Habis</div>
            <div class="text-3xl font-bold text-gray-900">
                {{ $stokHabis }}
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-lg transition-all duration-300 group">
             <div class="w-14 h-14 rounded-md bg-gray-800 flex items-center justify-center mb-4 shadow-sm group-hover:scale-105 transition-transform">
                <i class="fa-solid fa-boxes-stacked text-2xl text-white"></i>
            </div>
            <div class="text-sm text-gray-600 mb-1">Stok Barang Tersedia</div>
            <div class="text-3xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">
                {{ $stokTersedia }}
            </div>
        </div>
    </div>

    <!-- Charts Container -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Daily Sales Chart -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-gray-800 flex items-center justify-center">
                        <i class="fa-solid fa-chart-line text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Penjualan Harian</h2>
                        <p class="text-xs text-gray-500">7 Hari Terakhir</p>
                    </div>
                </div>
            </div>
            <div class="h-80">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>

        <!-- Monthly Sales Chart -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex justify-between items-center mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-gray-800 flex items-center justify-center">
                        <i class="fa-solid fa-chart-bar text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Penjualan Bulanan</h2>
                        <p class="text-xs text-gray-500">12 Bulan Terakhir</p>
                    </div>
                </div>
            </div>
            <div class="h-80">
                <canvas id="monthlySalesChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Additional Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Payment Method Chart -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-md bg-gray-800 flex items-center justify-center">
                    <i class="fa-solid fa-credit-card text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Metode Pembayaran</h2>
                    <p class="text-xs text-gray-500">Distribusi Transaksi</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="paymentMethodChart"></canvas>
            </div>
        </div>

        <!-- Top Products Chart -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-lg bg-gray-800 flex items-center justify-center">
                    <i class="fa-solid fa-trophy text-white"></i>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-800">Produk Terlaris</h2>
                    <p class="text-xs text-gray-500">Top 5 Produk</p>
                </div>
            </div>
            <div class="h-80">
                <canvas id="topProductsChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rupiah = {
            callback: function(value, index, values) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
            }
        };

        const rupiahTooltip = {
            label: function(context) {
                let label = context.dataset.label || '';
                if (label) {
                    label += ': ';
                }
                if (context.parsed.y !== null) {
                    label += 'Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                }
                return label;
            }
        };

        // Daily Sales Chart
        const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
        const dailySalesChart = new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($dailyLabels) !!},
                datasets: [{
                    label: 'Penjualan Harian',
                    data: {!! json_encode($dailyData) !!},
                    backgroundColor: 'rgba(31, 41, 55, 0.08)',
                    borderColor: 'rgba(31, 41, 55, 1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(31, 41, 55, 1)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: rupiah,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: rupiahTooltip,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 8
                    },
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Monthly Sales Chart
        const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
        const monthlySalesChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyLabels) !!},
                datasets: [{
                    label: 'Penjualan Bulanan',
                    data: {!! json_encode($monthlyData) !!},
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx, chartArea} = chart;
                        if (!chartArea) return null;
                        
                        const gradient = ctx.createLinearGradient(0, chartArea.bottom, 0, chartArea.top);
                        gradient.addColorStop(0, 'rgba(31, 41, 55, 0.2)');
                        gradient.addColorStop(1, 'rgba(31, 41, 55, 0.8)');
                        return gradient;
                    },
                    borderColor: 'rgba(31, 41, 55, 1)',
                    borderWidth: 2,
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: rupiah,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: rupiahTooltip,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 8
                    },
                    legend: {
                        display: false
                    }
                }
            }
        });

        // Payment Method Chart
        const paymentCtx = document.getElementById('paymentMethodChart').getContext('2d');
        const paymentMethodChart = new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($paymentMethodLabels) !!},
                datasets: [{
                    data: {!! json_encode($paymentMethodData) !!},
                    backgroundColor: [
                        'rgba(31, 41, 55, 0.9)',
                        'rgba(107, 114, 128, 0.9)',
                        'rgba(156, 163, 175, 0.9)'
                    ],
                    borderColor: [
                        'rgba(31, 41, 55, 1)',
                        'rgba(107, 114, 128, 1)',
                        'rgba(156, 163, 175, 1)'
                    ],
                    borderWidth: 2,
                    hoverBackgroundColor: [
                        'rgba(31, 41, 55, 1)',
                        'rgba(107, 114, 128, 1)',
                        'rgba(156, 163, 175, 1)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: ${value} transaksi (${percentage}%)`;
                            }
                        },
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 8
                    },
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    }
                }
            }
        });

        // Top Products Chart
        const productsCtx = document.getElementById('topProductsChart').getContext('2d');
        const topProductsChart = new Chart(productsCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($topProductLabels) !!},
                datasets: [{
                    label: 'Qty Terjual',
                    data: {!! json_encode($topProductData) !!},
                    backgroundColor: function(context) {
                        const chart = context.chart;
                        const {ctx, chartArea} = chart;
                        if (!chartArea) return null;
                        
                        const gradient = ctx.createLinearGradient(chartArea.left, 0, chartArea.right, 0);
                        gradient.addColorStop(0, 'rgba(31, 41, 55, 0.8)');
                        gradient.addColorStop(1, 'rgba(31, 41, 55, 0.2)');
                        return gradient;
                    },
                    borderColor: 'rgba(31, 41, 55, 1)',
                    borderWidth: 2,
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${context.parsed.x} unit`;
                            }
                        },
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        cornerRadius: 8
                    },
                    legend: {
                        display: false
                    }
                }
            }
        });
    });
</script>
@endsection