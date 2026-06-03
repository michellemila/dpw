<?php
// koneksi.php — Koneksi database menggunakan OOP

class Database {
    private string $host     = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $dbname   = "db_praktik";

    public mysqli $link;

    public function __construct() {
        $this->link = new mysqli($this->host, $this->username, $this->password, $this->dbname);

        if ($this->link->connect_error) {
            die("Koneksi gagal: " . $this->link->connect_error);
        }

        $this->link->set_charset("utf8");
    }

    public function getConnection(): mysqli {
        return $this->link;
    }

    public function close(): void {
        $this->link->close();
    }
}

// Buat instance global agar bisa di-include di semua halaman
$db   = new Database();
$link = $db->getConnection();   // kompatibel dengan index.php yang pakai $link
