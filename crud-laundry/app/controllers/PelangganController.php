<?php
declare(strict_types=1);

class PelangganController extends Controller
{
    public function index(): void
    {
        Auth::wajibLogin();

        $noWa   = $this->ambil('no_wa');
        $error  = $this->ambil('error') ?: null;
        $daftar = [];
        try {
            $daftar = (new PelangganRepository(Database::koneksi()))->semua($noWa);
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->tampil('pelanggan/index', ['judul' => 'Data Pelanggan', 'aktif' => 'pelanggan', 'daftar' => $daftar, 'noWa' => $noWa, 'error' => $error]);
    }

    public function tambah(): void
    {
        Auth::wajibLogin();

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                (new PelangganRepository(Database::koneksi()))->tambah($_POST);
                $this->ke(url('pelanggan'));
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }

        $this->form('Tambah Pelanggan', 'Simpan', $_POST, $error);
    }

    public function edit(): void
    {
        Auth::wajibLogin();

        $id    = (int) ($_GET['id'] ?? 0);
        $nilai = [];
        $error = null;
        try {
            $repo      = new PelangganRepository(Database::koneksi());
            $pelanggan = $repo->cari($id);
            if (!$pelanggan) {
                $this->ke($this->tujuan('pelanggan', 'Pelanggan tidak ditemukan.'));
            }
            $nilai = $pelanggan;
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nilai = $_POST;
                $repo->ubah($id, $_POST);
                $this->ke($this->tujuan('pelanggan'));
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->form('Edit Pelanggan', 'Simpan Perubahan', $nilai, $error);
    }

    public function hapus(): void
    {
        Auth::wajibLogin();
        $this->wajibPost();

        try {
            (new PelangganRepository(Database::koneksi()))->hapus((int) ($_POST['id'] ?? 0));
            $this->ke($this->tujuan('pelanggan'));
        } catch (RuntimeException $e) {
            $this->ke($this->tujuan('pelanggan', $e->getMessage()));
        }
    }

    private function form(string $judul, string $tombol, array $nilai, ?string $error): void
    {
        $this->tampil('pelanggan/form', [
            'judul'   => $judul,
            'aktif'   => 'pelanggan',
            'tombol'  => $tombol,
            'nilai'   => $nilai,
            'error'   => $error,
            'kembali' => $this->tujuan('pelanggan'),
        ]);
    }
}
