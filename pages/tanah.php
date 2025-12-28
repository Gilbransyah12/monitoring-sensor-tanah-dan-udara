<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../auth/form_login.php");
    exit();
}

$page_type = 'tanah';
include '../header.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelembapan Tanah - Greenhouse</title>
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
        
        .device-1 .device-number { background: linear-gradient(135deg, #10b981, #34d399); }
        .device-2 .device-number { background: linear-gradient(135deg, #3b82f6, #60a5fa); }
        .device-3 .device-number { background: linear-gradient(135deg, #f59e0b, #fbbf24); }
        .device-4 .device-number { background: linear-gradient(135deg, #f43f5e, #fb7185); }
        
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
            background: #f8fafc;
        }
        
        .value-label {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.25rem;
        }
        
        .value-number {
            font-size: 1.75rem;
            font-weight: 800;
            color: #1e293b;
        }
        
        .value-number.kelembapan {
            background: linear-gradient(135deg, #059669, #0d9488);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .chart-container {
            padding: 1rem 1.5rem 1.5rem;
            height: 280px;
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
                <span>🌱</span>
                Monitoring Kelembapan Tanah
            </h1>
            <p class="page-subtitle">Data dari 4 sensor ESP secara real-time</p>
            <div class="refresh-info">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Update setiap 10 detik
            </div>
        </div>
        
        <!-- Device Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php for ($i = 1; $i <= 4; $i++): ?>
            <div class="device-card device-<?= $i ?> fade-in fade-in-delay-<?= $i ?>">
                <div class="device-header">
                    <div class="device-badge">
                        <div class="device-number"><?= $i ?></div>
                        <div>
                            <div class="font-semibold text-gray-800">ESP Device <?= $i ?></div>
                            <div class="text-xs text-gray-500">Sensor Kelembapan Tanah</div>
                        </div>
                    </div>
                    <div class="live-indicator">
                        <div class="live-dot"></div>
                        LIVE
                    </div>
                </div>
                
                <div class="value-display">
                    <div class="value-item">
                        <div class="value-label">Nilai ADC</div>
                        <div class="value-number" id="adc-<?= $i ?>">-</div>
                    </div>
                    <div class="value-item">
                        <div class="value-label">Kelembapan</div>
                        <div class="value-number kelembapan" id="kelembapan-<?= $i ?>">--%</div>
                    </div>
                </div>
                
                <div class="chart-container">
                    <div id="chart-<?= $i ?>"></div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
        
    </main>
    
    <script>
        const chartColors = {
            1: { primary: '#10b981', gradient: ['rgba(16, 185, 129, 0.4)', 'rgba(16, 185, 129, 0.05)'] },
            2: { primary: '#3b82f6', gradient: ['rgba(59, 130, 246, 0.4)', 'rgba(59, 130, 246, 0.05)'] },
            3: { primary: '#f59e0b', gradient: ['rgba(245, 158, 11, 0.4)', 'rgba(245, 158, 11, 0.05)'] },
            4: { primary: '#f43f5e', gradient: ['rgba(244, 63, 94, 0.4)', 'rgba(244, 63, 94, 0.05)'] }
        };
        
        const MAX_POINTS = 10;
        const charts = {};
        
        function formatWaktu(waktuServer) {
            const waktu = new Date(waktuServer);
            return waktu.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        
        function initChart(deviceId) {
            const color = chartColors[deviceId];
            
            const options = {
                series: [{
                    name: 'Kelembapan',
                    data: []
                }],
                chart: {
                    type: 'area',
                    height: 250,
                    toolbar: { show: false },
                    animations: {
                        enabled: true,
                        easing: 'easeinout',
                        speed: 500
                    },
                    fontFamily: 'Inter, system-ui, sans-serif'
                },
                colors: [color.primary],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        shadeIntensity: 0.5,
                        gradientToColors: [color.primary],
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
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '11px' }
                    },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    min: 0,
                    max: 100,
                    labels: {
                        style: { colors: '#94a3b8', fontSize: '11px' },
                        formatter: (val) => val + '%'
                    }
                },
                grid: {
                    borderColor: '#f1f5f9',
                    strokeDashArray: 4,
                    xaxis: { lines: { show: false } }
                },
                tooltip: {
                    theme: 'light',
                    x: { show: true },
                    y: {
                        formatter: (val, { dataPointIndex, w }) => {
                            const adc = w.config.series[0].adcData?.[dataPointIndex] || '-';
                            return `Kelembapan: ${val.toFixed(1)}%, ADC: ${adc}`;
                        }
                    }
                },
                markers: {
                    size: 4,
                    colors: [color.primary],
                    strokeColors: '#fff',
                    strokeWidth: 2,
                    hover: { size: 7 }
                }
            };
            
            charts[deviceId] = new ApexCharts(document.querySelector(`#chart-${deviceId}`), options);
            charts[deviceId].render();
        }
        
        function updateChart(deviceId) {
            fetch(`../data/getall_kelembapan.php?id_device=${deviceId}&t=${Date.now()}`, { cache: "no-store" })
                .then(res => res.json())
                .then(data => {
                    if (!data || !Array.isArray(data) || data.length === 0) return;
                    
                    const slicedData = data.slice(-MAX_POINTS);
                    const labels = slicedData.map(item => formatWaktu(item.waktu));
                    const kelembapanValues = slicedData.map(item => parseFloat(item.kelembapan_tanah));
                    const adcValues = slicedData.map(item => parseInt(item.nilai));
                    
                    // Update display values
                    const lastKelembapan = kelembapanValues[kelembapanValues.length - 1];
                    const lastADC = adcValues[adcValues.length - 1];
                    
                    document.getElementById(`adc-${deviceId}`).textContent = lastADC;
                    document.getElementById(`kelembapan-${deviceId}`).textContent = lastKelembapan.toFixed(1) + '%';
                    
                    // Update chart
                    charts[deviceId].updateOptions({
                        xaxis: { categories: labels }
                    });
                    
                    charts[deviceId].updateSeries([{
                        name: 'Kelembapan',
                        data: kelembapanValues.map((val, idx) => ({ x: labels[idx], y: val })),
                        adcData: adcValues
                    }]);
                })
                .catch(err => console.error(`Device ${deviceId} error:`, err));
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            [1, 2, 3, 4].forEach(deviceId => {
                initChart(deviceId);
                updateChart(deviceId);
            });
            
            setInterval(() => {
                [1, 2, 3, 4].forEach(updateChart);
            }, 10000);
        });
    </script>
</body>
</html>