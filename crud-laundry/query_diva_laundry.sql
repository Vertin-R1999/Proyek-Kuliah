CREATE DATABASE IF NOT EXISTS db_diva_laundry CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_diva_laundry;

CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    no_wa        VARCHAR(20)  NOT NULL UNIQUE,
    nama         VARCHAR(100) NOT NULL
);

CREATE TABLE `user` (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE layanan (
    id_layanan   INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100)  NOT NULL,
    tarif_per_kg DECIMAL(12,2) NOT NULL
);

CREATE TABLE transaksi (
    id_transaksi   INT AUTO_INCREMENT PRIMARY KEY,
    id_admin       INT NOT NULL,
    id_pelanggan   INT NOT NULL,
    total_biaya    DECIMAL(12,2) NOT NULL,
    status_progres ENUM('baru_diterima', 'diproses', 'belum_diambil', 'sudah_diambil') NOT NULL DEFAULT 'baru_diterima',
    tanggal_masuk  DATE NOT NULL,
    tanggal_keluar DATE NULL,
    FOREIGN KEY (id_admin)     REFERENCES `user` (id_admin),
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan (id_pelanggan)
);

CREATE TABLE detail_transaksi (
    id_detail_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi        INT NOT NULL,
    id_layanan          INT NOT NULL,
    berat_kg            DECIMAL(6,2)  NOT NULL,
    tarif_per_kg        DECIMAL(12,2) NOT NULL,
    subtotal            DECIMAL(12,2) NOT NULL,
    catatan             VARCHAR(255) NOT NULL DEFAULT '',
    FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_layanan)   REFERENCES layanan (id_layanan)
);

CREATE TABLE pembayaran (
    id_pembayaran      INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi       INT NOT NULL UNIQUE,
    status_pembayaran  ENUM('belum_lunas', 'lunas') NOT NULL DEFAULT 'belum_lunas',
    metode             ENUM('tunai', 'qris') NOT NULL,
    jumlah_bayar       DECIMAL(12,2) NOT NULL DEFAULT 0,
    tanggal_bayar      DATE NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi (id_transaksi) ON DELETE CASCADE
);

ALTER TABLE pelanggan
    ADD COLUMN alamat VARCHAR(255) NOT NULL DEFAULT '' AFTER nama,
    ADD COLUMN gender ENUM('Laki-laki', 'Perempuan') NULL AFTER alamat;
    
-- Data Awal
INSERT INTO layanan (nama_layanan, tarif_per_kg) VALUES
    ('Cuci lipat', 7000), ('Cuci setrika', 7000), ('Sepatu', 7000), ('Selimut', 7000);

-- Login awal
INSERT INTO `user` (username, password) VALUES
    ('admin', 'admin12345');

-- UserRepository

-- UserRepository::login()
SELECT id_admin, username, password
FROM `user`
WHERE username = 'admin';

-- UserRepository::ubahUsername()
UPDATE `user` SET username = 'admin' WHERE id_admin = 1;

-- UserRepository::ubahPassword()
SELECT password FROM `user` WHERE id_admin = 1;

-- UserRepository::ubahPassword()
UPDATE `user` SET password = 'admin12345' WHERE id_admin = 1;

-- LayananRepository

-- LayananRepository::semua()  [SELECT]
SELECT * FROM layanan ORDER BY nama_layanan;

-- LayananRepository::cari()  [SELECT]
SELECT * FROM layanan WHERE id_layanan = 1;

-- LayananRepository::tambah()  (id 5 = baris baru setelah 4 data awal)
INSERT INTO layanan (nama_layanan, tarif_per_kg) VALUES ('Cuci Karpet', 15000);

-- LayananRepository::ubah()
UPDATE layanan SET nama_layanan = 'Cuci Karpet Besar', tarif_per_kg = 16000 WHERE id_layanan = 5;

-- LayananRepository::hapus()  [DELETE]
DELETE FROM layanan WHERE id_layanan = 5;

-- PelangganRepository

-- PelangganRepository::tambah()
INSERT INTO pelanggan (no_wa, nama, alamat, gender)
VALUES ('6281234567890', 'Budi Santoso', 'Jl. Merdeka No. 10', 'Laki-laki');

-- PelangganRepository::semua()
SELECT * FROM pelanggan ORDER BY nama;

-- PelangganRepository::cari()
SELECT * FROM pelanggan WHERE id_pelanggan = 1;

-- PelangganRepository::cariByWa()
SELECT * FROM pelanggan WHERE no_wa = '6281234567890';

-- PelangganRepository::ubah()
UPDATE pelanggan
SET no_wa = '6281234567890', nama = 'Budi Santoso', alamat = 'Jl. Merdeka No. 10', gender = 'Laki-laki'
WHERE id_pelanggan = 1;

-- TransaksiRepository

