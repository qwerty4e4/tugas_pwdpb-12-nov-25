<?php
include "koneksi.php";

$kode = $_POST['kode_barang'];
$nama = $_POST['nama_barang'];
$harga = $_POST['harga'];
$stok = $_POST['stok'];

$sql = "INSERT INTO barang (kode_barang, nama_barang, harga, stok)
        VALUES ('$kode', '$nama', '$harga', '$stok')";

if (mysqli_query($koneksi, $sql)) {
    echo "Data berhasil disimpan. <a href='lihat_data.php'>Lihat Data</a>";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($koneksi);
}
?>