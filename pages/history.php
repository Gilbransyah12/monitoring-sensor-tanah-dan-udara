<?php
session_start();

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Sensor - Greenhouse</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <link rel="stylesheet" href="../assets/css/shared-styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        /* Custom Navigation for History Page */
        .history-nav {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border-radius: 1rem;
            padding: 1rem 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .nav-brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #059669, #0d9488);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        
        .nav-links {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .nav-link-item {
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            color: #64748b;
            font-weight: 500;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .nav-link-item:hover {
            background: rgba(5, 150, 105, 0.1);
            color: #059669;
        }
        
        .nav-link-logout {
            color: #ef4444;
        }
        
        .nav-link-logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }
        
        /* Filter Card */
        .filter-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            margin-bottom: 1.5rem;
        }
        
        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            align-items: flex-end;
        }
        
        .filter-group {
            flex: 1;
            min-width: 150px;
        }
        
        .filter-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0.375rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .filter-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            font-size: 0.9rem;
            transition: all 0.2s ease;
            outline: none;
        }
        
        .filter-input:focus {
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
        }
        
        .filter-btn {
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #059669, #0d9488);
            color: white;
            font-weight: 600;
            border-radius: 0.75rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(5, 150, 105, 0.4);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(5, 150, 105, 0.5);
        }
        
        /* Chart Cards */
        .chart-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        
        .chart-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .chart-title {
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .chart-body {
            padding: 1rem 1.5rem 1.5rem;
        }
        
        /* Page Header */
        .page-header-section {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .page-subtitle {
            color: #64748b;
            margin-top: 0.5rem;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #94a3b8;
        }
        
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Mobile menu */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .nav-links.show {
                display: flex;
                width: 100%;
                flex-direction: column;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 min-h-screen">
    
    <!-- Custom Navigation -->
    <div class="max-w-6xl mx-auto px-4 pt-6">
        <nav class="history-nav">
            <div class="nav-brand">
                <div class="nav-brand-icon">🌿</div>
                <div>
                    <div class="font-bold text-gray-800">Greenhouse</div>
                    <div class="text-xs text-gray-500">Riwayat Sensor</div>
                </div>
            </div>
            
            <button id="mobile-toggle" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <div id="nav-links" class="nav-links">
                <a href="tanah.php" class="nav-link-item">🌱 Dashboard Tanah</a>
                <a href="udara.php" class="nav-link-item">💨 Dashboard Udara</a>
                <a href="transkripdata.php" class="nav-link-item">📄 Transkrip</a>
                <a href="../auth/logout.php" class="nav-link-item nav-link-logout">Logout</a>
            </div>
        </nav>
    </div>
    
    <main class="max-w-6xl mx-auto px-4 py-4">
        
        <!-- Page Header -->
        <div class="page-header-section fade-in">
            <h1 class="page-title">
                <span>📊</span>
                Riwayat Data Sensor
            </h1>
            <p class="page-subtitle">Analisis data historis berdasarkan tanggal dan device</p>
        </div>
        
        <!-- Filter Card -->
        <div class="filter-card fade-in fade-in-delay-1">
            <form id="filterForm" class="filter-form">
                <div class="filter-group">
                    <label for="tanggal" class="filter-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" class="filter-input" value="<?= date('Y-m-d') ?>">
                </div>
                <div class="filter-group">
                    <label for="device" class="filter-label">Device</label>
                    <select name="device" id="device" class="filter-input">
                        <option value="1">ESP 1 (Tanah)</option>
                        <option value="2">ESP 2 (Tanah)</option>
                        <option value="3">ESP 3 (Tanah + Udara)</option>
                        <option value="4">ESP 4 (Tanah + Udara)</option>
                    </select>
                </div>
                <button type="submit" class="filter-btn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Tampilkan
                </button>
            </form>
        </div>
        
        <!-- Tanah Chart -->
        <div class="chart-card fade-in fade-in-delay-2">
            <div class="chart-header">
                <div class="chart-title">
                    <span>🌱</span>
                    Kelembapan Tanah
                </div>
                <span class="text-sm text-gray-500" id="tanah-info">Pilih tanggal dan device</span>
            </div>
            <div class="chart-body">
                <div id="chartTanah" style="height: 300px;"></div>
            </div>
        </div>
        
        <!-- Udara Chart (Hidden by default) -->
        <div id="udaraSection" class="chart-card fade-in fade-in-delay-3 hidden">
            <div class="chart-header">
                <div class="chart-title">
                    <span>💨</span>
                    Kelembapan Udara
                </div>
                <span class="text-sm text-gray-500" id="udara-info"></span>
            </div>
            <div class="chart-body">
                <div id="chartUdara" style="height: 300px;"></div>
            </div>
        </div>
        
    </main>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-toggle').addEventListener('click', () => {
            document.getElementById('nav-links').classList.toggle('show');
        });
        
        // Chart instances
        let chartTanah = null;
        let chartUdara = null;
        
        function createTanahChart() {
            const options = {
                series: [{
                    name: 'Kelembapan Tanah',
                    data: []
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            selection: true,
                            zoom: true,
                            zoomin: true,
                            zoomout: true,
                            pan: true,
                            reset: true
                        }
                    },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 500
                    },
                    fontFamily: 'Inter, system-ui, sans-serif'
                },
                colors: ['#10b981'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        shadeIntensity: 0.5,
                        opacityFrom: 0.5,
                        opacityTo: 0.1
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                dataLabels: { enabled: false },
                xaxis: {
                    type: 'category',
                    title: { text: 'Waktu', style: { color: '#64748b' } },
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '11px' },
                        rotate: -45
                    }
                },
                yaxis: {
                    title: { text: 'Kelembapan (%)', style: { color: '#64748b' } },
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '11px' }
                    },
                    min: 0,
                    max: 100
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: 'light',
                    y: { formatter: (val) => `${val.toFixed(1)}%` }
                },
                markers: {
                    size: 4,
                    hover: { size: 7 }
                },
                noData: {
                    text: 'Pilih tanggal dan device untuk melihat data',
                    style: { color: '#94a3b8', fontSize: '14px' }
                }
            };
            
            chartTanah = new ApexCharts(document.querySelector("#chartTanah"), options);
            chartTanah.render();
        }
        
        function createUdaraChart() {
            const options = {
                series: [{
                    name: 'Kelembapan Udara',
                    data: []
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    toolbar: { show: true },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 500
                    },
                    fontFamily: 'Inter, system-ui, sans-serif'
                },
                colors: ['#3b82f6'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        shadeIntensity: 0.5,
                        opacityFrom: 0.5,
                        opacityTo: 0.1
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                dataLabels: { enabled: false },
                xaxis: {
                    type: 'category',
                    title: { text: 'Waktu', style: { color: '#64748b' } },
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '11px' },
                        rotate: -45
                    }
                },
                yaxis: {
                    title: { text: 'Kelembapan (%)', style: { color: '#64748b' } },
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '11px' }
                    },
                    min: 0,
                    max: 100
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: 'light',
                    y: { formatter: (val) => `${val.toFixed(1)}%` }
                },
                markers: {
                    size: 4,
                    hover: { size: 7 }
                }
            };
            
            chartUdara = new ApexCharts(document.querySelector("#chartUdara"), options);
            chartUdara.render();
        }
        
        // Initialize charts
        document.addEventListener('DOMContentLoaded', () => {
            createTanahChart();
            createUdaraChart();
        });
        
        // Form submit handler
        document.getElementById('filterForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const tanggal = document.getElementById('tanggal').value;
            const device = document.getElementById('device').value;
            
            // Fetch kelembapan tanah
            fetch(`../data/get_riwayat_kelembapan.php?tanggal=${tanggal}&id_device=${device}`)
                .then(res => res.json())
                .then(data => {
                    const labels = data.map(d => d.waktu);
                    const values = data.map(d => parseFloat(d.nilai));
                    
                    chartTanah.updateOptions({
                        xaxis: { categories: labels }
                    });
                    chartTanah.updateSeries([{
                        name: 'Kelembapan Tanah',
                        data: values
                    }]);
                    
                    document.getElementById('tanah-info').textContent = `${data.length} data ditemukan`;
                })
                .catch(() => {
                    alert("Gagal mengambil data tanah");
                });
            
            // Tampilkan udara jika device 3/4
            if (device === "3" || device === "4") {
                document.getElementById('udaraSection').classList.remove('hidden');
                
                fetch(`../data/get_riwayat_udara.php?tanggal=${tanggal}&id_device=${device}`)
                    .then(res => res.json())
                    .then(data => {
                        const labels = data.map(d => d.waktu);
                        const values = data.map(d => parseFloat(d.kelembapan));
                        
                        chartUdara.updateOptions({
                            xaxis: { categories: labels }
                        });
                        chartUdara.updateSeries([{
                            name: 'Kelembapan Udara',
                            data: values
                        }]);
                        
                        document.getElementById('udara-info').textContent = `${data.length} data ditemukan`;
                    })
                    .catch(() => {
                        alert("Gagal mengambil data udara");
                    });
            } else {
                document.getElementById('udaraSection').classList.add('hidden');
            }
        });
    </script>
</body>
</html>
