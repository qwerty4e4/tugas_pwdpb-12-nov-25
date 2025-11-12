<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM barang");
?>

<h2>Data Barang</h2>
<a href="form_input.php">Tambah Barang</a> |
<a href="cari_data.php">Cari Barang</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_array($data)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['kode_barang'] ?></td>
        <td><?= $row['nama_barang'] ?></td>
        <td><?= $row['harga'] ?></td>
        <td><?= $row['stok'] ?></td>
        <td>
            <a href="edit_data.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete_data.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>