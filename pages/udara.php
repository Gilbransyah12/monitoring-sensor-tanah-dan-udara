<?php
session_start();
$page_type = 'udara';
include '../header.php';

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/form_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suhu & Kelembapan Udara - Greenhouse</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <link rel="stylesheet" href="../assets/css/shared-styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        .device-card {
            background: white;
            border-radius: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .device-card:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            transform: translateY(-4px);
        }
        
        .device-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .device-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .device-number {
            width: 40px;
            height: 40px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
        }
        
        .device-3 .device-number { background: linear-gradient(135deg, #8b5cf6, #a78bfa); }
        .device-4 .device-number { background: linear-gradient(135deg, #06b6d4, #22d3ee); }
        
        .live-indicator {
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.75rem;
            color: #10b981;
            font-weight: 500;
        }
        
        .live-dot {
            width: 8px;
            height: 8px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse-dot 2s ease-in-out infinite;
        }
        
        @keyframes pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.2); }
        }
        
        .value-display {
            padding: 1rem 1.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .value-item {
            text-align: center;
            padding: 1rem;
            border-radius: 0.75rem;
            position: relative;
            overflow: hidden;
        }
        
        .value-item.suhu {
            background: linear-gradient(135deg, #fef3c7, #fef9c3);
        }
        
        .value-item.kelembapan {
            background: linear-gradient(135deg, #dbeafe, #e0f2fe);
        }
        
        .value-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }
        
        .value-number {
            font-size: 2rem;
            font-weight: 800;
        }
        
        .value-number.suhu-val {
            color: #dc2626;
        }
        
        .value-number.kelembapan-val {
            color: #2563eb;
        }
        
        .value-icon {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }
        
        .charts-container {
            padding: 1rem 1.5rem 1.5rem;
        }
        
        .chart-wrapper {
            margin-bottom: 1rem;
        }
        
        .chart-wrapper:last-child {
            margin-bottom: 0;
        }
        
        .chart-title {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.375rem;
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
        
        .refresh-info {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            margin-top: 0.75rem;
            font-size: 0.8rem;
            color: #94a3b8;
            background: #f1f5f9;
            padding: 0.375rem 0.75rem;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 min-h-screen">
    
    <main class="max-w-7xl mx-auto px-4 py-8">
        
        <!-- Page Header -->
        <div class="page-header-section fade-in">
            <h1 class="page-title">
                <span>🌡️</span>
                Monitoring Suhu & Kelembapan Udara
            </h1>
            <p class="page-subtitle">Data dari sensor DHT di ESP3 dan ESP4</p>
            <div class="refresh-info">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Update setiap 60 detik
            </div>
        </div>
        
        <!-- Device Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <?php foreach ([3, 4] as $idx => $i): ?>
            <div class="device-card device-<?= $i ?> fade-in fade-in-delay-<?= $idx + 1 ?>">
                <div class="device-header">
                    <div class="device-badge">
                        <div class="device-number"><?= $i ?></div>
                        <div>
                            <div class="font-semibold text-gray-800">ESP Device <?= $i ?></div>
                            <div class="text-xs text-gray-500">Sensor Suhu & Kelembapan Udara</div>
                        </div>
                    </div>
                    <div class="live-indicator">
                        <div class="live-dot"></div>
                        LIVE
                    </div>
                </div>
                
                <div class="value-display">
                    <div class="value-item suhu">
                        <div class="value-icon">🌡️</div>
                        <div class="value-label">Suhu</div>
                        <div class="value-number suhu-val" id="suhu-<?= $i ?>">--°C</div>
                    </div>
                    <div class="value-item kelembapan">
                        <div class="value-icon">💧</div>
                        <div class="value-label">Kelembapan</div>
                        <div class="value-number kelembapan-val" id="kelembapan-<?= $i ?>">--%</div>
                    </div>
                </div>
                
                <div class="charts-container">
                    <div class="chart-wrapper">
                        <div class="chart-title">
                            <span style="color: #dc2626;">●</span> Grafik Suhu
                        </div>
                        <div id="suhu-chart-<?= $i ?>" style="height: 180px;"></div>
                    </div>
                    <div class="chart-wrapper">
                        <div class="chart-title">
                            <span style="color: #2563eb;">●</span> Grafik Kelembapan Udara
                        </div>
                        <div id="kelembapan-chart-<?= $i ?>" style="height: 180px;"></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
    </main>
    
    <script>
        const deviceIds = [3, 4];
        const charts = {};
        const MAX_POINTS = 15;
        
        function formatWaktu(waktuStr) {
            const date = new Date(waktuStr);
            return date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        
        function createChart(elementId, title, color, gradientColors) {
            const options = {
                series: [{
                    name: title,
                    data: []
                }],
                chart: {
                    type: 'area',
                    height: 180,
                    toolbar: { show: false },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 500
                    },
                    fontFamily: 'Inter, system-ui, sans-serif',
                    sparkline: { enabled: false }
                },
                colors: [color],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        shadeIntensity: 0.5,
                        gradientToColors: [color],
                        opacityFrom: 0.5,
                        opacityTo: 0.1
                    }
                },
                stroke: {
                    curve: 'smooth',
                    width: 2.5
                },
                dataLabels: { enabled: false },
                xaxis: {
                    type: 'category',
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '10px' },
                        rotate: -45,
                        rotateAlways: false
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '10px' },
                        formatter: (val) => val.toFixed(0)
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4,
                    xaxis: { lines: { show: false } },
                    padding: { left: 10, right: 10 }
                },
                tooltip: {
                    theme: 'light',
                    x: { show: true },
                    y: { formatter: (val) => `${val}${title.includes('Suhu') ? '°C' : '%'}` }
                },
                markers: {
                    size: 3,
                    colors: [color],
                    strokeColors: '#fff',
                    strokeWidth: 2,
                    hover: { size: 6 }
                }
            };
            
            const chart = new ApexCharts(document.querySelector(`#${elementId}`), options);
            chart.render();
            return chart;
        }
        
        function initCharts(deviceId) {
            charts[`suhu-${deviceId}`] = createChart(
                `suhu-chart-${deviceId}`,
                'Suhu (°C)',
                '#dc2626',
                ['rgba(220, 38, 38, 0.4)', 'rgba(220, 38, 38, 0.05)']
            );
            
            charts[`kelembapan-${deviceId}`] = createChart(
                `kelembapan-chart-${deviceId}`,
                'Kelembapan (%)',
                '#2563eb',
                ['rgba(37, 99, 235, 0.4)', 'rgba(37, 99, 235, 0.05)']
            );
        }
        
        function updateDeviceData(id) {
            fetch(`../data/getall_udara.php?id_device=${id}&t=${Date.now()}`)
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) return;
                    
                    const slicedData = data.slice(-MAX_POINTS);
                    const waktu = slicedData.map(d => formatWaktu(d.waktu));
                    const suhu = slicedData.map(d => parseFloat(d.suhu));
                    const kelembapan = slicedData.map(d => parseFloat(d.kelembapan_udara));
                    
                    // Update display values
                    const latestSuhu = suhu[suhu.length - 1];
                    const latestKelembapan = kelembapan[kelembapan.length - 1];
                    
                    document.getElementById(`suhu-${id}`).textContent = `${latestSuhu.toFixed(1)}°C`;
                    document.getElementById(`kelembapan-${id}`).textContent = `${latestKelembapan.toFixed(1)}%`;
                    
                    // Update Suhu Chart
                    charts[`suhu-${id}`].updateOptions({
                        xaxis: { categories: waktu }
                    });
                    charts[`suhu-${id}`].updateSeries([{
                        name: 'Suhu',
                        data: suhu
                    }]);
                    
                    // Update Kelembapan Chart
                    charts[`kelembapan-${id}`].updateOptions({
                        xaxis: { categories: waktu }
                    });
                    charts[`kelembapan-${id}`].updateSeries([{
                        name: 'Kelembapan',
                        data: kelembapan
                    }]);
                })
                .catch(err => console.error(`Gagal update data untuk device ${id}`, err));
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            deviceIds.forEach(id => {
                initCharts(id);
                updateDeviceData(id);
            });
            
            setInterval(() => {
                if (!document.hidden) {
                    deviceIds.forEach(updateDeviceData);
                }
            }, 60000);
        });
    </script>
</body>
</html>
