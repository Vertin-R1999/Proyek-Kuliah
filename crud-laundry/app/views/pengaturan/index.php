<?php pesan($error, $sukses); ?>
    <div class="pil-set">
      <details<?= $buka === 'password' ? ' open' : '' ?>>
        <summary>Edit password</summary>
        <form method="post">
          <input type="hidden" name="aksi" value="password">
          <label for="password_lama">Password lama</label>
          <input id="password_lama" name="password_lama" type="password" autocomplete="current-password" required>
          <label for="password_baru">Password baru</label>
          <input id="password_baru" name="password_baru" type="password" autocomplete="new-password" minlength="8" required>
          <label for="password_konfirmasi">Ulangi password baru</label>
          <input id="password_konfirmasi" name="password_konfirmasi" type="password" autocomplete="new-password" minlength="8" required>
          <button type="submit">Simpan Password</button>
        </form>
      </details>
      <details<?= $buka === 'username' ? ' open' : '' ?>>
        <summary>Edit nama akun</summary>
        <form method="post">
          <input type="hidden" name="aksi" value="username">
          <label for="username">Username baru</label>
          <input id="username" name="username" autocomplete="username" spellcheck="false" maxlength="50" required>
          <button type="submit">Simpan Username</button>
        </form>
      </details>
    </div>
