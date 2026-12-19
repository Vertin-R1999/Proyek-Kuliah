<?php
pesan($error);
cariAdmin($noWa);
?>
    <div class="tabel">
      <table class="lebar">
        <thead><tr><th>Nama</th><th>Tgl masuk</th><th>No HP</th><th>Layanan</th><th>Berat (kg)</th><th>Harga</th><th>Metode</th><th>Bayar</th><th>Status</th><th>Tgl keluar</th><th>Aksi</th></tr></thead>
        <tbody>
<?php foreach ($daftar as $t): ?>
          <tr>
            <td><?= h($t['nama']) ?></td>
            <td class="nowrap"><?= h(tgl($t['tanggal_masuk'])) ?></td>
            <td>+<?= h($t['no_wa']) ?></td>
            <td><?= h($t['layanan']) ?></td>
            <td><?= h(rtrim(rtrim(number_format((float) $t['berat_kg'], 2, ',', '.'), '0'), ',')) ?></td>
            <td><?= h(rupiah($t['total_biaya'])) ?></td>
            <td><?= h(ucfirst($t['metode'])) ?></td>
            <td>
<?php if ($t['status_pembayaran'] === 'lunas'): ?>
              <span class="lencana lunas">Lunas</span>
<?php else: ?>
              <form method="post" action="<?= h(url('transaksi/edit', ['id' => (int) $t['id_transaksi']])) ?>">
                <input type="hidden" name="aksi" value="lunas">
                <?php kembaliHidden(); ?>
                <button class="kecil" type="submit">Tandai Lunas</button>
              </form>
<?php endif; ?>
            </td>
            <td><?php pilihStatus($t); ?></td>
            <td class="nowrap"><?= h(tgl($t['tanggal_keluar'])) ?></td>
            <td class="aksi">
              <a href="<?= h(url('transaksi/edit', ['id' => (int) $t['id_transaksi']] + cariQuery())) ?>">Rincian</a> ·
              <form method="post" action="<?= h(url('transaksi/hapus')) ?>" onsubmit="return confirm('Hapus transaksi ini?')">
                <input type="hidden" name="id" value="<?= (int) $t['id_transaksi'] ?>">
                <?php kembaliHidden(); ?>
                <button class="polos" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
<?php endforeach; ?>
<?php if (!$daftar): ?>
          <tr><td class="kosong" colspan="11"><?= $noWa !== '' ? 'Tidak ada transaksi dengan No WA tersebut.' : 'Belum ada transaksi.' ?></td></tr>
<?php endif; ?>
        </tbody>
      </table>
    </div>
