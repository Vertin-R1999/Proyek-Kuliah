<?php
declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::wajibLogin();

        $stat  = [];
        $error = null;
        try {
            $stat = (new TransaksiRepository(Database::koneksi()))->ringkasan();
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        $this->tampil('dashboard/index', ['judul' => 'Dashboard Admin', 'aktif' => 'dashboard', 'stat' => $stat, 'error' => $error]);
    }
}
