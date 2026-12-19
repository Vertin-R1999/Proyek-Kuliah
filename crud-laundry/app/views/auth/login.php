<!DOCTYPE html>
<html lang="id">
<head>
<?php require __DIR__ . '/../partials/head.php'; ?>
</head>
<body class="masuk">
<main class="masuk-kartu">
  <a class="kembali" href="<?= h(url()) ?>">&larr; Kembali ke halaman pelanggan</a>
  <h1 translate="no">Diva Laundry</h1>
  <h2>Login Admin</h2>
  <?php pesan($error); ?>
  <form method="post">
    <label for="username">Username</label>
    <input id="username" name="username" autocomplete="username" spellcheck="false" required value="<?= h($_POST['username'] ?? '') ?>">
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button class="tombol" type="submit">Masuk</button>
  </form>
</main>
</body>
</html>
