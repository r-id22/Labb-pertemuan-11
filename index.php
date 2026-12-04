<?php
declare(strict_types=1);

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/src/LayananRepository.php';

use App\Config\Database;
use App\Repository\LayananRepository;

$message = '';
$error = '';

try {
    $pdo = (new Database())->getConnection();
    $repo = new LayananRepository($pdo);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? 'create';

        if ($action === 'create') {
            $newId = $repo->create([
                'kode_layanan'  => $_POST['kode_layanan'] ?? '',
                'nama_pemohon'  => $_POST['nama_pemohon'] ?? '',
                'jenis_layanan' => $_POST['jenis_layanan'] ?? '',
                'status_proses' => $_POST['status_proses'] ?? 'Menunggu',
                'biaya'         => $_POST['biaya'] ?? 0,
            ]);
            $message = "Data berhasil ditambahkan (ID: {$newId}).";
        } elseif ($action === 'update_status') {
            $id = (int) ($_POST['id'] ?? 0);
            $existing = $repo->getById($id);
            if ($existing) {
                $existing['status_proses'] = $_POST['status_proses'] ?? $existing['status_proses'];
                $repo->update($id, $existing);
                $message = "Status data ID {$id} berhasil diperbarui.";
            }
        } elseif ($action === 'delete') {
            $id = (int) ($_POST['id'] ?? 0);
            $repo->delete($id);
            $message = "Data ID {$id} berhasil dihapus.";
        }
    }

    $keyword = $_GET['q'] ?? '';
    $items = $repo->getAll($keyword);
} catch (Throwable $e) {
    $error = $e->getMessage();
    $items = [];
}

function e(string $val): string
{
    return htmlspecialchars($val, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 11 - Basis Data Berorientasi Objek (PDO)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; background: #f8fafc; color: #0f172a; }
        .container { max-width: 980px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        h1 { margin-top: 0; color: #0f766e; }
        .meta { background: #f1f5f9; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; }
        .alert-ok { background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        .alert-err { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 16px; }
        form.grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 24px; }
        input, select, button { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 14px; }
        button { background: #0f766e; color: #fff; border: none; cursor: pointer; font-weight: bold; }
        button:hover { background: #115e59; }
        button.btn-del { background: #dc2626; padding: 6px 10px; font-size: 12px; }
        button.btn-upd { background: #ea580c; padding: 6px 10px; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        th { background: #f1f5f9; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap; }
        .links a { margin-right: 12px; color: #0284c7; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h1>Lab Pertemuan 11: Basis Data Berorientasi Objek dengan PDO</h1>
    <div class="meta">
        <strong>Nama:</strong> Rahmansyah | <strong>NIM:</strong> 24.24.032255<br>
        <strong>Prodi:</strong> Pendidikan Teknologi Informasi — Fakultas Bahasa Ilmu Pengetahuan dan Teknologi, Universitas Muhammadiyah Palangkaraya
    </div>

    <div class="links" style="margin-bottom: 16px;">
        <a href="demo/vulnerable_demo.php">Uji Versi Rentan SQLi</a>
        <a href="demo/pdo_secure_demo.php">Bukti Versi PDO Aman</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert-ok"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert-err"><?= e($error) ?></div>
    <?php endif; ?>

    <h2>Form Tambah Data Layanan</h2>
    <form method="POST" class="grid">
        <input type="hidden" name="action" value="create">
        <input type="text" name="kode_layanan" placeholder="Kode (mis. LYN-004)" required>
        <input type="text" name="nama_pemohon" placeholder="Nama Pemohon" required>
        <input type="text" name="jenis_layanan" placeholder="Jenis Layanan" required>
        <select name="status_proses">
            <option value="Menunggu">Menunggu</option>
            <option value="Diproses">Diproses</option>
            <option value="Selesai">Selesai</option>
        </select>
        <input type="number" step="0.01" name="biaya" placeholder="Biaya (Rp)" value="0">
        <button type="submit">+ Simpan Data</button>
    </form>

    <div class="toolbar">
        <h2>Daftar Data Layanan</h2>
        <form method="GET" style="display:flex; gap:8px;">
            <input type="text" name="q" value="<?= e($keyword) ?>" placeholder="Cari kode / nama / layanan...">
            <button type="submit">Cari</button>
        </form>
    </div>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Kode</th>
            <th>Nama Pemohon</th>
            <th>Jenis Layanan</th>
            <th>Biaya</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($items)): ?>
            <tr><td colspan="7">Belum ada data.</td></tr>
        <?php else: ?>
            <?php foreach ($items as $row): ?>
                <tr>
                    <td><?= (int) $row['id'] ?></td>
                    <td><?= e((string) $row['kode_layanan']) ?></td>
                    <td><?= e((string) $row['nama_pemohon']) ?></td>
                    <td><?= e((string) $row['jenis_layanan']) ?></td>
                    <td>Rp <?= number_format((float) $row['biaya'], 0, ',', '.') ?></td>
                    <td>
                        <form method="POST" style="display:inline-flex; gap:6px;">
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <select name="status_proses">
                                <?php foreach (['Menunggu', 'Diproses', 'Selesai'] as $st): ?>
                                    <option value="<?= $st ?>" <?= $row['status_proses'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn-upd">Update</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                            <button type="submit" class="btn-del">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
