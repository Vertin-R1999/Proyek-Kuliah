<?php
declare(strict_types=1);

class PelangganRepository extends Repository
{
    private const GENDER = ['Laki-laki', 'Perempuan'];

    // 0812... dan +62812... disamakan jadi 62812... agar UNIQUE dan pencarian konsisten.
    public static function normalisasiWa(string $no): string
    {
        $digit = preg_replace('/\D/', '', $no);
        return str_starts_with($digit, '0') ? '62' . substr($digit, 1) : $digit;
    }

    // Awalan 08 atau 62 (+62, spasi, dan strip diabaikan), total 10-14 digit.
    public static function validWa(string $no): bool
    {
        return preg_match('/^\+?[\d\s\-]+$/', $no) === 1
            && preg_match('/^(08\d{8,11}|62\d{9,12})$/', preg_replace('/\D/', '', $no)) === 1;
    }

    // $noWa kosong = semua pelanggan. Bila diisi, cari No WA yang memuat angka tsb (0812 dan +62812 dianggap sama).
    public function semua(string $noWa = ''): array
    {
        if ($noWa === '') {
            return $this->q('SELECT * FROM pelanggan ORDER BY nama')->fetchAll();
        }
        $digit = self::normalisasiWa($noWa);
        if ($digit === '') {
            return [];
        }
        return $this->q('SELECT * FROM pelanggan WHERE no_wa LIKE ? ORDER BY nama', ['%' . $digit . '%'])->fetchAll();
    }

    public function cari(int $id): ?array
    {
        return $this->q('SELECT * FROM pelanggan WHERE id_pelanggan = ?', [$id])->fetch() ?: null;
    }

    public function cariByWa(string $noWa): ?array
    {
        return $this->q('SELECT * FROM pelanggan WHERE no_wa = ?', [self::normalisasiWa($noWa)])->fetch() ?: null;
    }

    public function tambah(array $d): int
    {
        [$noWa, $nama, $alamat, $gender] = $this->bersihkan($d);
        $this->q(
            'INSERT INTO pelanggan (no_wa, nama, alamat, gender) VALUES (?, ?, ?, ?)',
            [$noWa, $nama, $alamat, $gender],
            'No WA sudah terdaftar.'
        );
        return (int) $this->db->lastInsertId();
    }

    public function ubah(int $id, array $d): void
    {
        [$noWa, $nama, $alamat, $gender] = $this->bersihkan($d);
        $this->q(
            'UPDATE pelanggan SET no_wa = ?, nama = ?, alamat = ?, gender = ? WHERE id_pelanggan = ?',
            [$noWa, $nama, $alamat, $gender, $id],
            'No WA sudah dipakai pelanggan lain.'
        );
    }

    public function hapus(int $id): void
    {
        $this->q('DELETE FROM pelanggan WHERE id_pelanggan = ?', [$id], 'Pelanggan tidak bisa dihapus karena masih punya transaksi.');
    }

    private function bersihkan(array $d): array
    {
        $noWaAsli = (string) ($d['no_wa'] ?? '');
        $nama     = trim((string) ($d['nama'] ?? ''));
        $alamat   = trim((string) ($d['alamat'] ?? ''));
        $gender   = ($d['gender'] ?? '') === '' ? null : $d['gender'];

        if ($nama === '') {
            throw new RuntimeException('Nama wajib diisi.');
        }
        if (preg_match('/\d/u', $nama) === 1) {
            throw new RuntimeException('Nama tidak boleh mengandung angka.');
        }
        if (!self::validWa($noWaAsli)) {
            throw new RuntimeException('No HP harus diawali 08 atau 62 dan terdiri dari 10-14 digit.');
        }
        $noWa = self::normalisasiWa($noWaAsli);
        if ($gender !== null && !in_array($gender, self::GENDER, true)) {
            throw new RuntimeException('Jenis kelamin tidak valid.');
        }
        return [$noWa, $nama, $alamat, $gender];
    }
}
