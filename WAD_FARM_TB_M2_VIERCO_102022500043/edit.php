<?php
require "koneksi.php";

$id = (int) ($_GET["id"] ?? 0);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_alat  = trim($_POST["nama_alat"]);
    $kategori   = $_POST["kategori"];
    $tarif_sewa = (int) $_POST["tarif_sewa"];

    $stmt = mysqli_prepare($koneksi, "UPDATE peralatan SET nama_alat = ?, kategori = ?, tarif_sewa = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssii", $nama_alat, $kategori, $tarif_sewa, $id);
    mysqli_stmt_execute($stmt);

    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($koneksi, "SELECT * FROM peralatan WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data  = mysqli_fetch_assoc($hasil);

if (!$data) {
    die("Data tidak ditemukan.");
}

$daftar_kategori = ["Raket", "Bola", "Sepatu"];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Perlengkapan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container kecil">
    <h2>Edit Perlengkapan</h2>

    <form action="edit.php?id=<?= $id ?>" method="POST">
        <label>Nama Alat:</label><br>
        <input type="text" name="nama_alat" value="<?= htmlspecialchars($data["nama_alat"]) ?>" required><br><br>

        <label>Kategori:</label><br>
        <select name="kategori">
            <?php foreach ($daftar_kategori as $k) { ?>
            <option value="<?= $k ?>" <?= $k == $data["kategori"] ? "selected" : "" ?>><?= $k ?></option>
            <?php } ?>
        </select><br><br>

        <label>Tarif Sewa (Rp / jam):</label><br>
        <input type="number" name="tarif_sewa" min="0" value="<?= $data["tarif_sewa"] ?>" required><br><br>

        <div class="baris-tombol">
            <button type="submit">Update</button>
            <a class="btn" href="index.php">Kembali</a>
        </div>
    </form>
</div>
</body>
</html>
