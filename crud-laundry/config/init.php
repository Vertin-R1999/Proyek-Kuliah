<?php
const BASE_PATH = __DIR__ . '/..';

date_default_timezone_set('Asia/Makassar');

spl_autoload_register(function (string $kelas): void {
    foreach (['config', 'app/controllers', 'app/models'] as $dir) {
        $berkas = BASE_PATH . "/$dir/$kelas.php";
        if (is_file($berkas)) {
            require $berkas;
            return;
        }
    }
});

require BASE_PATH . '/app/views/helpers.php';
