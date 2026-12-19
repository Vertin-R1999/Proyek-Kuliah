<?php
declare(strict_types=1);

class UserRepository extends Repository
{
    public function login(string $username, string $password): ?array
    {
        // shortcut: password disimpan teks biasa (proyek kuliah), ganti ke password_hash/password_verify bila dipakai sungguhan.
        $u = $this->q('SELECT id_admin, username, password FROM `user` WHERE username = ?', [trim($username)])->fetch();
        return $u && hash_equals($u['password'], $password) ? $u : null;
    }

    public function ubahUsername(int $idAdmin, string $username): void
    {
        $username = trim($username);
        if ($username === '' || strlen($username) > 50) {
            throw new RuntimeException('Username wajib diisi (maksimal 50 karakter).');
        }
        $this->q('UPDATE `user` SET username = ? WHERE id_admin = ?', [$username, $idAdmin], 'Username sudah dipakai.');
    }

    public function ubahPassword(int $idAdmin, string $lama, string $baru): void
    {
        $u = $this->q('SELECT password FROM `user` WHERE id_admin = ?', [$idAdmin])->fetch();
        if (!$u || !hash_equals($u['password'], $lama)) {
            throw new RuntimeException('Password lama salah.');
        }
        if (strlen($baru) < 8) {
            throw new RuntimeException('Password baru minimal 8 karakter.');
        }
        $this->q('UPDATE `user` SET password = ? WHERE id_admin = ?', [$baru, $idAdmin]);
    }
}
