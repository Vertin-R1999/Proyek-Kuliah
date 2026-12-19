<?php
declare(strict_types=1);

class TransaksiRepository extends Repository
{
    public const STATUS = ['baru_diterima', 'diproses', 'belum_diambil', 'sudah_diambil'];
    public const METODE = ['tunai', 'qris'];

    /**
     * $pelanggan: no_wa, nama, alamat, gender. Pelanggan baru otomatis dibuat bila no_wa belum ada.
     * $items: daftar [id_layanan, berat_kg (kosong = 1), catatan]. Harga selalu diambil dari tabel layanan.
     */
    public function buat(int $idAdmin, array $pelanggan, array $items, string $metode, ?string $tanggalMasuk = null): int
    {
        $tanggal = $tanggalMasuk ?: date('Y-m-d');
        $dt = DateTime::createFromFormat('Y-m-d', $tanggal);
        if (!$dt || $dt->format('Y-m-d') !== $tanggal) {
            throw new RuntimeException('Tanggal masuk tidak valid.');
        }
        if (!in_array($metode, self::METODE, true)) {
            throw new RuntimeException('Metode pembayaran tidak valid.');
        }
        if (!$items) {
            throw new RuntimeException('Pilih minimal satu layanan.');
        }

        try {
            $this->db->beginTransaction();

            $repoPelanggan = new PelangganRepository($this->db);
            $ada = $repoPelanggan->cariByWa((string) ($pelanggan['no_wa'] ?? ''));
            $idPelanggan = $ada ? (int) $ada['id_pelanggan'] : $repoPelanggan->tambah($pelanggan);

            $repoLayanan = new LayananRepository($this->db);
            $baris = [];
            $total = 0.0;
            foreach ($items as $it) {
                $layanan = $repoLayanan->cari((int) ($it['id_layanan'] ?? 0));
                if (!$layanan) {
                    throw new RuntimeException('Layanan tidak ditemukan.');
                }
                $berat = ($it['berat_kg'] ?? '') === '' ? 1.0 : (float) $it['berat_kg'];
                if ($berat <= 0) {
                    throw new RuntimeException('Berat harus lebih dari 0.');
                }
                $tarif    = (float) $layanan['tarif_per_kg'];
                $subtotal = round($berat * $tarif, 2);
                $total   += $subtotal;
                $baris[]  = [$layanan['id_layanan'], $berat, $tarif, $subtotal, trim((string) ($it['catatan'] ?? ''))];
            }

            $this->q(
                'INSERT INTO transaksi (id_admin, id_pelanggan, total_biaya, status_progres, tanggal_masuk) VALUES (?, ?, ?, ?, ?)',
                [$idAdmin, $idPelanggan, $total, 'baru_diterima', $tanggal]
            );
            $idTransaksi = (int) $this->db->lastInsertId();

            foreach ($baris as $b) {
                $this->q(
                    'INSERT INTO detail_transaksi (id_transaksi, id_layanan, berat_kg, tarif_per_kg, subtotal, catatan) VALUES (?, ?, ?, ?, ?, ?)',
                    [$idTransaksi, ...$b]
                );
            }

            $this->q(
                'INSERT INTO pembayaran (id_transaksi, status_pembayaran, metode, jumlah_bayar) VALUES (?, ?, ?, 0)',
                [$idTransaksi, 'belum_lunas', $metode]
            );

            $this->db->commit();
            return $idTransaksi;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e instanceof PDOException ? self::galat($e) : $e;
        }
    }

    // $noWa kosong = semua transaksi. Bila diisi, hanya transaksi pelanggan yang No WA-nya memuat angka tsb.
    public function semua(string $noWa = ''): array
    {
        $where  = '';
        $params = [];
        if ($noWa !== '') {
            $digit = PelangganRepository::normalisasiWa($noWa);
            if ($digit === '') {
                return [];
            }
            $where  = 'WHERE p.no_wa LIKE ? ';
            $params = ['%' . $digit . '%'];
        }

        return $this->q(
            'SELECT t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres, t.total_biaya,
                    p.nama, p.no_wa, p.gender, b.metode, b.status_pembayaran,
                    GROUP_CONCAT(l.nama_layanan SEPARATOR ", ") AS layanan,
                    SUM(d.berat_kg) AS berat_kg
             FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             JOIN pembayaran b ON b.id_transaksi = t.id_transaksi
             JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
             JOIN layanan l ON l.id_layanan = d.id_layanan
             ' . $where . 'GROUP BY t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres, t.total_biaya,
                      p.nama, p.no_wa, p.gender, b.metode, b.status_pembayaran
             ORDER BY t.tanggal_masuk DESC, t.id_transaksi DESC',
            $params
        )->fetchAll();
    }

