<?php
// koneksi.php (langsung di sini supaya satu file)
$hostname = "localhost";
$database = "db_barang";
$username = "root";
$password = "";

$koneksi = mysqli_connect($hostname, $username, $password, $database);
if (!$koneksi) {
    die("Koneksi Tidak Berhasil: " . mysqli_connect_error());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data Barang</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin: 10px auto; }
        table, th, td { border: 1px solid #999; padding: 6px; }
        th { background: #CCFF66; }
        td.right { text-align: right; }
    </style>
</head>
<body>

<table width="80%" border="1" align="center" cellpadding="3" cellspacing="0">
    <tr>
        <th colspan="3" align="center">DATA BARANG</th>
    </tr>
    <tr>
        <th width="27%">Kode Barang</th>
        <th width="32%">Nama Barang</th>
        <th width="41%">Harga Barang</th>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "SELECT * FROM barang");
if (!$query) {
    echo "<tr><td colspan='3'>Query error: " . mysqli_error($koneksi) . "</td></tr>";
} else {
    while ($data = mysqli_fetch_array($query)) {
        // pastikan kolom tabel: kode_barang, nama_barang, harga
        $kode = isset($data['kode_barang']) ? $data['kode_barang'] : (isset($data[0]) ? $data[0] : '');
        $nama = isset($data['nama_barang']) ? $data['nama_barang'] : (isset($data[1]) ? $data[1] : '');
        $harga = isset($data['harga']) ? $data['harga'] : (isset($data[2]) ? $data[2] : '');
        echo "<tr>";
        echo "<td align='center'>{$kode}</td>";
        echo "<td>{$nama}</td>";
        echo "<td class='right'>Rp. " . number_format((float)$harga, 0, ',', '.') . "</td>";
        echo "</tr>";
        $no++;
    }
}
?>
</table>

<br>
<div style="text-align:center;">
    <a href="insert.php">+ Add Barang</a>
</div>

</body>
</html>