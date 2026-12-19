<?php
require __DIR__ . '/../config/init.php';

$rute = $_GET['r'] ?? '';
$peta = require BASE_PATH . '/routes/web.php';

if (!is_string($rute) || !isset($peta[$rute])) {
    http_response_code(404);
    exit('Halaman tidak ditemukan.');
}

[$kelas, $aksi] = $peta[$rute];
(new $kelas())->$aksi();
