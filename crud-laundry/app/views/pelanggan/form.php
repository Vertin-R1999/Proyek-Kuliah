<?php pesan($error); ?>
    <form class="form" method="post">
      <label for="nama">Nama</label>
       <input id="nama" name="nama" autocomplete="off" required pattern="\D*" title="Nama tidak boleh mengandung angka" value="<?= h($nilai['nama'] ?? '') ?>">
<?php fieldWa('No WA', (string) ($nilai['no_wa'] ?? '')); ?>
      <label for="alamat">Alamat</label>
      <input id="alamat" name="alamat" autocomplete="off" value="<?= h($nilai['alamat'] ?? '') ?>">
      <label for="gender">Jenis kelamin</label>
      <select id="gender" name="gender">
        <option value="">-</option>
<?php foreach (['Laki-laki', 'Perempuan'] as $g): ?>
        <option<?= ($nilai['gender'] ?? '') === $g ? ' selected' : '' ?>><?= $g ?></option>
<?php endforeach; ?>
      </select>
      <button type="submit"><?= h($tombol) ?></button>
      <a href="<?= h($kembali) ?>">Batal</a>
    </form>
