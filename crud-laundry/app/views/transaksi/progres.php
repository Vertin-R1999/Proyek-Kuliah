<?php
pesan($error);
cariAdmin($noWa);
?>
    <div class="tabel">
      <table>
        <thead><tr><th>No</th><th>Tanggal Masuk</th><th>Nama</th><th>No WA</th><th>Layanan</th><th>Jenis kelamin</th><th>Status Progress</th></tr></thead>
        <tbody>
<?php foreach ($daftar as $i => $t): ?>
          <tr>
            <td><?= $i + 1 ?>.</td>
            <td><?= h(tgl($t['tanggal_masuk'])) ?></td>
            <td><?= h($t['nama']) ?></td>
            <td>+<?= h($t['no_wa']) ?></td>
            <td><?= h($t['layanan']) ?></td>
            <td><?= h($t['gender']) ?: '-' ?></td>
            <td><?php pilihStatus($t); ?></td>
          </tr>
<?php endforeach; ?>
<?php if (!$daftar): ?>
          <tr><td class="kosong" colspan="7"><?= $noWa !== '' ? 'Tidak ada cucian dengan No WA tersebut.' : 'Belum ada cucian.' ?></td></tr>
<?php endif; ?>
        </tbody>
      </table>
    </div>
