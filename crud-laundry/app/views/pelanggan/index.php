<?php
pesan($error);
cariAdmin($noWa, '<a class="tombol" href="' . h(url('pelanggan/tambah')) . '">Tambah Pelanggan</a>');
?>
    <div class="tabel">
      <table>
        <thead><tr><th>No</th><th>ID Pelanggan</th><th>Nama</th><th>No WA</th><th>Alamat</th><th>Jenis kelamin</th><th>Aksi</th></tr></thead>
        <tbody>
<?php foreach ($daftar as $i => $p): ?>
          <tr>
            <td><?= $i + 1 ?>.</td>
            <td><?= (int) $p['id_pelanggan'] ?></td>
            <td><?= h($p['nama']) ?></td>
            <td>+<?= h($p['no_wa']) ?></td>
            <td><?= h($p['alamat']) ?: '-' ?></td>
            <td><?= h($p['gender']) ?: '-' ?></td>
            <td class="aksi">
              <a href="<?= h(url('pelanggan/edit', ['id' => (int) $p['id_pelanggan']] + cariQuery())) ?>">Edit</a> ·
              <form method="post" action="<?= h(url('pelanggan/hapus')) ?>" onsubmit="return confirm('Hapus pelanggan ini?')">
                <input type="hidden" name="id" value="<?= (int) $p['id_pelanggan'] ?>">
                <?php kembaliHidden(); ?>
                <button class="polos" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
<?php endforeach; ?>
<?php if (!$daftar): ?>
          <tr><td class="kosong" colspan="7"><?= $noWa !== '' ? 'Tidak ada pelanggan dengan No WA tersebut.' : 'Belum ada pelanggan.' ?></td></tr>
<?php endif; ?>
        </tbody>
      </table>
    </div>
