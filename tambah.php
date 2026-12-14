<?php
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_alat  = trim($_POST["nama_alat"]);
    $kategori   = $_POST["kategori"];
    $tarif_sewa = (int) $_POST["tarif_sewa"];

    $stmt = mysqli_prepare($koneksi, "INSERT INTO peralatan (nama_alat, kategori, tarif_sewa) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssi", $nama_alat, $kategori, $tarif_sewa);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Perlengkapan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container kecil">
    <h2>Tambah Perlengkapan</h2>

    <form action="tambah.php" method="POST">
        <label>Nama Alat:</label><br>
        <input type="text" name="nama_alat" required><br><br>

        <label>Kategori:</label><br>
        <select name="kategori">
            <option value="Raket">Raket</option>
            <option value="Bola">Bola</option>
            <option value="Sepatu">Sepatu</option>
        </select><br><br>

        <label>Tarif Sewa (Rp / jam):</label><br>
        <input type="number" name="tarif_sewa" min="0" required><br><br>

        <button type="submit">Simpan</button>

        <a href="index.php">
        <button type="button">Kembali</button>
        </a>

    </form>
</div>
</body>
</html>