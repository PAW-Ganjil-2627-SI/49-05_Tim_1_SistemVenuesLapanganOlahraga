<?php
require "koneksi.php";
$hasil = mysqli_query($koneksi, "SELECT * FROM peralatan ORDER BY id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rental Alat Olahraga</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Rental Alat Olahraga</h1>
    <hr>
    <h2>Data Perlengkapan Olahraga</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th>Kategori</th>
            <th>Tarif Sewa</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row["nama_alat"]) ?></td>
            <td><?= htmlspecialchars($row["kategori"]) ?></td>
            <td>Rp<?= number_format($row["tarif_sewa"], 0, ",", ".") ?> / jam</td>
            <td>

                <a href="edit.php?id=<?= $row["id"] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $row["id"] ?>"
                   onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>

        </tr>
        <?php } ?>
    </table>

    <div class="kanan">
        <a class="btn" href="tambah.php">Tambah Peralatan</a>
    </div>
</div>
</body>
</html>
