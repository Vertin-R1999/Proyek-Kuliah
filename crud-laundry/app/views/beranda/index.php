<!DOCTYPE html>
<html lang="id">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="beranda-body">
<a class="lompat" href="#cek">Lewati ke pengecekan</a>
<div class="beranda">
  <div class="panggung">
    <section class="kiri" aria-label="Diva Laundry">
      <div class="nav">
        <a class="logo" href="<?= h(url()) ?>" translate="no">Diva&nbsp;Laundry</a>
        <a class="tombol kecil" href="<?= h(url('login')) ?>">Login Admin</a>
      </div>
      <p class="tagline">Pakaian tetap rapi, tanpa repot.</p>
      <img class="baju" src="assets/img/images.png" alt="" width="260" height="260">
      <img class="baju baju-1" src="assets/img/images1.png" alt="" width="260" height="260">
      <h1 class="judul">Cuci bersih,<span>wangi, rapi,</span>siap dipakai.</h1>
    </section>
    <main class="kanan" id="cek">
      <h2 class="pil-judul">Cek Progress Laundry Anda</h2>
      <form class="cari" method="get" action="index.php" role="search">
        <label class="sr" for="no_wa">Nomor WA</label>
        <input id="no_wa" name="no_wa" type="tel" inputmode="tel" autocomplete="tel" placeholder="Nomor WA, mis. 08123456789…" required value="<?= h($noWa) ?>">
        <button type="submit">Cek</button>
      </form>
<?php pesan($error ?: $info); ?>
<?php if ($hasil): ?>
      <ul class="hasil" aria-label="Hasil pengecekan">
<?php foreach ($hasil as $r): $posisi = array_search($r['status_progres'], $langkah, true); ?>
        <li>
          <strong><?= h($r['layanan']) ?></strong>
          <small>Masuk <?= h(tgl($r['tanggal_masuk'])) ?><?= $r['tanggal_keluar'] ? ' · Diambil ' . h(tgl($r['tanggal_keluar'])) : '' ?></small>
          <ol class="langkah" aria-label="Status: <?= h(labelStatus($r['status_progres'])) ?>">
<?php foreach ($langkah as $n => $s): ?>
            <li<?= $n <= $posisi ? ' class="sudah"' : '' ?>><?= h(labelStatus($s)) ?></li>
<?php endforeach; ?>
          </ol>
        </li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
    </main>
  </div>
</div>
</body>
</html>
