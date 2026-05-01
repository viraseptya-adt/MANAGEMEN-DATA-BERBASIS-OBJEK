<?php
require_once "../config/Database.php";
require_once "../models/Skincare.php";

$db = new Database();
$conn = $db->connect();
$skincare = new Skincare($conn);

if (isset($_POST['simpan'])) {
    $skincare->create(
        $_POST['nama'],
        $_POST['brand'],
        $_POST['jenis'],
        $_POST['harga'],
        $_POST['stok']
    );
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body { font-family:Arial; background:#f4f6f9; }
.box {
    width:400px; margin:80px auto;
    background:white; padding:20px;
}
input {
    width:100%; padding:8px;
    margin:8px 0;
}
button {
    width:100%; padding:10px;
    background:#28a745; color:white;
}
</style>
</head>

<body>
<div class="box">
<h2>Tambah Skincare</h2>

<form method="POST">
<input type="text" name="nama" placeholder="Nama Produk">
<input type="text" name="brand" placeholder="Brand">
<input type="text" name="jenis" placeholder="Jenis (Serum, Toner, dll)">
<input type="number" name="harga" placeholder="Harga">
<input type="number" name="stok" placeholder="Stok">
<button name="simpan">Simpan</button>
</form>
</div>
</body>
</html>