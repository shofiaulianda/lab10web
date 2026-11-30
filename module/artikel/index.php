
<h2>Data Artikel</h2>

<p>Selamat datang di halaman data artikel.</p>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Judul Artikel</th>
        <th>Aksi</th>
    </tr>

    <?php
    if (!empty($_SESSION["artikel"])) {
        $no = 1;

        foreach ($_SESSION["artikel"] as $id => $artikel) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . htmlspecialchars($artikel["judul"]) . "</td>";
            echo '<td><a href="index.php?module=artikel&page=ubah&id=' . $id . '">Ubah</a></td>';
            echo "</tr>";
        }
    }
    ?>
</table>

<br>

<a href="index.php?module=artikel&page=tambah">Tambah Artikel</a>
