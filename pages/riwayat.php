<?php
require_once __DIR__ . '/../config/database.php';
require_once ROOT_PATH . 'includes/header.php';

// Get all transactions with kategori
$stmtTrx = $pdo->query("
    SELECT t.*, c.nama as kategori_nama 
    FROM transactions t 
    JOIN categories c ON t.kategori_id = c.id 
    ORDER BY t.tanggal DESC, t.id DESC
");
$transactions = $stmtTrx->fetchAll();
?>

<div class="page-section">
    <div class="section-header-page">
        <h2>Riwayat Transaksi</h2>
        <p>Lihat semua transaksi yang telah tercatat.</p>
    </div>

    <div class="riwayat-card">
        <div class="riwayat-header">
            <h3>Riwayat Transaksi</h3>
            <div class="riwayat-controls">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Cari transaksi...">
                    <button class="btn btn-sm" onclick="searchTransactions()">Cari</button>
                </div>
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="semua">Semua</button>
                    <button class="filter-btn" data-filter="pemasukan">Pemasukan</button>
                    <button class="filter-btn" data-filter="pengeluaran">Pengeluaran</button>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="riwayatTable">
                <thead>
                    <tr>
                        <th>TANGGAL</th>
                        <th>TIPE</th>
                        <th>KATEGORI</th>
                        <th>KETERANGAN</th>
                        <th>JUMLAH</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($transactions)): ?>
                        <tr><td colspan="6" class="text-center">Belum ada data transaksi</td></tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $trx): ?>
                            <tr data-type="<?php echo $trx['tipe']; ?>">
                                <td><?php echo formatTanggal($trx['tanggal']); ?></td>
                                <td>
                                    <span class="type-badge <?php echo $trx['tipe'] == 'pemasukan' ? 'type-in' : 'type-out'; ?>">
                                        <i class="fas <?php echo $trx['tipe'] == 'pemasukan' ? 'fa-arrow-up' : 'fa-arrow-down'; ?>"></i>
                                        <?php echo ucfirst($trx['tipe']); ?>
                                    </span>
                                </td>
                                <td><span class="badge <?php echo $trx['tipe'] == 'pemasukan' ? 'badge-green' : 'badge-red'; ?>"><?php echo htmlspecialchars($trx['kategori_nama']); ?></span></td>
                                <td><?php echo htmlspecialchars($trx['keterangan'] ?? '-'); ?></td>
                                <td class="<?php echo $trx['tipe'] == 'pemasukan' ? 'text-green' : 'text-red'; ?>">
                                    <?php echo $trx['tipe'] == 'pemasukan' ? '+' : '-'; ?><?php echo formatRupiah($trx['jumlah']); ?>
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

<?php require_once ROOT_PATH . 'includes/footer.php'; ?>
