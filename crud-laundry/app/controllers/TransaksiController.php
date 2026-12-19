<?php
declare(strict_types=1);

class TransaksiController extends Controller
{
    public function index(): void
    {
        $this->daftar('transaksi/index', 'Daftar Transaksi', 'daftar');
    }

    public function progres(): void
    {
        $this->daftar('transaksi/progres', 'Progress Cucian', 'progres');
    }

    public function tambah(): void
    {
        $idAdmin = Auth::wajibLogin();
        $layanan = [];
        $error   = null;

        try {
            $db      = Database::koneksi();
            $layanan = (new LayananRepository($db))->semua();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                (new TransaksiRepository($db))->buat(
                    $idAdmin,
                    [
                        'no_wa'  => $_POST['no_wa'] ?? '',
                        'nama'   => $_POST['nama'] ?? '',
                        'alamat' => $_POST['alamat'] ?? '',
                        'gender' => $_POST['gender'] ?? '',
                    ],
                    [[
                        'id_layanan' => $_POST['id_layanan'] ?? 0,
                        'berat_kg'   => $_POST['berat_kg'] ?? '',
                        'catatan'    => $_POST['catatan'] ?? '',
                    ]],
                    (string) ($_POST['metode'] ?? ''),
                    $_POST['tanggal_masuk'] ?? null
                );
                $this->ke(url('transaksi'));
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->tampil('transaksi/tambah', ['judul' => 'Transaksi Baru', 'aktif' => 'baru', 'layanan' => $layanan, 'error' => $error]);
    }

    public function edit(): void
    {
        Auth::wajibLogin();

        $id        = (int) ($_GET['id'] ?? 0);
        $transaksi = null;
        $error     = null;

        try {
            $repo = new TransaksiRepository(Database::koneksi());

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                if (($_POST['aksi'] ?? '') === 'status') {
                    $repo->ubahStatus($id, (string) ($_POST['status_progres'] ?? ''));
                } elseif (($_POST['aksi'] ?? '') === 'lunas') {
                    $repo->tandaiLunas($id);
                }
                $this->ke($this->tujuan('transaksi'));
            }

            $transaksi = $repo->cari($id);
            if (!$transaksi) {
                $this->ke($this->tujuan('transaksi', 'Transaksi tidak ditemukan.'));
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->tampil('transaksi/rincian', [
            'judul'     => 'Rincian Transaksi',
            'aktif'     => 'daftar',
            'transaksi' => $transaksi,
            'error'     => $error,
            'kembali'   => $this->tujuan('transaksi'),
        ]);
    }

    public function hapus(): void
    {
        Auth::wajibLogin();
        $this->wajibPost();

        try {
            (new TransaksiRepository(Database::koneksi()))->hapus((int) ($_POST['id'] ?? 0));
            $this->ke($this->tujuan('transaksi'));
        } catch (RuntimeException $e) {
            $this->ke($this->tujuan('transaksi', $e->getMessage()));
        }
    }

    // Daftar transaksi dan halaman progress memakai data yang sama dengan tampilan berbeda.
    private function daftar(string $view, string $judul, string $aktif): void
    {
        Auth::wajibLogin();

        $noWa   = $this->ambil('no_wa');
        $error  = $this->ambil('error') ?: null;
        $daftar = [];
        try {
            $daftar = (new TransaksiRepository(Database::koneksi()))->semua($noWa);
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->tampil($view, ['judul' => $judul, 'aktif' => $aktif, 'daftar' => $daftar, 'noWa' => $noWa, 'error' => $error]);
    }
}
