<?php
class Database {
    private string $host = "localhost";
    private string $db_name = "assignment1_db";
    private string $username = "root";
    private string $password = ""; // XAMPP default is empty
    public ?PDO $conn = null;

    public function connect(): PDO {
        if ($this->conn) return $this->conn;

        $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];

        $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        return $this->conn;
    }
}