<?php
declare(strict_types=1);

class PengaturanController extends Controller
{
    public function index(): void
    {
        $idAdmin = Auth::wajibLogin();
        $error   = null;
        $sukses  = null;
        $aksi    = (string) ($_POST['aksi'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $repo = new UserRepository(Database::koneksi());
                if ($aksi === 'username') {
                    $repo->ubahUsername($idAdmin, (string) ($_POST['username'] ?? ''));
                    $sukses = 'Username diperbarui.';
                } elseif ($aksi === 'password') {
                    if (($_POST['password_baru'] ?? '') !== ($_POST['password_konfirmasi'] ?? '')) {
                        throw new RuntimeException('Konfirmasi password tidak sama.');
                    }
                    $repo->ubahPassword($idAdmin, (string) ($_POST['password_lama'] ?? ''), (string) ($_POST['password_baru'] ?? ''));
                    $sukses = 'Password diperbarui.';
                }
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }

        $this->tampil('pengaturan/index', ['judul' => 'Pengaturan', 'aktif' => 'setelan', 'error' => $error, 'sukses' => $sukses, 'buka' => $aksi]);
    }
}
