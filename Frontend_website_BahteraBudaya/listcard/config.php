<?php
require_once 'config.php';
// Gunakan pengecekan agar tidak error saat di-include berulang kali
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/websiteQ/websiteQ/Frontend_website_BahteraBudaya/');
}

if (!function_exists('asset')) {
    function asset($path) {
        return BASE_URL . $path;
    }
}

$host = 'localhost';
$db   = 'db_bahtera';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Jangan kirim header JSON di sini jika sedang membuka halaman web biasa
    die("Koneksi database gagal: " . $e->getMessage());
}

function jsonResponse($success, $message, $data = []) {
    header('Content-Type: application/json'); // Pindahkan header ke sini saja
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}
?>