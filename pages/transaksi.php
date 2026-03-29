<?php
require_once __DIR__ . '/../config/database.php';
require_once ROOT_PATH . 'includes/header.php';

/** @var PDO $pdo */
/** @var string $currentMonth */
/** @var string $currentYear */
/** @var string $today */

// Active tab from URL
$activeTab = $_GET['tab'] ?? 'pemasukan';
if (!in_array($activeTab, ['pemasukan', 'pengeluaran'])) $activeTab = 'pemasukan';

// Get categories
$stmtCatIn = $pdo->query("SELECT * FROM categories WHERE tipe = 'pemasukan' ORDER BY nama");
$categoriesPemasukan = $stmtCatIn->fetchAll();

$stmtCatOut = $pdo->query("SELECT * FROM categories WHERE tipe = 'pengeluaran' ORDER BY nama");
$categoriesPengeluaran = $stmtCatOut->fetchAll();

// Get monthly totals
$stmtMonthIn = $pdo->prepare("SELECT COALESCE(SUM(jumlah), 0) as total, COUNT(*) as count FROM transactions WHERE tipe = 'pemasukan' AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?");
$stmtMonthIn->execute([$currentMonth, $currentYear]);
$monthPemasukan = $stmtMonthIn->fetch();

$stmtMonthOut = $pdo->prepare("SELECT COALESCE(SUM(jumlah), 0) as total, COUNT(*) as count FROM transactions WHERE tipe = 'pengeluaran' AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?");
$stmtMonthOut->execute([$currentMonth, $currentYear]);
$monthPengeluaran = $stmtMonthOut->fetch();

// Get transactions for active tab
$stmtTrx = $pdo->prepare("
    SELECT t.*, c.nama as kategori_nama 
    FROM transactions t 
    JOIN categories c ON t.kategori_id = c.id 
    WHERE t.tipe = ? 
    ORDER BY t.tanggal DESC, t.id DESC
");
$stmtTrx->execute([$activeTab]);
$transactions = $stmtTrx->fetchAll();
?>

<div class="page-section">
    <div class="section-header-page">
        <h2>Transaksi</h2>
        <p>Catat semua pemasukan dan pengeluaran usaha Anda di sini.</p>
    </div>

    <div class="income-grid">
        <div class="form-section">
            <!-- Form Tambah Transaksi -->
            <div class="form-card">
                <h3>Tambah Transaksi</h3>
                <form id="transaksiForm" class="transaction-form">
                    <input type="hidden" name="tipe" id="transaksiTipe" value="<?php echo $activeTab; ?>">
                    <div class="type-toggle">
                        <button type="button" class="toggle-btn <?php echo $activeTab === 'pemasukan' ? 'active' : ''; ?>" data-type="pemasukan" id="togglePemasukan">
                            <i class="fas fa-plus"></i> Pemasukan
                        </button>
                        <button type="button" class="toggle-btn <?php echo $activeTab === 'pengeluaran' ? 'active btn-danger-toggle' : ''; ?>" data-type="pengeluaran" id="togglePengeluaran">
                            <i class="fas fa-minus"></i> Pengeluaran
                        </button>
                    </div>

                    <div class="form-group">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="jumlah" placeholder="Masukkan jumlah" required>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori_id" id="transaksiKategori" required>
                            <option value="">Pilih kategori</option>
                            <?php foreach ($categoriesPemasukan as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" data-type="pemasukan" <?php echo $activeTab !== 'pemasukan' ? 'style="display:none"' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama']); ?>
                                </option>
                            <?php endforeach; ?>
                            <?php foreach ($categoriesPengeluaran as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>" data-type="pengeluaran" <?php echo $activeTab !== 'pengeluaran' ? 'style="display:none"' : ''; ?>>
                                    <?php echo htmlspecialchars($cat['nama']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="<?php echo $today; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" placeholder="Tambahkan keterangan (opsional)" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn <?php echo $activeTab === 'pemasukan' ? 'btn-primary' : 'btn-danger'; ?> btn-full" id="transaksiSubmitBtn">
                        <?php echo $activeTab === 'pemasukan' ? '+ Tambah Pemasukan' : '- Tambah Pengeluaran'; ?>
                    </button>
                </form>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="history-card">
                <div class="history-tabs">
                    <a href="transaksi.php?tab=pemasukan" class="history-tab <?php echo $activeTab === 'pemasukan' ? 'active tab-green' : ''; ?>">
                        <i class="fas fa-arrow-up"></i> Pemasukan
                    </a>
                    <a href="transaksi.php?tab=pengeluaran" class="history-tab <?php echo $activeTab === 'pengeluaran' ? 'active tab-red' : ''; ?>">
                        <i class="fas fa-arrow-down"></i> Pengeluaran
                    </a>
                </div>

                <h3>Riwayat <?php echo ucfirst($activeTab); ?></h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>TANGGAL</th>
                                <th>KATEGORI</th>
                                <th>KETERANGAN</th>
                                <th>JUMLAH</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($transactions)): ?>
                                <tr><td colspan="5" class="text-center">Belum ada data <?php echo $activeTab; ?></td></tr>
                            <?php else: ?>
                                <?php foreach ($transactions as $trx): ?>
                                    <tr>
                                        <td><?php echo formatTanggal($trx['tanggal']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $activeTab === 'pemasukan' ? 'badge-green' : 'badge-red'; ?>">
                                                <?php echo htmlspecialchars($trx['kategori_nama']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($trx['keterangan'] ?? '-'); ?></td>
                                        <td class="<?php echo $activeTab === 'pemasukan' ? 'text-green' : 'text-red'; ?>">
                                            <?php echo $activeTab === 'pemasukan' ? '+' : '-'; ?><?php echo formatRupiah($trx['jumlah']); ?>
                                        </td>
                                        <td>
                                            <button class="btn btn-danger btn-sm btn-delete" data-id="<?php echo $trx['id']; ?>">Hapus</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Stats -->
        <div class="side-stats">
            <div class="stat-card stat-green" style="margin-bottom: 16px;">
                <h4>Pemasukan Bulan Ini</h4>
                <h2><?php echo formatRupiah($monthPemasukan['total']); ?></h2>
                <p><?php echo $monthPemasukan['count']; ?> transaksi</p>
            </div>
            <div class="stat-card stat-red">
                <h4>Pengeluaran Bulan Ini</h4>
                <h2><?php echo formatRupiah($monthPengeluaran['total']); ?></h2>
                <p><?php echo $monthPengeluaran['count']; ?> transaksi</p>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'includes/footer.php'; ?>
