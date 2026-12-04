<?php
declare(strict_types=1);

namespace App\Repository;

use InvalidArgumentException;
use PDO;

class LayananRepository
{
    private PDO $db;
    private const ALLOWED_STATUS = ['Menunggu', 'Diproses', 'Selesai'];

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // CREATE
    public function create(array $data): int
    {
        $status = $data['status_proses'] ?? 'Menunggu';
        if (!in_array($status, self::ALLOWED_STATUS, true)) {
            throw new InvalidArgumentException('Status proses tidak valid.');
        }

        $sql = 'INSERT INTO layanan_publik (kode_layanan, nama_pemohon, jenis_layanan, status_proses, biaya)
                VALUES (:kode_layanan, :nama_pemohon, :jenis_layanan, :status_proses, :biaya)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':kode_layanan'  => trim((string) $data['kode_layanan']),
            ':nama_pemohon'  => trim((string) $data['nama_pemohon']),
            ':jenis_layanan' => trim((string) $data['jenis_layanan']),
            ':status_proses' => $status,
            ':biaya'         => (float) ($data['biaya'] ?? 0),
        ]);

        return (int) $this->db->lastInsertId();
    }

    // READ ALL
    public function getAll(string $keyword = ''): array
    {
        if (trim($keyword) !== '') {
            $sql = 'SELECT * FROM layanan_publik
                    WHERE kode_layanan LIKE :kw OR nama_pemohon LIKE :kw OR jenis_layanan LIKE :kw
                    ORDER BY id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':kw' => '%' . trim($keyword) . '%']);
            return $stmt->fetchAll();
        }

        $stmt = $this->db->query('SELECT * FROM layanan_publik ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    // READ BY ID
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM layanan_publik WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    // UPDATE
    public function update(int $id, array $data): bool
    {
        $status = $data['status_proses'] ?? 'Menunggu';
        if (!in_array($status, self::ALLOWED_STATUS, true)) {
            throw new InvalidArgumentException('Status proses tidak valid.');
        }

        $sql = 'UPDATE layanan_publik
                SET kode_layanan = :kode_layanan,
                    nama_pemohon = :nama_pemohon,
                    jenis_layanan = :jenis_layanan,
                    status_proses = :status_proses,
                    biaya = :biaya
                WHERE id = :id';

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'            => $id,
            ':kode_layanan'  => trim((string) $data['kode_layanan']),
            ':nama_pemohon'  => trim((string) $data['nama_pemohon']),
            ':jenis_layanan' => trim((string) $data['jenis_layanan']),
            ':status_proses' => $status,
            ':biaya'         => (float) ($data['biaya'] ?? 0),
        ]);
    }

    // DELETE
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM layanan_publik WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
