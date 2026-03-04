<?php

class Database {
    private static ?Database $instance = null;
    private PDO $conn;

    private string $host    = 'localhost';
    private string $dbname  = 'labexam2_Jerald';
    private string $user    = 'root';
    private string $pass    = '';
    private string $charset = 'utf8mb4';

    private function __construct() {
        $dsn     = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $this->conn = new PDO($dsn, $this->user, $this->pass, $options);
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->conn;
    }
}
?>