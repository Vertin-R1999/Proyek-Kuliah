<?php
pesan($error);
$v = fn(string $k, string $d = ''): string => h((string) ($_POST[$k] ?? $d));
?>
    <form class="form" method="post" name="transaksi">
      <label for="tanggal_masuk">Tanggal masuk</label>
      <input id="tanggal_masuk" name="tanggal_masuk" type="date" required value="<?= $v('tanggal_masuk', date('Y-m-d')) ?>">
      <label for="nama">Nama pelanggan</label>
      <input id="nama" name="nama" autocomplete="off" required value="<?= $v('nama') ?>">
<?php fieldWa('No HP', (string) ($_POST['no_wa'] ?? '')); ?>
      <label for="alamat">Alamat</label>
      <input id="alamat" name="alamat" autocomplete="off" value="<?= $v('alamat') ?>">
      <label for="gender">Jenis kelamin</label>
      <select id="gender" name="gender">
        <option value="">-</option>
<?php foreach (['Laki-laki', 'Perempuan'] as $g): ?>
        <option<?= ($_POST['gender'] ?? '') === $g ? ' selected' : '' ?>><?= $g ?></option>
<?php endforeach; ?>
      </select>
      <label for="id_layanan">Layanan</label>
      <select id="id_layanan" name="id_layanan" required>
        <option value="" data-tarif="0">Pilih layanan…</option>
<?php foreach ($layanan as $l): ?>
        <option value="<?= (int) $l['id_layanan'] ?>" data-tarif="<?= h($l['tarif_per_kg']) ?>"<?= (int) ($_POST['id_layanan'] ?? 0) === (int) $l['id_layanan'] ? ' selected' : '' ?>><?= h($l['nama_layanan']) ?> (<?= h(rupiah($l['tarif_per_kg'])) ?>/kg)</option>
<?php endforeach; ?>
      </select>
      <label for="berat_kg">Berat (kg)</label>
      <input id="berat_kg" name="berat_kg" type="number" inputmode="decimal" min="0.1" step="0.1" autocomplete="off" placeholder="Kosongkan untuk sepatu/sprei…" value="<?= $v('berat_kg') ?>">
      <p class="catatan">Opsional jika layanan seperti sepatu atau sprei; kosong dihitung 1.</p>
      <label for="metode">Metode pembayaran</label>
      <select id="metode" name="metode" required>
<?php foreach (TransaksiRepository::METODE as $m): ?>
        <option value="<?= $m ?>"<?= ($_POST['metode'] ?? '') === $m ? ' selected' : '' ?>><?= ucfirst($m) ?></option>
<?php endforeach; ?>
      </select>
      <label for="total">Total harga</label>
      <output id="total" class="total" for="id_layanan berat_kg">Rp&nbsp;0</output>
      <button type="submit">Simpan Transaksi</button>
    </form>
    <script>
      const f = document.forms.transaksi, total = document.getElementById('total');
      const hitung = () => {
        const tarif = Number(f.id_layanan.selectedOptions[0].dataset.tarif) || 0;
        total.textContent = 'Rp\u00a0' + Math.round(tarif * (parseFloat(f.berat_kg.value) || 1)).toLocaleString('id-ID');
      };
      f.addEventListener('input', hitung);
      hitung();
    </script>
