<?php
declare(strict_types=1);

class LayananController extends Controller
{
    public function index(): void
    {
        Auth::wajibLogin();

        $error  = $this->ambil('error') ?: null;
        $daftar = [];
        try {
            $daftar = (new LayananRepository(Database::koneksi()))->semua();
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->tampil('layanan/index', ['judul' => 'Data Layanan', 'aktif' => 'layanan', 'daftar' => $daftar, 'error' => $error]);
    }

    public function tambah(): void
    {
        Auth::wajibLogin();

        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                (new LayananRepository(Database::koneksi()))->tambah($_POST);
                $this->ke(url('layanan'));
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }

        $this->form('Tambah Layanan', 'Simpan', $_POST, $error);
    }

    public function edit(): void
    {
        Auth::wajibLogin();

        $id    = (int) ($_GET['id'] ?? 0);
        $nilai = [];
        $error = null;
        try {
            $repo    = new LayananRepository(Database::koneksi());
            $layanan = $repo->cari($id);
            if (!$layanan) {
                $this->ke($this->tujuan('layanan', 'Layanan tidak ditemukan.'));
            }
            $nilai = $layanan;
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nilai = $_POST;
                $repo->ubah($id, $_POST);
                $this->ke(url('layanan'));
            }
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->form('Edit Layanan', 'Simpan Perubahan', $nilai, $error);
    }

    public function hapus(): void
    {
        Auth::wajibLogin();
        $this->wajibPost();

        try {
            (new LayananRepository(Database::koneksi()))->hapus((int) ($_POST['id'] ?? 0));
            $this->ke(url('layanan'));
        } catch (RuntimeException $e) {
            $this->ke(url('layanan', ['error' => $e->getMessage()]));
        }
    }

    private function form(string $judul, string $tombol, array $nilai, ?string $error): void
    {
        $this->tampil('layanan/form', ['judul' => $judul, 'aktif' => 'layanan', 'tombol' => $tombol, 'nilai' => $nilai, 'error' => $error]);
    }
}
