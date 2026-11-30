<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {
        $_SESSION["artikel"][] = [
            "judul" => $judul,
            "isi" => $isi
        ];

        echo "<p>Artikel berhasil ditambahkan!</p>";
        echo '<a href="/lab10_php_oop/index.php?module=artikel&page=index">Lihat Daftar Artikel</a>';
        return;
    }
}
?>

<h2>Tambah Artikel</h2>

<form method="post" action="/lab10_php_oop/index.php?module=artikel&page=tambah">
    <label>Judul Artikel</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" rows="5" required></textarea><br><br>

    <button type="submit">Simpan</button>
</form>