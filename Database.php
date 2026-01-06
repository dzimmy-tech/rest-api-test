<?php

class Database {
    private $host = "localhost";
    private $db_name = "test_api"; // nama database
    private $username = "postgres"; // user default PostgreSQL
    private $password = "Postgres123!"; // ganti sesuai password PostgreSQL
    public $conn;

    public function connect() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "pgsql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Connection error: " . $e->getMessage();
        }
        return $this->conn;
    }
}
?>
