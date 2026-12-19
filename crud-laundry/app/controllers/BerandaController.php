<?php
declare(strict_types=1);

class BerandaController extends Controller
{
    public function index(): void
    {
        $noWa  = $this->ambil('no_wa');
        $hasil = [];
        $error = null;
        $info  = null;

        if ($noWa !== '') {
            try {
                $db    = Database::koneksi();
                $hasil = (new TransaksiRepository($db))->progressPelanggan($noWa);
                if (!$hasil) {
                    $terdaftar = (new PelangganRepository($db))->cariByWa($noWa);
                    $info = $terdaftar ? 'Belum ada cucian atas nomor ini.' : 'Nomor WA tidak ditemukan. Periksa kembali nomornya.';
                }
            } catch (RuntimeException $e) {
                $error = 'Pengecekan belum bisa dilakukan saat ini. Silakan coba lagi sebentar lagi.';
            }
        }

        $this->tampil('beranda/index', [
            'judul'   => 'Cek Progress Laundry',
            'noWa'    => $noWa,
            'hasil'   => $hasil,
            'error'   => $error,
            'info'    => $info,
            'langkah' => TransaksiRepository::STATUS,
        ], null);
    }
}
