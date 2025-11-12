<?php
include "koneksi.php";

$id = $_POST['id'];
$kode = $_POST['kode_barang'];
$nama = $_POST['nama_barang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$sql = "UPDATE barang SET 
        kode_barang='$kode',
        nama_barang='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'";

if (mysqli_query($koneksi, $sql)) {
    echo "Data berhasil diupdate. <a href='lihat_data.php'>Kembali</a>";
} else {
    echo "Error: " . mysqli_error($koneksi);
}
?>