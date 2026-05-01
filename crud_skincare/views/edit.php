<?php
require_once "../config/Database.php";
require_once "../models/Skincare.php";

$db = new Database();
$conn = $db->connect();
$skincare = new Skincare($conn);

$id = $_GET['id'];
$data = mysqli_fetch_assoc($skincare->getById($id));

if (isset($_POST['update'])) {
    $skincare->update(
        $id,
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
    background:#007bff; color:white;
}
</style>
</head>

<body>
<div class="box">
<h2>Edit Skincare</h2>

<form method="POST">
<input type="text" name="nama" value="<?= $data['nama_produk'] ?>">
<input type="text" name="brand" value="<?= $data['brand'] ?>">
<input type="text" name="jenis" value="<?= $data['jenis'] ?>">
<input type="number" name="harga" value="<?= $data['harga'] ?>">
<input type="number" name="stok" value="<?= $data['stok'] ?>">
<button name="update">Update</button>
</form>
</div>
</body>
</html>