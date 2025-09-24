<x-app>
    <!-- Chart.js CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

    <style>
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }

        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            text-align: center;
        }

        .dashboard-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .dashboard-header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e2e8f0;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 24px;
            color: white;
        }

        .stat-icon.blue { background: linear-gradient(135deg, #4299e1, #3182ce); }
        .stat-icon.green { background: linear-gradient(135deg, #48bb78, #38a169); }
        .stat-icon.purple { background: linear-gradient(135deg, #9f7aea, #805ad5); }
        .stat-icon.orange { background: linear-gradient(135deg, #ed8936, #dd6b20); }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #718096;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid #e2e8f0;
        }

        .chart-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chart-container {
            position: relative;
            height: 400px;
        }

        .bottom-charts {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .small-chart {
            height: 300px;
        }

        @media (max-width: 1024px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }

            .bottom-charts {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-container {
                padding: 10px;
            }

            .dashboard-header h1 {
                font-size: 2rem;
            }
        }
    </style>

    <div class="dashboard-container">
        <!-- Header -->
        <div class="dashboard-header">
            <h1><i class="fas fa-chart-line"></i> Dashboard SIBUDE</h1>
            <p>Monitoring dan analisis data inventory & transaksi</p>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-value">{{ number_format($totalBarang ?? 0) }}</div>
                <div class="stat-label">Total Produk</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value">{{ number_format($totalTransaksi ?? 0) }}</div>
                <div class="stat-label">Total Transaksi</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple">
                    <i class="fas fa-warehouse"></i>
                </div>
                <div class="stat-value">{{ number_format($totalStok ?? 0) }}</div>
                <div class="stat-label">Total Stok</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-value">Rp {{ number_format($totalPendapatan ?? 0) }}</div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>

        <!-- Main Charts -->
        <div class="charts-grid">
            <!-- Penjualan Bulanan -->
            <div class="chart-card">
                <h3 class="chart-title">
                    <i class="fas fa-chart-area"></i>
                     Penjualan 6 Bulan Terakhir
                </h3>
                <div class="chart-container">
                    <canvas id="chartPenjualanBulanan"></canvas>
                </div>
            </div>

<<<<<<< HEAD

             <!-- Monitoring Stok -->
=======
            <!-- Top Barang -->
            <div class="chart-card">
                <h3 class="chart-title">
                    <i class="fas fa-trophy"></i>
                    Top 5 Produk Terlaris
                </h3>
                <div class="chart-container">
                    <canvas id="chartTopBarang"></canvas>
                </div>
            </div>
        </div>

        <!-- Bottom Charts -->
        <div class="bottom-charts">
            <!-- Monitoring Stok -->
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
            <div class="chart-card">
                <h3 class="chart-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Monitoring Stok Barang
                </h3>
                <div class="chart-container small-chart">
                    <canvas id="chartStokBarang"></canvas>
                </div>
            </div>

            <!-- Penjualan Harian -->
            <div class="chart-card">
                <h3 class="chart-title">
                    <i class="fas fa-calendar-day"></i>
                    Penjualan 7 Hari Terakhir
                </h3>
                <div class="chart-container small-chart">
                    <canvas id="chartPenjualanHarian"></canvas>
                </div>
            </div>
        </div>
<<<<<<< HEAD


=======
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24
    </div>

    <script>
        // Data dari PHP
        const labelsBulan = @json($labelsBulan ?? []);
        const dataPenjualan = @json($dataPenjualan ?? []);
        const dataTransaksi = @json($dataTransaksi ?? []);

        const labelTopBarang = @json($labelTopBarang ?? []);
        const dataTopBarang = @json($dataTopBarang ?? []);
        const colorTopBarang = @json($colorTopBarang)  ?? ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'];

        const labelStok = @json($labelStok ?? []);
        const dataStok = @json($dataStok ?? []);
        const backgroundColorStok = @json($backgroundColorStok ?? []);

        const labelHarian = @json($labelHarian ?? []);
        const dataHarian = @json($dataHarian ?? []);

        // Chart Configuration
        Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        Chart.defaults.color = '#4a5568';

        // Chart Penjualan Bulanan
        const ctxPenjualan = document.getElementById('chartPenjualanBulanan').getContext('2d');
        new Chart(ctxPenjualan, {
            type: 'line',
            data: {
                labels: labelsBulan,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: dataPenjualan,
                    borderColor: '#4299e1',
                    backgroundColor: 'rgba(66, 153, 225, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#4299e1',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                }
            }
        });

<<<<<<< HEAD
=======
        // Chart Top Barang
        const ctxTop = document.getElementById('chartTopBarang').getContext('2d');
        new Chart(ctxTop, {
            type: 'doughnut',
            data: {
                labels: labelTopBarang,
                datasets: [{
                    data: dataTopBarang,
                    backgroundColor: colorTopBarang,
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
>>>>>>> ff1fd24ddf6f4ef69f08821fd3e9f5ccc3755e24

        // Chart Stok Barang
        const ctxStok = document.getElementById('chartStokBarang').getContext('2d');
        new Chart(ctxStok, {
            type: 'bar',
            data: {
                labels: labelStok,
                datasets: [{
                    label: 'Stok',
                    data: dataStok,
                    backgroundColor: backgroundColorStok.length > 0 ? backgroundColorStok : '#4BC0C0',
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 45,
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Chart Penjualan Harian
        const ctxHarian = document.getElementById('chartPenjualanHarian').getContext('2d');
        new Chart(ctxHarian, {
            type: 'bar',
            data: {
                labels: labelHarian,
                datasets: [{
                    label: 'Penjualan Harian',
                    data: dataHarian,
                    backgroundColor: 'rgba(72, 187, 120, 0.8)',
                    borderColor: '#48bb78',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        },
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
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
    </script>
</x-app>
