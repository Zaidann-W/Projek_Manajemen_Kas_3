<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');
require_once ROOT_PATH . 'config/auth.php';
requireLogin();

// Get settings
$stmtSettings = $pdo->query("SELECT * FROM settings LIMIT 1");
$settings = $stmtSettings->fetch();

// Get current date
$today = date('Y-m-d');
$currentMonth = date('m');
$currentYear = date('Y');

// Get current user
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasKu - <?php echo ucfirst($current_page == 'index' ? 'Dashboard' : $current_page); ?></title>
    <meta name="description" content="KasKu - Aplikasi Manajemen Kas UMKM">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>const BASE_URL = '<?php echo BASE_URL; ?>';</script>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="brand-text">
                <h2>KasKu</h2>
                <p>Manajemen Kas UMKM</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-label">MENU</span>
            <a href="<?php echo BASE_URL; ?>index.php" class="nav-item <?php echo $current_page == 'index' ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo BASE_URL; ?>pages/transaksi.php" class="nav-item <?php echo $current_page == 'transaksi' ? 'active' : ''; ?>">
                <i class="fas fa-exchange-alt"></i>
                <span>Transaksi</span>
            </a>
            <a href="<?php echo BASE_URL; ?>pages/riwayat.php" class="nav-item <?php echo $current_page == 'riwayat' ? 'active' : ''; ?>">
                <i class="fas fa-clock"></i>
                <span>Riwayat</span>
            </a>
            <a href="<?php echo BASE_URL; ?>pages/pengaturan.php" class="nav-item <?php echo $current_page == 'pengaturan' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="monthly-stats">
                <h4>Total Transaksi Bulan Ini</h4>
                <?php
                $stmtCount = $pdo->prepare("SELECT COUNT(*) as total FROM transactions WHERE MONTH(tanggal) = ? AND YEAR(tanggal) = ?");
                $stmtCount->execute([$currentMonth, $currentYear]);
                $totalTrx = $stmtCount->fetch()['total'];
                ?>
                <p><?php echo $totalTrx; ?> Transaksi</p>
            </div>
            <div class="sidebar-user">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($currentUser['nama'] ?? 'User'); ?></span>
                </div>
                <a href="<?php echo BASE_URL; ?>auth/logout.php" class="logout-btn" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <header class="top-bar">
            <div class="top-bar-left">
                <button class="hamburger-btn" id="hamburgerBtn" title="Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title">
                    <h1><?php echo ucfirst($current_page == 'index' ? 'Dashboard' : $current_page); ?></h1>
                    <p><?php
                        $hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                        $bulan = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                        echo $hari[date('w')] . ', ' . date('d') . ' ' . $bulan[(int)date('m')] . ' ' . date('Y');
                    ?></p>
                </div>
            </div>
            
        </header>

        <!-- Page Content -->
        <div class="page-content">
