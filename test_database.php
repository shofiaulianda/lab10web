<?php
require_once __DIR__ . '/config.php';

$conn = new mysqli(
    $config["host"],
    $config["username"],
    $config["password"],
    $config["db_name"]
);

if ($conn->connect_error) {
    die("<h2>Koneksi Gagal!</h2>" . $conn->connect_error);
}

echo "<h2>Koneksi Database Berhasil!</h2>";
echo "Database latihan_oop berhasil terhubung.";

$conn->close();
?>