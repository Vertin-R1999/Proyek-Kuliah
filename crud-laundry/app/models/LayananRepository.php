<?php
declare(strict_types=1);

class LayananRepository extends Repository
{
    public function semua(): array
    {
        return $this->q('SELECT * FROM layanan ORDER BY nama_layanan')->fetchAll();
    }

    public function cari(int $id): ?array
    {
        return $this->q('SELECT * FROM layanan WHERE id_layanan = ?', [$id])->fetch() ?: null;
    }

    public function tambah(array $d): int
    {
        [$nama, $tarif] = $this->bersihkan($d);
        $this->q('INSERT INTO layanan (nama_layanan, tarif_per_kg) VALUES (?, ?)', [$nama, $tarif]);
        return (int) $this->db->lastInsertId();
    }

    public function ubah(int $id, array $d): void
    {
        [$nama, $tarif] = $this->bersihkan($d);
        $this->q('UPDATE layanan SET nama_layanan = ?, tarif_per_kg = ? WHERE id_layanan = ?', [$nama, $tarif, $id]);
    }

    public function hapus(int $id): void
    {
        $this->q('DELETE FROM layanan WHERE id_layanan = ?', [$id], 'Layanan tidak bisa dihapus karena sudah dipakai transaksi.');
    }

    // Transaksi lama menyimpan tarif sendiri (detail_transaksi.tarif_per_kg), jadi mengubah tarif tidak mengubah riwayat.
    private function bersihkan(array $d): array
    {
        $nama  = trim((string) ($d['nama_layanan'] ?? ''));
        $tarif = $d['tarif_per_kg'] ?? '';

        if ($nama === '' || strlen($nama) > 100) {
            throw new RuntimeException('Nama layanan wajib diisi (maksimal 100 karakter).');
        }
        if (!is_numeric($tarif) || (float) $tarif <= 0 || (float) $tarif > 9999999999) {
            throw new RuntimeException('Tarif per kg harus berupa angka lebih dari 0.');
        }
        return [$nama, round((float) $tarif, 2)];
    }
}
