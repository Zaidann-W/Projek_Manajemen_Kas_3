<?php
require_once __DIR__ . '/config/database.php';
require_once ROOT_PATH . 'includes/header.php';

// Get total saldo (pemasukan - pengeluaran)
$stmtSaldo = $pdo->query("
    SELECT 
        COALESCE(SUM(CASE WHEN tipe = 'pemasukan' THEN jumlah ELSE 0 END), 0) as total_pemasukan,
        COALESCE(SUM(CASE WHEN tipe = 'pengeluaran' THEN jumlah ELSE 0 END), 0) as total_pengeluaran
    FROM transactions
");
$saldo = $stmtSaldo->fetch();
$totalPemasukan = $saldo['total_pemasukan'];
$totalPengeluaran = $saldo['total_pengeluaran'];
$totalSaldo = $totalPemasukan - $totalPengeluaran;

// Get monthly pemasukan
$stmtMonthIn = $pdo->prepare("
    SELECT COALESCE(SUM(jumlah), 0) as total 
    FROM transactions 
    WHERE tipe = 'pemasukan' AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
");
$stmtMonthIn->execute([$currentMonth, $currentYear]);
$monthlyPemasukan = $stmtMonthIn->fetch()['total'];

// Get monthly pengeluaran
$stmtMonthOut = $pdo->prepare("
    SELECT COALESCE(SUM(jumlah), 0) as total 
    FROM transactions 
    WHERE tipe = 'pengeluaran' AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
");
$stmtMonthOut->execute([$currentMonth, $currentYear]);
$monthlyPengeluaran = $stmtMonthOut->fetch()['total'];
?>

<!-- Summary Cards -->
<div class="summary-cards">
    <div class="card card-saldo">
        <div class="card-info">
            <span class="card-label">Total Saldo</span>
            <h2 class="card-value"><?php echo formatRupiah($totalSaldo); ?></h2>
            <span class="card-sub">Saldo keseluruhan all time</span>
        </div>
        <div class="card-icon icon-saldo">
            <i class="fas fa-wallet"></i>
        </div>
    </div>
    <div class="card card-pemasukan">
        <div class="card-info">
            <span class="card-label">Total Pemasukan</span>
            <h2 class="card-value text-green"><?php echo formatRupiah($monthlyPemasukan); ?></h2>
            <span class="card-sub">Bulan ini</span>
        </div>
        <div class="card-icon icon-pemasukan">
            <i class="fas fa-arrow-trend-up"></i>
        </div>
    </div>
    <div class="card card-pengeluaran">
        <div class="card-info">
            <span class="card-label">Total Pengeluaran</span>
            <h2 class="card-value text-red"><?php echo formatRupiah($monthlyPengeluaran); ?></h2>
            <span class="card-sub">Bulan ini</span>
        </div>
        <div class="card-icon icon-pengeluaran">
            <i class="fas fa-arrow-right-arrow-left"></i>
        </div>
    </div>
</div>

<!-- Chart Full Width -->
<div class="chart-section">
    <div class="section-header">
        <h3>Arus Kas</h3>
        <div class="chart-legend">
            <span class="legend-item"><span class="legend-dot dot-green"></span> Pemasukan</span>
            <span class="legend-item"><span class="legend-dot dot-red"></span> Pengeluaran</span>
        </div>
    </div>
    <div class="chart-container">
        <canvas id="arusKasChart"></canvas>
    </div>
</div>

<?php require_once ROOT_PATH . 'includes/footer.php'; ?>
