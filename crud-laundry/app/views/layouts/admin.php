<?php
// $judul, $aktif (kunci menu), dan $isi (hasil render view) datang dari Controller::tampil().
$menu = [
    'dashboard' => ['Dashboard Admin', 'dashboard', 'Selamat datang di panel admin Diva Laundry'],
    'pelanggan' => ['Data Pelanggan', 'pelanggan', 'Kelola data pelanggan Anda'],
    'progres'   => ['Progress Cucian', 'progres', 'Pantau dan ubah status cucian'],
    'baru'      => ['Transaksi Baru', 'transaksi/tambah', 'Catat cucian yang baru masuk'],
    'daftar'    => ['Daftar Transaksi', 'transaksi', 'Riwayat seluruh transaksi'],
    'layanan'   => ['Data Layanan', 'layanan', 'Kelola jenis layanan dan tarif per kg'],
    'setelan'   => ['Pengaturan', 'pengaturan', 'Atur akun admin'],
];
$kata  = explode(' ', $judul);
$akhir = array_pop($kata);
$awal  = $kata ? implode(' ', $kata) . ' ' : '';
$sub   = ($menu[$aktif][0] ?? '') === $judul ? $menu[$aktif][2] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="admin">
<a class="lompat" href="#isi">Lewati ke konten</a>
<div class="shell">
  <aside class="sisi">
    <p class="merek"><span class="ikon" style="--i: var(--i-logo)" aria-hidden="true"></span><span translate="no">Diva<br>Laundry</span></p>
    <nav aria-label="Menu admin">
<?php foreach ($menu as $kunci => [$nama, $rute]): ?>
      <a href="<?= h(url($rute)) ?>"<?= $kunci === $aktif ? ' aria-current="page"' : '' ?>><span class="ikon" style="--i: var(--i-<?= $kunci ?>)" aria-hidden="true"></span><?= h($nama) ?></a>
<?php endforeach; ?>
    </nav>
    <div class="sisi-kartu">
      <span class="ikon" style="--i: var(--i-mesin)" aria-hidden="true"></span>
      <div><strong translate="no">Diva Laundry</strong><small>Bersih &bull; Rapi &bull; Terpercaya</small></div>
    </div>
  </aside>
  <main class="isi" id="isi">
<?php if ($aktif === 'dashboard'): ?>
    <div class="hias-baju" aria-hidden="true"></div>
<?php endif; ?>
    <div class="bar">
      <div>
        <h1><?= h($awal) ?><span class="grad"><?= h($akhir) ?></span></h1>
<?php if ($sub): ?>
        <p class="sub"><?= h($sub) ?></p>
<?php endif; ?>
      </div>
      <a class="keluar" href="<?= h(url('logout')) ?>"><span class="ikon" style="--i: var(--i-user)" aria-hidden="true"></span>Logout<span class="ikon" style="--i: var(--i-keluar)" aria-hidden="true"></span></a>
    </div>
<?= $isi ?>
  </main>
</div>
</body>
</html>
