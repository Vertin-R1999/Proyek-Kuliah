<?php
// Kunci = nilai parameter ?r=, nilai = [kelas controller, method].
return [
    ''                => ['BerandaController', 'index'],
    'login'           => ['AuthController', 'login'],
    'logout'          => ['AuthController', 'logout'],
    'dashboard'       => ['DashboardController', 'index'],
    'pelanggan'       => ['PelangganController', 'index'],
    'pelanggan/tambah' => ['PelangganController', 'tambah'],
    'pelanggan/edit'  => ['PelangganController', 'edit'],
    'pelanggan/hapus' => ['PelangganController', 'hapus'],
    'transaksi'       => ['TransaksiController', 'index'],
    'transaksi/tambah' => ['TransaksiController', 'tambah'],
    'transaksi/edit'  => ['TransaksiController', 'edit'],
    'transaksi/hapus' => ['TransaksiController', 'hapus'],
    'progres'         => ['TransaksiController', 'progres'],
    'layanan'         => ['LayananController', 'index'],
    'layanan/tambah'  => ['LayananController', 'tambah'],
    'layanan/edit'    => ['LayananController', 'edit'],
    'layanan/hapus'   => ['LayananController', 'hapus'],
    'pengaturan'      => ['PengaturanController', 'index'],
];
