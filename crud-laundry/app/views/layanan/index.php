<?php pesan($error); ?>
    <div class="aksi-atas"><a class="tombol" href="<?= h(url('layanan/tambah')) ?>">Tambah Layanan</a></div>
    <div class="tabel">
      <table>
        <thead><tr><th>No</th><th>Nama layanan</th><th>Tarif per kg</th><th>Aksi</th></tr></thead>
        <tbody>
<?php foreach ($daftar as $i => $l): ?>
          <tr>
            <td><?= $i + 1 ?>.</td>
            <td><?= h($l['nama_layanan']) ?></td>
            <td><?= h(rupiah($l['tarif_per_kg'])) ?></td>
            <td class="aksi">
              <a href="<?= h(url('layanan/edit', ['id' => (int) $l['id_layanan']])) ?>">Edit</a> ·
              <form method="post" action="<?= h(url('layanan/hapus')) ?>" onsubmit="return confirm('Hapus layanan ini?')">
                <input type="hidden" name="id" value="<?= (int) $l['id_layanan'] ?>">
                <button class="polos" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
<?php endforeach; ?>
<?php if (!$daftar): ?>
          <tr><td class="kosong" colspan="4">Belum ada layanan.</td></tr>
<?php endif; ?>
        </tbody>
      </table>
    </div>
