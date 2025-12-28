<?php
// Deteksi halaman saat ini
$current_page = basename($_SERVER['PHP_SELF']);

// Tentukan link transkrip data sesuai halaman dashboard
if ($current_page == 'udara.php') {
    $transkrip_link = 'transkrip_data_udara.php';
} elseif ($current_page == 'tanah.php') {
    $transkrip_link = 'transkripdata.php';
} else {
    $transkrip_link = 'transkripdata.php';
}

// Cek role untuk menu
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="../cabbage.png" type="image/png" />
    <title>Greenhouse Monitoring</title>
    <link rel="stylesheet" href="../assets/css/shared-styles.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Mobile Menu Slide Animation */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform 0.3s ease-in-out;
        }
        .mobile-menu.open {
            transform: translateX(0);
        }
        .menu-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease-in-out;
        }
        .menu-overlay.open {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>
<body>

<!-- Premium Navbar -->
<header class="premium-navbar">
    <div class="max-w-7xl mx-auto px-4 py-3">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <a href="../pages/dashboard.php" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-500 flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:shadow-emerald-500/50 transition-all duration-300">
                    <span class="text-white text-xl">🌿</span>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-gray-800 group-hover:text-emerald-600 transition-colors">Greenhouse</h1>
                    <p class="text-xs text-gray-500 -mt-1">Monitoring System</p>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-1">
                <a href="../pages/dashboard.php" class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
                    <span>🏠</span> Dashboard
                </a>
                <a href="../pages/tanah.php" class="nav-link <?= $current_page == 'tanah.php' ? 'active' : '' ?>">
                    <span>🌱</span> Tanah
                </a>
                <a href="../pages/udara.php" class="nav-link <?= $current_page == 'udara.php' ? 'active' : '' ?>">
                    <span>💨</span> Udara
                </a>
                <?php if ($is_admin): ?>
                <a href="<?= $transkrip_link ?>" class="nav-link <?= strpos($current_page, 'transkrip') !== false ? 'active' : '' ?>">
                    <span>📄</span> Transkrip
                </a>
                <a href="../pages/history.php" class="nav-link <?= $current_page == 'history.php' ? 'active' : '' ?>">
                    <span>📊</span> Riwayat
                </a>
                <?php endif; ?>
            </nav>

            <!-- User Menu & Logout -->
            <div class="hidden md:flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-semibold text-sm shadow-md">
                        <?= strtoupper(substr($username, 0, 1)) ?>
                    </div>
                    <span class="text-sm font-medium text-gray-700"><?= htmlspecialchars($username) ?></span>
                </div>
                <a href="../auth/logout.php" class="flex items-center gap-2 px-4 py-2 rounded-xl text-red-500 hover:bg-red-50 font-medium transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="md:hidden w-10 h-10 rounded-xl bg-gray-100 hover:bg-gray-200 flex items-center justify-center transition-colors">
                <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div id="menu-overlay" class="menu-overlay fixed inset-0 bg-black/50 z-40 md:hidden"></div>

<!-- Mobile Menu Sidebar -->
<div id="mobile-menu" class="mobile-menu fixed top-0 right-0 h-full w-72 bg-white shadow-2xl z-50 md:hidden">
    <div class="p-5">
        <!-- Close Button -->
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-teal-500 flex items-center justify-center text-white font-semibold text-sm">
                    <?= strtoupper(substr($username, 0, 1)) ?>
                </div>
                <span class="font-medium text-gray-700"><?= htmlspecialchars($username) ?></span>
            </div>
            <button id="close-menu-btn" class="w-8 h-8 rounded-lg bg-gray-100 hover:bg-gray-200 flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Mobile Nav Links -->
        <nav class="space-y-2">
            <a href="../pages/dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 transition-colors <?= $current_page == 'dashboard.php' ? 'bg-emerald-50 text-emerald-600' : '' ?>">
                <span class="text-xl">🏠</span>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="../pages/tanah.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 transition-colors <?= $current_page == 'tanah.php' ? 'bg-emerald-50 text-emerald-600' : '' ?>">
                <span class="text-xl">🌱</span>
                <span class="font-medium">Kelembapan Tanah</span>
            </a>
            <a href="../pages/udara.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 transition-colors <?= $current_page == 'udara.php' ? 'bg-emerald-50 text-emerald-600' : '' ?>">
                <span class="text-xl">💨</span>
                <span class="font-medium">Suhu & Kelembapan Udara</span>
            </a>
            <?php if ($is_admin): ?>
            <a href="<?= $transkrip_link ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 transition-colors <?= strpos($current_page, 'transkrip') !== false ? 'bg-emerald-50 text-emerald-600' : '' ?>">
                <span class="text-xl">📄</span>
                <span class="font-medium">Transkrip Data</span>
            </a>
            <a href="../pages/history.php" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-emerald-50 text-gray-700 hover:text-emerald-600 transition-colors <?= $current_page == 'history.php' ? 'bg-emerald-50 text-emerald-600' : '' ?>">
                <span class="text-xl">📊</span>
                <span class="font-medium">Riwayat Data</span>
            </a>
            <?php endif; ?>
        </nav>

        <!-- Logout Button -->
        <div class="absolute bottom-8 left-5 right-5">
            <a href="../auth/logout.php" class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl bg-red-50 text-red-500 hover:bg-red-100 font-medium transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Keluar
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const closeMenuBtn = document.getElementById('close-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuOverlay = document.getElementById('menu-overlay');

    function openMenu() {
        mobileMenu.classList.add('open');
        menuOverlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeMenu() {
        mobileMenu.classList.remove('open');
        menuOverlay.classList.remove('open');
        document.body.style.overflow = '';
    }

    mobileMenuBtn.addEventListener('click', openMenu);
    closeMenuBtn.addEventListener('click', closeMenu);
    menuOverlay.addEventListener('click', closeMenu);
});
</script>
