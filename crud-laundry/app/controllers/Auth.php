<?php
declare(strict_types=1);

class Auth
{
    public static function mulai(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // SameSite=Lax menahan CSRF pada form POST dari situs lain.
            session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
            session_start();
        }
    }

    public static function login(int $idAdmin): void
    {
        self::mulai();
        session_regenerate_id(true);
        $_SESSION['id_admin'] = $idAdmin;
    }

    public static function logout(): void
    {
        self::mulai();
        $_SESSION = [];
        session_destroy();
    }

    public static function wajibLogin(): int
    {
        self::mulai();
        if (empty($_SESSION['id_admin'])) {
            header('Location: ' . url('login'));
            exit;
        }
        return (int) $_SESSION['id_admin'];
    }
}
