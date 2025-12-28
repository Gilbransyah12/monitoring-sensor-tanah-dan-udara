<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/form_login.php");
    exit();
}

$username = $_SESSION['username'];
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Greenhouse Monitoring</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <link rel="stylesheet" href="../assets/css/shared-styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #059669 0%, #0d9488 50%, #06b6d4 100%);
            border-radius: 1.5rem;
            padding: 2.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: 10%;
            width: 250px;
            height: 250px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        /* Dashboard Cards */
        .dashboard-card {
            background: white;
            border-radius: 1.25rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            position: relative;
            overflow: hidden;
        }
        
        .dashboard-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
        }
        
        .dashboard-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            border-radius: 1.25rem 1.25rem 0 0;
        }
        
        .card-tanah::before {
            background: linear-gradient(90deg, #10b981, #34d399);
        }
        
        .card-udara::before {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }
        
        .card-icon {
            width: 80px;
            height: 80px;
            border-radius: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .dashboard-card:hover .card-icon {
            transform: scale(1.1) rotate(5deg);
        }
        
        .card-tanah .card-icon {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        }
        
        .card-udara .card-icon {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 0.5rem;
        }
        
        .card-description {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }
        
        .card-arrow {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #059669;
            font-weight: 600;
            font-size: 0.875rem;
            transition: gap 0.3s ease;
        }
        
        .dashboard-card:hover .card-arrow {
            gap: 0.75rem;
        }
        
        /* Time Display */
        .time-display {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 1rem;
            padding: 0.75rem 1.25rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Quick Stats */
        .quick-stat {
            background: white;
            border-radius: 1rem;
            padding: 1.25rem;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #059669, #0d9488);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50 min-h-screen">
    
    <?php include '../header.php'; ?>
    
    <main class="max-w-6xl mx-auto px-4 py-8">
        
        <!-- Hero Section -->
        <div class="hero-section fade-in">
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold mb-2">
                            Selamat Datang, <?= htmlspecialchars($username) ?>! 👋
                        </h1>
                        <p class="text-emerald-100 text-lg">
                            Pantau greenhouse Anda secara real-time dengan data terkini.
                        </p>
                    </div>
                    <div class="time-display">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span id="live-time" class="font-medium"><?= date('d M Y, H:i') ?> WITA</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8 fade-in fade-in-delay-1">
            <div class="quick-stat">
                <div class="stat-value">4</div>
                <div class="stat-label">Total Device</div>
            </div>
            <div class="quick-stat">
                <div class="stat-value" style="background: linear-gradient(135deg, #10b981, #34d399); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">●</div>
                <div class="stat-label">Status Online</div>
            </div>
            <div class="quick-stat">
                <div class="stat-value">2</div>
                <div class="stat-label">Sensor Tanah</div>
            </div>
            <div class="quick-stat">
                <div class="stat-value">2</div>
                <div class="stat-label">Sensor Udara</div>
            </div>
        </div>
        
        <!-- Dashboard Cards -->
        <h2 class="text-xl font-bold text-gray-800 mb-4 fade-in fade-in-delay-2">Pilih Monitoring</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 fade-in fade-in-delay-2">
            <!-- Tanah Card -->
            <a href="tanah.php" class="dashboard-card card-tanah">
                <div class="card-icon">🌱</div>
                <h3 class="card-title">Kelembapan Tanah</h3>
                <p class="card-description">
                    Pantau kondisi kelembapan tanah dari 4 sensor ESP secara real-time. Data diperbarui setiap 10 detik.
                </p>
                <span class="card-arrow">
                    Lihat Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </span>
            </a>
            
            <!-- Udara Card -->
            <a href="udara.php" class="dashboard-card card-udara">
                <div class="card-icon">💨</div>
                <h3 class="card-title">Suhu & Kelembapan Udara</h3>
                <p class="card-description">
                    Monitor suhu dan kelembapan udara di dalam greenhouse. Dilengkapi chart interaktif.
                </p>
                <span class="card-arrow">
                    Lihat Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </span>
            </a>
        </div>
        
        <?php if ($is_admin): ?>
        <!-- Admin Quick Actions -->
        <h2 class="text-xl font-bold text-gray-800 mb-4 mt-8 fade-in fade-in-delay-3">Aksi Cepat (Admin)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 fade-in fade-in-delay-3">
            <a href="transkripdata.php" class="flex items-center gap-3 p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all hover:-translate-y-1">
                <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center text-xl">📄</div>
                <div>
                    <div class="font-semibold text-gray-800">Transkrip Tanah</div>
                    <div class="text-xs text-gray-500">Lihat data detail</div>
                </div>
            </a>
            <a href="transkrip_data_udara.php" class="flex items-center gap-3 p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all hover:-translate-y-1">
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center text-xl">📊</div>
                <div>
                    <div class="font-semibold text-gray-800">Transkrip Udara</div>
                    <div class="text-xs text-gray-500">Lihat data detail</div>
                </div>
            </a>
            <a href="history.php" class="flex items-center gap-3 p-4 bg-white rounded-xl shadow-sm hover:shadow-md transition-all hover:-translate-y-1">
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center text-xl">📈</div>
                <div>
                    <div class="font-semibold text-gray-800">Riwayat Data</div>
                    <div class="text-xs text-gray-500">Analisis historis</div>
                </div>
            </a>
        </div>
        <?php endif; ?>
        
    </main>
    
    <script>
        // Live Time Update
        function updateTime() {
            const now = new Date();
            const options = { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: false };
            document.getElementById('live-time').textContent = now.toLocaleDateString('id-ID', options) + ' WITA';
        }
        setInterval(updateTime, 1000);
    </script>
</body>
</html>