-- TransaksiRepository::buat()
START TRANSACTION;

    -- 1) PelangganRepository::cariByWa()
    SELECT * FROM pelanggan WHERE no_wa = '6281234567890';

    -- 2) PelangganRepository::tambah() (hanya jika langkah 1 kosong)

    -- 3) LayananRepository::cari()
    SELECT * FROM layanan WHERE id_layanan = 1;
    SELECT * FROM layanan WHERE id_layanan = 3;

    -- 4) INSERT transaksi
    INSERT INTO transaksi (id_admin, id_pelanggan, total_biaya, status_progres, tanggal_masuk)
    VALUES (1, 1, 31500.00, 'baru_diterima', '2026-12-13');

    -- 5) INSERT detail_transaksi (id_transaksi dari LAST_INSERT_ID())
    SET @id_transaksi = LAST_INSERT_ID();

    INSERT INTO detail_transaksi (id_transaksi, id_layanan, berat_kg, tarif_per_kg, subtotal, catatan)
    VALUES (@id_transaksi, 1, 3.50, 7000.00, 24500.00, 'Pisahkan baju putih');

    INSERT INTO detail_transaksi (id_transaksi, id_layanan, berat_kg, tarif_per_kg, subtotal, catatan)
    VALUES (@id_transaksi, 3, 1.00, 7000.00, 7000.00, '');

    -- 6) INSERT pembayaran (awal: belum lunas, jumlah_bayar 0)
    INSERT INTO pembayaran (id_transaksi, status_pembayaran, metode, jumlah_bayar)
    VALUES (@id_transaksi, 'belum_lunas', 'tunai', 0);

COMMIT;

-- TransaksiRepository::semua()
SELECT t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres, t.total_biaya,
       p.nama, p.no_wa, p.gender, b.metode, b.status_pembayaran,
       GROUP_CONCAT(l.nama_layanan SEPARATOR ", ") AS layanan,
       SUM(d.berat_kg) AS berat_kg
FROM transaksi t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
JOIN pembayaran b ON b.id_transaksi = t.id_transaksi
JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
JOIN layanan l ON l.id_layanan = d.id_layanan
GROUP BY t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres, t.total_biaya,
         p.nama, p.no_wa, p.gender, b.metode, b.status_pembayaran
ORDER BY t.tanggal_masuk DESC, t.id_transaksi DESC;


-- TransaksiRepository::cari()
SELECT t.*, p.nama, p.no_wa, p.alamat, b.metode, b.status_pembayaran, b.jumlah_bayar, b.tanggal_bayar
FROM transaksi t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
JOIN pembayaran b ON b.id_transaksi = t.id_transaksi
WHERE t.id_transaksi = 1;

-- TransaksiRepository::cari()
SELECT d.*, l.nama_layanan
FROM detail_transaksi d JOIN layanan l ON l.id_layanan = d.id_layanan
WHERE d.id_transaksi = 1;

-- TransaksiRepository::ubahStatus()
UPDATE transaksi
SET status_progres = 'diproses', tanggal_keluar = IF('diproses' = "sudah_diambil", COALESCE(tanggal_keluar, '2026-12-13'), NULL)
WHERE id_transaksi = 1;

-- status diubah menjadi 'sudah_diambil'
UPDATE transaksi
SET status_progres = 'sudah_diambil', tanggal_keluar = IF('sudah_diambil' = "sudah_diambil", COALESCE(tanggal_keluar, '2026-12-13'), NULL)
WHERE id_transaksi = 1;


-- TransaksiRepository::tandaiLunas()
UPDATE pembayaran
SET status_pembayaran = "lunas",
    jumlah_bayar = (SELECT total_biaya FROM transaksi WHERE id_transaksi = 1),
    tanggal_bayar = '2026-12-13'
WHERE id_transaksi = 1;

-- TransaksiRepository::ringkasan()
SELECT
    (SELECT COUNT(*) FROM transaksi WHERE tanggal_masuk = '2026-12-13') AS masuk_hari_ini,
    (SELECT COUNT(*) FROM transaksi WHERE status_progres IN ("baru_diterima", "diproses")) AS belum_selesai,
    (SELECT COUNT(*) FROM pelanggan) AS total_pelanggan,
    (SELECT COALESCE(SUM(jumlah_bayar), 0) FROM pembayaran
      WHERE status_pembayaran = "lunas" AND tanggal_bayar >= '2026-12-01' AND tanggal_bayar < '2027-01-01') AS pendapatan_bulan_ini;

-- TransaksiRepository::progressPelanggan()
SELECT t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres,
       GROUP_CONCAT(l.nama_layanan SEPARATOR ", ") AS layanan
FROM transaksi t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
JOIN layanan l ON l.id_layanan = d.id_layanan
WHERE p.no_wa = '6281234567890'
GROUP BY t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres
ORDER BY t.tanggal_masuk DESC, t.id_transaksi DESC
LIMIT 20;

-- PelangganRepository::semua($noWa) Filter by no_wa
SELECT * FROM pelanggan WHERE no_wa LIKE '%62812345%' ORDER BY nama;

-- TransaksiRepository::semua($noWa) Filter by no_wa
SELECT t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres, t.total_biaya,
       p.nama, p.no_wa, p.gender, b.metode, b.status_pembayaran,
       GROUP_CONCAT(l.nama_layanan SEPARATOR ", ") AS layanan,
       SUM(d.berat_kg) AS berat_kg
FROM transaksi t
JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
JOIN pembayaran b ON b.id_transaksi = t.id_transaksi
JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
JOIN layanan l ON l.id_layanan = d.id_layanan
WHERE p.no_wa LIKE '%62812345%'
GROUP BY t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres, t.total_biaya,
         p.nama, p.no_wa, p.gender, b.metode, b.status_pembayaran
ORDER BY t.tanggal_masuk DESC, t.id_transaksi DESC;

-- TransaksiRepository::hapus()  [DELETE]
-- detail_transaksi & pembayaran ikut terhapus otomatis (ON DELETE CASCADE).
DELETE FROM transaksi WHERE id_transaksi = 1;

-- PelangganRepository::hapus()  [DELETE]
-- Akan gagal (error foreign key) bila pelanggan masih punya transaksi,
DELETE FROM pelanggan WHERE id_pelanggan = 1;
