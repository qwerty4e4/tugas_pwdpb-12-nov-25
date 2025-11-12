<form method="GET" action="">
    <h2>Cari Data Barang</h2>
    <input type="text" name="keyword" placeholder="Masukkan nama barang...">
    <button type="submit">Cari</button>
</form>

<?php
include "koneksi.php";
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $data = mysqli_query($koneksi, "SELECT * FROM barang WHERE nama_barang LIKE '%$keyword%'");
    echo "<h3>Hasil Pencarian: $keyword</h3>";
    echo "<table border='1' cellpadding='8'>
            <tr><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th></tr>";
    while ($row = mysqli_fetch_array($data)) {
        echo "<tr>
                <td>{$row['kode_barang']}</td>
                <td>{$row['nama_barang']}</td>
                <td>{$row['harga']}</td>
                <td>{$row['stok']}</td>
              </tr>";
    }
    echo "</table>";
}
?>