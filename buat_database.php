<?php
require_once __DIR__ . '/config.php';

$conn = new mysqli(
    $config["host"],
    $config["username"],
    $config["password"]
);

if ($conn->connect_error) {
    die("Koneksi ke MySQL gagal: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS latihan_oop");

$conn->select_db("latihan_oop");

$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
)";

if ($conn->query($sql)) {
    echo "<h2>Database berhasil dibuat!</h2>";
    echo "<p>Database latihan_oop dan tabel users sudah tersedia.</p>";
} else {
    echo "Gagal membuat tabel: " . $conn->error;
}

$conn->close();
?>