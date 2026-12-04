<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';

use App\Config\Database;

$db = (new Database())->getConnection();
$kodeInput = $_GET['kode'] ?? "LYN-001' OR '1'='1";

// AMAN: menggunakan prepared statement & parameter terikat (:kode)
$sql = 'SELECT id, kode_layanan, nama_pemohon, jenis_layanan, status_proses FROM layanan_publik WHERE kode_layanan = :kode';
$stmt = $db->prepare($sql);
$stmt->execute([':kode' => $kodeInput]);
$results = $stmt->fetchAll();

echo "<h3>Pembuktian Versi PDO Aman (Prepared Statement)</h3>";
echo "<p><strong>Input kode (payload SQLi):</strong> " . htmlspecialchars($kodeInput) . "</p>";
echo "<pre>" . htmlspecialchars($sql) . "</pre>";
echo "<p>Payload <code>' OR '1'='1</code> diperlakukan sebagai nilai literal string, bukan perintah SQL. Baris terambil: <strong>" . count($results) . "</strong></p>";
echo "<pre>" . htmlspecialchars(print_r($results, true)) . "</pre>";

