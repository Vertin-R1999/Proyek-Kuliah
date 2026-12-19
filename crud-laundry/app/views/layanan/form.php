<?php pesan($error); ?>
    <form class="form" method="post">
      <label for="nama_layanan">Nama layanan</label>
      <input id="nama_layanan" name="nama_layanan" autocomplete="off" maxlength="100" required placeholder="Mis. Cuci Karpet…" value="<?= h($nilai['nama_layanan'] ?? '') ?>">
      <label for="tarif_per_kg">Tarif per kg (Rp)</label>
      <input id="tarif_per_kg" name="tarif_per_kg" type="number" inputmode="numeric" min="1" step="1" autocomplete="off" required placeholder="7000…" value="<?= h(isset($nilai['tarif_per_kg']) ? (string) (int) $nilai['tarif_per_kg'] : '') ?>">
      <p class="catatan">Mengubah tarif hanya berlaku untuk transaksi berikutnya.</p>
      <button type="submit"><?= h($tombol) ?></button>
      <a href="<?= h(url('layanan')) ?>">Batal</a>
    </form>
