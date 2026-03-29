<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

// POST - Tambah kategori
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama = trim($_POST['nama'] ?? '');
        $tipe = $_POST['tipe'] ?? '';

        if (empty($nama) || !in_array($tipe, ['pemasukan', 'pengeluaran'])) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
            exit;
        }

        // Check if category already exists
        $stmtCheck = $pdo->prepare("SELECT id FROM categories WHERE nama = ? AND tipe = ?");
        $stmtCheck->execute([$nama, $tipe]);
        if ($stmtCheck->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Kategori sudah ada']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO categories (nama, tipe) VALUES (?, ?)");
        $stmt->execute([$nama, $tipe]);

        echo json_encode([
            'success' => true,
            'message' => 'Kategori berhasil ditambahkan',
            'id' => $pdo->lastInsertId(),
            'nama' => $nama,
            'tipe' => $tipe
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan kategori: ' . $e->getMessage()]);
    }
    exit;
}

// DELETE - Hapus kategori
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    try {
        parse_str(file_get_contents('php://input'), $data);
        $id = $data['id'] ?? $_GET['id'] ?? 0;

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }

        // Check if category is used
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) as count FROM transactions WHERE kategori_id = ?");
        $stmtCheck->execute([$id]);
        $count = $stmtCheck->fetch()['count'];

        if ($count > 0) {
            echo json_encode(['success' => false, 'message' => 'Kategori masih digunakan oleh ' . $count . ' transaksi']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Kategori berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Kategori tidak ditemukan']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus kategori: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
