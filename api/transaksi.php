<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

// POST - Tambah transaksi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tipe = $_POST['tipe'] ?? '';
        $jumlah = $_POST['jumlah'] ?? 0;
        $kategori_id = $_POST['kategori_id'] ?? 0;
        $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
        $keterangan = $_POST['keterangan'] ?? '';

        if (!in_array($tipe, ['pemasukan', 'pengeluaran']) || $jumlah <= 0 || $kategori_id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO transactions (tipe, jumlah, kategori_id, tanggal, keterangan) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$tipe, $jumlah, $kategori_id, $tanggal, $keterangan]);

        echo json_encode(['success' => true, 'message' => 'Transaksi berhasil ditambahkan', 'id' => $pdo->lastInsertId()]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menambahkan transaksi: ' . $e->getMessage()]);
    }
    exit;
}

// DELETE - Hapus transaksi
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    try {
        parse_str(file_get_contents('php://input'), $data);
        $id = $data['id'] ?? $_GET['id'] ?? 0;

        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Transaksi berhasil dihapus']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus transaksi: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
