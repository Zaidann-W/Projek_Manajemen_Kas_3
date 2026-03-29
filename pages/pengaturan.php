<?php
require_once __DIR__ . '/../config/database.php';
require_once ROOT_PATH . 'includes/header.php';

// Get categories grouped by type
$stmtCatIn = $pdo->query("SELECT * FROM categories WHERE tipe = 'pemasukan' ORDER BY nama");
$categoriesPemasukan = $stmtCatIn->fetchAll();

$stmtCatOut = $pdo->query("SELECT * FROM categories WHERE tipe = 'pengeluaran' ORDER BY nama");
$categoriesPengeluaran = $stmtCatOut->fetchAll();
?>

<div class="page-section">
    <div class="section-header-page">
        <h2>Pengaturan</h2>
        <p>Kelola pengaturan aplikasi Anda di sini.</p>
    </div>

    <div class="settings-grid">
        <!-- Profil Usaha -->
        <div class="settings-card">
            <h3>Profil Usaha</h3>
            <form id="profilForm">
                <div class="form-group">
                    <label>Nama Usaha</label>
                    <input type="text" name="nama_usaha" value="<?php echo htmlspecialchars($settings['nama_usaha']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Jenis Usaha</label>
                    <input type="text" name="jenis_usaha" value="<?php echo htmlspecialchars($settings['jenis_usaha']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Simpan Perubahan</button>
            </form>
        </div>

        <!-- Kategori Transaksi -->
        <div class="settings-card">
            <h3>Kategori Transaksi</h3>
            <p class="text-muted">Kelola kategori pemasukan dan pengeluaran.</p>

            <div class="category-section">
                <h4>Pemasukan</h4>
                <div class="category-list" id="kategoriPemasukan">
                    <?php foreach ($categoriesPemasukan as $cat): ?>
                        <div class="category-item" data-id="<?php echo $cat['id']; ?>">
                            <span class="category-name"><?php echo htmlspecialchars($cat['nama']); ?></span>
                            <div class="category-actions">
                                <span class="badge badge-green">Pemasukan</span>
                                <button class="btn btn-danger btn-xs btn-delete-cat" data-id="<?php echo $cat['id']; ?>">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="category-section">
                <h4>Pengeluaran</h4>
                <div class="category-list" id="kategoriPengeluaran">
                    <?php foreach ($categoriesPengeluaran as $cat): ?>
                        <div class="category-item" data-id="<?php echo $cat['id']; ?>">
                            <span class="category-name"><?php echo htmlspecialchars($cat['nama']); ?></span>
                            <div class="category-actions">
                                <span class="badge badge-red">Pengeluaran</span>
                                <button class="btn btn-danger btn-xs btn-delete-cat" data-id="<?php echo $cat['id']; ?>">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="add-category">
                <h4>Tambah Kategori Baru</h4>
                <form id="addCategoryForm" class="add-category-form">
                    <input type="text" name="nama" placeholder="Nama kategori" required>
                    <select name="tipe" required>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                    <button type="submit" class="btn btn-primary">+ Tambah</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once ROOT_PATH . 'includes/footer.php'; ?>
