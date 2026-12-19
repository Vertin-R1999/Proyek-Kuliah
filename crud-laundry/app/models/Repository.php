<?php
declare(strict_types=1);

abstract class Repository
{
    public function __construct(protected PDO $db)
    {
    }

    protected function q(string $sql, array $params = [], string $pesanDuplikat = 'Data sudah ada atau masih dipakai.'): PDOStatement
    {
        try {
            $st = $this->db->prepare($sql);
            $st->execute($params);
            return $st;
        } catch (PDOException $e) {
            throw self::galat($e, $pesanDuplikat);
        }
    }

    protected static function galat(PDOException $e, string $pesanDuplikat = 'Data sudah ada atau masih dipakai.'): RuntimeException
    {
        // SQLSTATE 23000 = pelanggaran UNIQUE atau foreign key.
        if ($e->getCode() === '23000') {
            return new RuntimeException($pesanDuplikat);
        }
        error_log($e->getMessage());
        return new RuntimeException('Terjadi kesalahan pada database.');
    }
}
