<?php
/**
 * KasKu - Database Configuration
 * Sesuaikan host, username, password sesuai environment Anda
 */

// Project root path (for file includes)
define('ROOT_PATH', dirname(__DIR__) . '/');

// Base URL (for links & assets in HTML)
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$projectRoot = $scriptDir;
// If we're in a subfolder like /pages/ or /auth/, go up one level
if (preg_match('/(\/pages|\/auth|\/api)$/i', $scriptDir)) {
    $projectRoot = dirname($scriptDir);
}
define('BASE_URL', $projectRoot . '/');

$host = 'localhost';
$dbname = 'kasku_db';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
} catch (PDOException $e) {
    die('Koneksi database gagal: ' . $e->getMessage());
}

/**
 * Helper function to format rupiah
 */
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Helper function to format date
 */
function formatTanggal($tanggal) {
    $bulan = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'
    ];
    $date = new DateTime($tanggal);
    $hari = $date->format('d');
    $bln = $bulan[(int)$date->format('m')];
    $tahun = $date->format('Y');
    return "$hari $bln $tahun";
}
