<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Input Data Barang</title>
</head>
<body>
<form method="post" action="proses_simpan.php">
<table width="40%" border="1" align="center" cellpadding="5" cellspacing="0">
    <tr>
        <td colspan="2" align="center" bgcolor="#CCFF66">DATA BARANG</td>
    </tr>
    <tr>
        <td width="34%">Kode Barang</td>
        <td width="66%">
            <input name="kode_brg" type="text" id="kode_brg">
        </td>
    </tr>
    <tr>
        <td>Nama Barang</td>
        <td>
            <textarea name="nama_brg" wrap="soft" id="nama_brg" size="50"></textarea>
        </td>
    </tr>
    <tr>
        <td>Harga Barang</td>
        <td>
            <input type="text" name="harga_brg" id="harga_brg">
        </td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            <input type="submit" name="submit" id="submit" value="Simpan">
        </td>
    </tr>
</table>
</form>

<a href="barang.php">+ View Barang</a>
</body>
</html>