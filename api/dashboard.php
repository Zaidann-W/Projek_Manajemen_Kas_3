<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

// GET - Data chart arus kas
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $month = $_GET['month'] ?? date('m');
        $year = $_GET['year'] ?? date('Y');

        // Get daily pemasukan for the month
        $stmtIn = $pdo->prepare("
            SELECT DATE(tanggal) as date, SUM(jumlah) as total
            FROM transactions 
            WHERE tipe = 'pemasukan' AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
            GROUP BY DATE(tanggal)
            ORDER BY DATE(tanggal)
        ");
        $stmtIn->execute([$month, $year]);
        $pemasukan = $stmtIn->fetchAll();

        // Get daily pengeluaran for the month
        $stmtOut = $pdo->prepare("
            SELECT DATE(tanggal) as date, SUM(jumlah) as total
            FROM transactions 
            WHERE tipe = 'pengeluaran' AND MONTH(tanggal) = ? AND YEAR(tanggal) = ?
            GROUP BY DATE(tanggal)
            ORDER BY DATE(tanggal)
        ");
        $stmtOut->execute([$month, $year]);
        $pengeluaran = $stmtOut->fetchAll();

        // Build date-based data
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);
        $labels = [];
        $dataPemasukan = [];
        $dataPengeluaran = [];

        // Create lookup arrays
        $pemasukanMap = [];
        foreach ($pemasukan as $p) {
            $pemasukanMap[$p['date']] = (float) $p['total'];
        }
        $pengeluaranMap = [];
        foreach ($pengeluaran as $p) {
            $pengeluaranMap[$p['date']] = (float) $p['total'];
        }

        // Build cumulative data
        $cumulativePemasukan = 0;
        $cumulativePengeluaran = 0;

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = sprintf('%s-%s-%02d', $year, str_pad($month, 2, '0', STR_PAD_LEFT), $i);
            $labels[] = $i;

            if (isset($pemasukanMap[$date])) {
                $cumulativePemasukan += $pemasukanMap[$date];
            }
            if (isset($pengeluaranMap[$date])) {
                $cumulativePengeluaran += $pengeluaranMap[$date];
            }

            $dataPemasukan[] = $cumulativePemasukan;
            $dataPengeluaran[] = $cumulativePengeluaran;
        }

        echo json_encode([
            'success' => true,
            'labels' => $labels,
            'pemasukan' => $dataPemasukan,
            'pengeluaran' => $dataPengeluaran
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan']);
