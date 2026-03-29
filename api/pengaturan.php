<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

// POST - Update profil usaha
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $nama_usaha = trim($_POST['nama_usaha'] ?? '');
        $jenis_usaha = trim($_POST['jenis_usaha'] ?? '');

        if (empty($nama_usaha) || empty($jenis_usaha)) {
            echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
            exit;
        }

        $stmt = $pdo->prepare("UPDATE settings SET nama_usaha = ?, jenis_usaha = ? WHERE id = 1");
        $stmt->execute([$nama_usaha, $jenis_usaha]);

        echo json_encode(['success' => true, 'message' => 'Profil usaha berhasil diperbarui']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal memperbarui profil: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
