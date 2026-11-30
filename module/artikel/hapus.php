<?php
$id = $_GET["id"] ?? -1;

if (isset($_SESSION["artikel"][$id])) {
    unset($_SESSION["artikel"][$id]);

    $_SESSION["artikel"] = array_values($_SESSION["artikel"]);

    echo "<p>Artikel berhasil dihapus!</p>";
} else {
    echo "<p>Artikel tidak ditemukan.</p>";
}

echo '<a href="/lab10_php_oop/index.php?module=artikel&page=index">Kembali ke Daftar Artikel</a>';
?>