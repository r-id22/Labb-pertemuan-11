<?php
// HANYA UNTUK SIMULASI KEAMANAN (RENTAN SQL INJECTION)
require_once __DIR__ . '/../config/Database.php';

use App\Config\Database;

$db = (new Database())->getConnection();
$kodeInput = $_GET['kode'] ?? "LYN-001' OR '1'='1";

// RENTAN: input pengguna digabung langsung ke query SQL
$rawQuery = "SELECT id, kode_layanan, nama_pemohon, jenis_layanan, status_proses FROM layanan_publik WHERE kode_layanan = '" . $kodeInput . "'";

echo "<h3>Simulasi Rentan SQL Injection</h3>";
echo "<p><strong>Input kode:</strong> " . htmlspecialchars($kodeInput) . "</p>";
echo "<pre>" . htmlspecialchars($rawQuery) . "</pre>";

try {
    $results = $db->query($rawQuery)->fetchAll();
    echo "<p>Jumlah baris terambil: <strong>" . count($results) . "</strong></p>";
    echo "<pre>" . htmlspecialchars(print_r($results, true)) . "</pre>";
} catch (Throwable $e) {
    echo "<p style='color:red;'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
