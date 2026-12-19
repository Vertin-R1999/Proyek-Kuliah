<?php
function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// Alamat relatif ke public/index.php; param kosong atau null dibuang.
function url(string $rute = '', array $q = []): string
{
    if ($rute !== '') {
        $q = ['r' => $rute] + $q;
    }
    $q = array_filter($q, fn($v) => $v !== null && $v !== '');
    return 'index.php' . ($q ? '?' . http_build_query($q) : '');
}

function labelStatus(string $s): string
{
    return ['baru_diterima' => 'Baru diterima', 'diproses' => 'Diproses', 'belum_diambil' => 'Belum diambil', 'sudah_diambil' => 'Sudah diambil'][$s] ?? $s;
}

function rupiah(float|string $n): string
{
    return 'Rp' . "\u{a0}" . number_format((float) $n, 0, ',', '.');
}

function tgl(?string $d): string
{
    return $d ? date('d-m-Y', strtotime($d)) : '-';
}

function ruteAktif(): string
{
    $r = $_GET['r'] ?? '';
    return is_string($r) ? $r : '';
}

function pesan(?string $error, ?string $sukses = null): void
{
    if ($error) {
        echo '<p class="pesan galat" role="alert">' . h($error) . '</p>';
    }
    if ($sukses) {
        echo '<p class="pesan ok" role="status">' . h($sukses) . '</p>';
    }
}

// Kotak pencarian No WA untuk halaman daftar admin. $aksi = HTML tombol tambahan di sisi kanan.
function cariAdmin(string $noWa, string $aksi = ''): void
{ ?>
    <div class="baris-cari">
      <form class="cari-admin" method="get" action="index.php" role="search">
        <input type="hidden" name="r" value="<?= h(ruteAktif()) ?>">
        <label class="sr" for="cari-wa">Cari berdasarkan No WA</label>
        <input id="cari-wa" name="no_wa" type="tel" inputmode="tel" autocomplete="off" placeholder="Cari No WA, mis. 08123456789…" value="<?= h($noWa) ?>">
        <button type="submit">Cari</button>
<?php if ($noWa !== ''): ?>
        <a href="<?= h(url(ruteAktif())) ?>">Reset</a>
<?php endif; ?>
      </form>
<?= $aksi ?>
    </div>
<?php }

// Param kata kunci pencarian dari URL daftar, dibawa ke tautan Edit/Rincian agar hasil pencarian tidak hilang.
function cariQuery(): array
{
    $q = $_GET['no_wa'] ?? '';
    return is_string($q) && trim($q) !== '' ? ['cari' => trim($q)] : [];
}

// Dipakai di form aksi pada halaman daftar: membawa halaman asal + kata kunci pencarian.
function kembaliHidden(): void
{
    echo '<input type="hidden" name="hal" value="' . h(ruteAktif()) . '">';
    foreach (cariQuery() as $v) {
        echo '<input type="hidden" name="cari" value="' . h($v) . '">';
    }
}

function pilihStatus(array $t): void
{ ?>
<form method="post" action="<?= h(url('transaksi/edit', ['id' => (int) $t['id_transaksi']])) ?>">
  <input type="hidden" name="aksi" value="status">
  <?php kembaliHidden(); ?>
  <label class="sr" for="st<?= (int) $t['id_transaksi'] ?>">Status <?= h($t['nama']) ?></label>
  <select class="mini" id="st<?= (int) $t['id_transaksi'] ?>" name="status_progres">
<?php foreach (TransaksiRepository::STATUS as $s): ?>
    <option value="<?= $s ?>"<?= $t['status_progres'] === $s ? ' selected' : '' ?>><?= h(labelStatus($s)) ?></option>
<?php endforeach; ?>
  </select>
  <button class="kecil" type="submit">Simpan</button>
</form>
<?php }

// Pola ini harus sejalan dengan PelangganRepository::validWa(); server tetap penentu akhir.
function fieldWa(string $label, string $nilai): void
{ ?>
      <label for="no_wa"><?= h($label) ?></label>
      <input id="no_wa" name="no_wa" type="tel" inputmode="tel" autocomplete="off" required maxlength="16" pattern="08[0-9]{8,11}|\+?62[0-9]{9,12}" title="Awali dengan 08 atau 62, total 10-14 digit tanpa spasi" placeholder="08123456789…" value="<?= h($nilai) ?>">
<?php }
