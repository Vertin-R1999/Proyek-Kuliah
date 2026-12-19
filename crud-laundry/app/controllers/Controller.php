<?php
declare(strict_types=1);

abstract class Controller
{
    // Halaman daftar yang boleh jadi tujuan kembali (param "hal").
    private const HALAMAN_DAFTAR = ['pelanggan', 'transaksi', 'progres', 'layanan'];

    protected function tampil(string $view, array $data = [], ?string $layout = 'admin'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require BASE_PATH . "/app/views/$view.php";
        $isi = ob_get_clean();

        if ($layout === null) {
            echo $isi;
            return;
        }
        require BASE_PATH . "/app/views/layouts/$layout.php";
    }

    protected function ke(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function ambil(string $kunci): string
    {
        $v = $_GET[$kunci] ?? '';
        return is_string($v) ? trim($v) : '';
    }

    protected function wajibPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit;
        }
    }

    // Alamat daftar tujuan setelah suatu aksi: halaman asal (hanya yang dikenal), kata kunci
    // pencarian (param "cari"), dan pesan galat bila ada. Param dibaca dari POST dulu, lalu GET.
    protected function tujuan(string $bawaan, ?string $error = null): string
    {
        $param = function (string $k): string {
            $v = $_POST[$k] ?? $_GET[$k] ?? '';
            return is_string($v) ? trim($v) : '';
        };
        $hal = $param('hal');
        return url(in_array($hal, self::HALAMAN_DAFTAR, true) ? $hal : $bawaan, [
            'no_wa' => $param('cari'),
            'error' => $error,
        ]);
    }
}
