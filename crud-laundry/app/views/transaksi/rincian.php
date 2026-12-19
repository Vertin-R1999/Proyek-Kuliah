<?php pesan($error); ?>
<?php if ($transaksi): ?>
    <div class="kartu-stat">
      <div class="stat tanpa-ikon"><p class="stat-label">Pelanggan</p><p class="stat-nilai"><?= h($transaksi['nama']) ?></p></div>
      <div class="stat tanpa-ikon"><p class="stat-label">Total</p><p class="stat-nilai"><?= h(rupiah($transaksi['total_biaya'])) ?></p></div>
      <div class="stat tanpa-ikon"><p class="stat-label">Status</p><p class="stat-nilai"><?= h(labelStatus($transaksi['status_progres'])) ?></p></div>
      <div class="stat tanpa-ikon"><p class="stat-label">Pembayaran</p><p class="stat-nilai"><?= $transaksi['status_pembayaran'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?></p></div>
    </div>
    <div class="tabel" style="margin-top: 28px">
      <table>
        <thead><tr><th>Layanan</th><th>Berat (kg)</th><th>Tarif/kg</th><th>Subtotal</th><th>Catatan</th></tr></thead>
        <tbody>
<?php foreach ($transaksi['items'] as $it): ?>
          <tr>
            <td><?= h($it['nama_layanan']) ?></td>
            <td><?= h((string) (float) $it['berat_kg']) ?></td>
            <td><?= h(rupiah($it['tarif_per_kg'])) ?></td>
            <td><?= h(rupiah($it['subtotal'])) ?></td>
            <td><?= h($it['catatan']) ?: '-' ?></td>
          </tr>
<?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <form method="post" style="margin-top: 24px">
      <input type="hidden" name="aksi" value="status">
      <label for="status_progres">Ubah status</label>
      <select id="status_progres" name="status_progres" class="mini">
<?php foreach (TransaksiRepository::STATUS as $s): ?>
        <option value="<?= $s ?>"<?= $transaksi['status_progres'] === $s ? ' selected' : '' ?>><?= h(labelStatus($s)) ?></option>
<?php endforeach; ?>
      </select>
      <button class="kecil" type="submit">Simpan</button>
    </form>
<?php if ($transaksi['status_pembayaran'] !== 'lunas'): ?>
    <form method="post" style="margin-top: 16px">
      <input type="hidden" name="aksi" value="lunas">
      <button type="submit">Tandai Lunas</button>
    </form>
<?php endif; ?>
<?php endif; ?>
    <p><a href="<?= h($kembali) ?>">Kembali ke daftar</a></p>
