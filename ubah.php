
<?php

$id = $_GET["id"] ?? -1;
$artikel = $_SESSION["artikel"][$id] ?? null;

if (!$artikel) {
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {

        $_SESSION["artikel"][$id] = [
            "judul" => $judul,
            "isi" => $isi
        ];

        echo "<p>Artikel berhasil diubah!</p>";
        echo '<a href="/lab10_php_oop/artikel/index">Kembali ke Daftar Artikel</a>';

        return;
    }
}

?>

<h2>Ubah Artikel</h2>

<form method="post" action="/lab10_php_oop/artikel/ubah?id=<?= urlencode((string) $id) ?>">

    <label>Judul Artikel</label><br>
    <input type="text" name="judul" value="<?= htmlspecialchars($artikel["judul"], ENT_QUOTES, "UTF-8") ?>" required><br><br>

    <label>Isi Artikel</label><br>
    <textarea name="isi" rows="5" required><?= htmlspecialchars($artikel["isi"], ENT_QUOTES, "UTF-8") ?></textarea><br><br>

    <button type="submit">Simpan Perubahan</button>

</form>
