<?php
declare(strict_types=1);

class Database
{
    private const DSN  = 'mysql:host=localhost;dbname=db_diva_laundry;charset=utf8mb4';
    private const USER = 'root';
    private const PASS = '';

    private static ?PDO $pdo = null;

    public static function koneksi(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(self::DSN, self::USER, self::PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                error_log($e->getMessage());
                throw new RuntimeException('Koneksi database gagal.');
            }
        }
        return self::$pdo;
    }
}
