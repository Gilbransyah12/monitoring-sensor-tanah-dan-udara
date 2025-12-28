<?php
include '../koneksi.php';
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../pages/dashboard.php");
    exit();
}

$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : null;
$id_device = isset($_GET['device']) ? (int)$_GET['device'] : null;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;

$result = null;

if (isset($tanggal) && isset($id_device)) {
    $query = "SELECT * FROM data_udara WHERE DATE(waktu) = '$tanggal' AND id_device = $id_device ORDER BY waktu ASC";
    if ($limit) {
        $query .= " LIMIT $limit";
    }
    $result = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Data Udara - Greenhouse</title>
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <link rel="stylesheet" href="../assets/css/shared-styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Custom Navigation */
        .transkrip-nav {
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
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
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
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }
        
        .nav-link-logout {
            color: #ef4444;
        }
        
        .nav-link-logout:hover {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }
        
        /* Filter Section */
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
            min-width: 140px;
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
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        
        .filter-btn {
            padding: 0.75rem 1.5rem;
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            color: white;
            font-weight: 600;
            border-radius: 0.75rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 14px rgba(59, 130, 246, 0.4);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.5);
        }
        
        /* Export Buttons */
        .export-buttons {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        
        .export-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 0.75rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        
        .export-btn:hover {
            transform: translateY(-2px);
        }
        
        .export-pdf {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.4);
        }
        
        .export-csv {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);
        }
        
        /* Table Card */
        .table-card {
            background: white;
            border-radius: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .table-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .table-title {
            font-weight: 700;
            color: #1e293b;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .table-count {
            font-size: 0.875rem;
            color: #64748b;
        }
        
        .table-wrapper {
            overflow-x: auto;
            max-height: 600px;
            overflow-y: auto;
        }
        
        .premium-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .premium-table thead {
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .premium-table th {
            background: linear-gradient(135deg, #3b82f6, #06b6d4);
            color: white;
            padding: 1rem;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: left;
            white-space: nowrap;
        }
        
        .premium-table td {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.9rem;
            color: #374151;
        }
        
        .premium-table tbody tr {
            transition: background 0.15s ease;
        }
        
        .premium-table tbody tr:hover {
            background: rgba(59, 130, 246, 0.05);
        }
        
        .premium-table tbody tr:nth-child(even) {
            background: #fafafa;
        }
        
        .premium-table tbody tr:nth-child(even):hover {
            background: rgba(59, 130, 246, 0.08);
        }
        
        /* Badge Styles */
        .device-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .device-badge-3 { background: #ede9fe; color: #6d28d9; }
        .device-badge-4 { background: #cffafe; color: #0891b2; }
        
        .suhu-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #fef3c7, #fef9c3);
            color: #dc2626;
        }
        
        .kelembapan-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #dbeafe, #e0f2fe);
            color: #2563eb;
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
        
        /* Mobile menu */
        @media (max-width: 768px) {
            .nav-links { display: none; }
            .nav-links.show {
                display: flex;
                width: 100%;
                flex-direction: column;
                margin-top: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-cyan-50 to-teal-50 min-h-screen">
    
    <!-- Navigation -->
    <div class="max-w-7xl mx-auto px-4 pt-6">
        <nav class="transkrip-nav">
            <div class="nav-brand">
                <div class="nav-brand-icon">💨</div>
                <div>
                    <div class="font-bold text-gray-800">Greenhouse</div>
                    <div class="text-xs text-gray-500">Transkrip Data Udara</div>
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
                <a href="history.php" class="nav-link-item">📊 Riwayat</a>
                <a href="../auth/logout.php" class="nav-link-item nav-link-logout">Logout</a>
            </div>
        </nav>
    </div>
    
    <main class="max-w-7xl mx-auto px-4 py-4">
        
        <!-- Page Header -->
        <div class="page-header-section fade-in">
            <h1 class="page-title">
                <span>🌡️</span>
                Transkrip Data Suhu & Kelembapan Udara
            </h1>
            <p class="page-subtitle">Data detail dari sensor DHT (ESP3 & ESP4)</p>
        </div>
        
        <!-- Filter Card -->
        <div class="filter-card fade-in fade-in-delay-1">
            <form method="get" class="filter-form">
                <div class="filter-group">
                    <label for="tanggal" class="filter-label">Tanggal</label>
                    <input type="date" name="tanggal" id="tanggal" value="<?= $tanggal ?>" class="filter-input">
                </div>
                <div class="filter-group">
                    <label for="device" class="filter-label">Device</label>
                    <select name="device" id="device" class="filter-input">
                        <?php foreach ([3, 4] as $i): ?>
                            <option value="<?= $i ?>" <?= $id_device == $i ? 'selected' : '' ?>>ESP <?= $i ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="limit" class="filter-label">Jumlah Data</label>
                    <select name="limit" id="limit" class="filter-input">
                        <option value="">Semua</option>
                        <option value="50" <?= $limit == 50 ? 'selected' : '' ?>>50</option>
                        <option value="100" <?= $limit == 100 ? 'selected' : '' ?>>100</option>
                        <option value="200" <?= $limit == 200 ? 'selected' : '' ?>>200</option>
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
        
        <!-- Export Buttons -->
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <div class="export-buttons fade-in fade-in-delay-2">
            <a href="../export_pdf_udara.php?tanggal=<?= $tanggal ?>&device=<?= $id_device ?>&limit=<?= $limit ?>" class="export-btn export-pdf">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download PDF
            </a>
            <a href="../export_csv_udara.php?tanggal=<?= $tanggal ?>&device=<?= $id_device ?>&limit=<?= $limit ?>" class="export-btn export-csv">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Download CSV
            </a>
        </div>
        <?php endif; ?>
        
        <!-- Table Card -->
        <div class="table-card fade-in fade-in-delay-2">
            <div class="table-header">
                <div class="table-title">
                    <span>📋</span>
                    Data Suhu & Kelembapan
                </div>
                <?php if ($result): ?>
                <div class="table-count">
                    <?= mysqli_num_rows($result) ?> data ditemukan
                </div>
                <?php endif; ?>
            </div>
            
            <div class="table-wrapper">
                <table class="premium-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Device</th>
                            <th>Suhu</th>
                            <th>Kelembapan Udara</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php mysqli_data_seek($result, 0); ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td class="font-medium">#<?= $row['id'] ?></td>
                                    <td>
                                        <span class="device-badge device-badge-<?= $row['id_device'] ?>">
                                            ESP <?= $row['id_device'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="suhu-badge">
                                            🌡️ <?= round($row['suhu']) ?>°C
                                        </span>
                                    </td>
                                    <td>
                                        <span class="kelembapan-badge">
                                            💧 <?= round($row['kelembapan_udara']) ?>%
                                        </span>
                                    </td>
                                    <td class="text-gray-500"><?= $row['waktu'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <div class="empty-state-icon">📭</div>
                                    <?php if ($tanggal && $id_device): ?>
                                        <p>Data tidak ditemukan untuk tanggal dan device ini.</p>
                                    <?php else: ?>
                                        <p>Silakan pilih tanggal dan device untuk menampilkan data.</p>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-toggle').addEventListener('click', () => {
            document.getElementById('nav-links').classList.toggle('show');
        });
    </script>
</body>
</html>