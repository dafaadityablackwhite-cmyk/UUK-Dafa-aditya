<?php
class Database
{
    private PDO $pdo;

    public function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            // samakan zona waktu database dengan PHP agar CURRENT_TIMESTAMP benar
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '" . DB_TZ_OFFSET . "'",
        ]);
    }

    public function getConnection(): PDO
    {
        return $this->pdo;
    }
}
