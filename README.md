# Lab Sheet Pertemuan 11: Basis Data Berorientasi Objek dengan PDO

- **Nama:** Rahmansyah
- **NIM:** 24.24.032255
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Isi Repositori
1. `database.sql` — Pembuatan database `pbo_pertemuan11`, tabel `layanan_publik`, dan data awal.
2. `config/Database.php` — Kelas koneksi PDO berorientasi objek dengan `ERRMODE_EXCEPTION` dan `EMULATE_PREPARES = false`.
3. `src/LayananRepository.php` — Repository CRUD lengkap (`create`, `getAll`, `getById`, `update`, `delete`) berbasis prepared statement.
4. `demo/vulnerable_demo.php` & `demo/pdo_secure_demo.php` — Simulasi kerentanan SQL Injection serta pembuktian keamanan menggunakan PDO prepared statements.
5. `index.php` — Antarmuka daftar data, pencarian, pembaruan status, penghapusan, dan form tambah data.

## Cara Menjalankan & Push ke GitHub
1. Impor berkas `database.sql` ke MySQL/MariaDB.
2. Sesuaikan kredensial database di `config/Database.php` bila diperlukan, lalu jalankan server PHP lokal (`php -S localhost:8000`).
3. Push ke GitHub:
   ```bash
   git add . && git commit -m "Lab pertemuan 11" && git push
   
