<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
$row = mysqli_fetch_array($data);
?>

<h2>Edit Data Barang</h2>
<form method="POST" action="proses_edit.php">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">

    Kode Barang:<br>
    <input type="text" name="kode_barang" value="<?= $row['kode_barang'] ?>"><br><br>

    Nama Barang:<br>
    <input type="text" name="nama_barang" value="<?= $row['nama_barang'] ?>"><br><br>

    Harga:<br>
    <input type="number" name="harga" value="<?= $row['harga'] ?>"><br><br>

    Stok:<br>
    <input type="number" name="stok" value="<?= $row['stok'] ?>"><br><br>

    <button type="submit">Update</button>
</form>