    public function cari(int $id): ?array
    {
        $transaksi = $this->q(
            'SELECT t.*, p.nama, p.no_wa, p.alamat, b.metode, b.status_pembayaran, b.jumlah_bayar, b.tanggal_bayar
             FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             JOIN pembayaran b ON b.id_transaksi = t.id_transaksi
             WHERE t.id_transaksi = ?',
            [$id]
        )->fetch();
        if (!$transaksi) {
            return null;
        }

        $transaksi['items'] = $this->q(
            'SELECT d.*, l.nama_layanan
             FROM detail_transaksi d JOIN layanan l ON l.id_layanan = d.id_layanan
             WHERE d.id_transaksi = ?',
            [$id]
        )->fetchAll();
        return $transaksi;
    }

    public function ubahStatus(int $id, string $status): void
    {
        if (!in_array($status, self::STATUS, true)) {
            throw new RuntimeException('Status tidak valid.');
        }
        // tanggal_keluar terisi saat barang diambil, dan dikosongkan lagi bila status dimundurkan.
        $this->q(
            'UPDATE transaksi
             SET status_progres = ?, tanggal_keluar = IF(? = "sudah_diambil", COALESCE(tanggal_keluar, ?), NULL)
             WHERE id_transaksi = ?',
            [$status, $status, date('Y-m-d'), $id]
        );
    }

    public function tandaiLunas(int $id): void
    {
        $this->q(
            'UPDATE pembayaran
             SET status_pembayaran = "lunas",
                 jumlah_bayar = (SELECT total_biaya FROM transaksi WHERE id_transaksi = ?),
                 tanggal_bayar = ?
             WHERE id_transaksi = ?',
            [$id, date('Y-m-d'), $id]
        );
    }

    public function hapus(int $id): void
    {
        $this->q('DELETE FROM transaksi WHERE id_transaksi = ?', [$id]);
    }

    public function ringkasan(): array
    {
        $hariIni  = date('Y-m-d');
        $awalBln  = date('Y-m-01');
        $awalNext = date('Y-m-01', strtotime('first day of next month'));

        return $this->q(
            'SELECT
                (SELECT COUNT(*) FROM transaksi WHERE tanggal_masuk = ?) AS masuk_hari_ini,
                (SELECT COUNT(*) FROM transaksi WHERE status_progres IN ("baru_diterima", "diproses")) AS belum_selesai,
                (SELECT COUNT(*) FROM pelanggan) AS total_pelanggan,
                (SELECT COALESCE(SUM(jumlah_bayar), 0) FROM pembayaran
                  WHERE status_pembayaran = "lunas" AND tanggal_bayar >= ? AND tanggal_bayar < ?) AS pendapatan_bulan_ini',
            [$hariIni, $awalBln, $awalNext]
        )->fetch();
    }

    // Halaman publik: hanya data progres, tanpa nama atau alamat.
    public function progressPelanggan(string $noWa): array
    {
        $noWa = PelangganRepository::normalisasiWa($noWa);
        if ($noWa === '') {
            return [];
        }
        return $this->q(
            'SELECT t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres,
                    GROUP_CONCAT(l.nama_layanan SEPARATOR ", ") AS layanan
             FROM transaksi t
             JOIN pelanggan p ON p.id_pelanggan = t.id_pelanggan
             JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
             JOIN layanan l ON l.id_layanan = d.id_layanan
             WHERE p.no_wa = ?
             GROUP BY t.id_transaksi, t.tanggal_masuk, t.tanggal_keluar, t.status_progres
             ORDER BY t.tanggal_masuk DESC, t.id_transaksi DESC
             LIMIT 20',
            [$noWa]
        )->fetchAll();
    }
}
