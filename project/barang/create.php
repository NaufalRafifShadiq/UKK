<?php
require "../database.php";

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

$msg = "";

if (isset($_POST['save'])) {
    $nama = $_POST['nama_barang'];
    $kategori_id = $_POST['kategori'];
    $stok = $_POST['jumlah_stok'];
    $harga = $_POST['harga_barang'];
    $tanggal = $_POST['tanggal_masuk'];

    if ($stok < 0 || $harga < 0) {
        $msg = "Stok atau harga tidak boleh negatif!";
    } else {
        mysqli_query($conn, "INSERT INTO barang(nama_barang,kategori_id,jumlah_stok,harga_barang,tanggal_masuk)
        VALUES('$nama','$kategori_id','$stok','$harga','$tanggal')");
        header("Location: ../index.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Barang</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f5f7fa;
        margin: 0;
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: #333;
        font-size: 28px;
        margin-bottom: 20px;
    }

    form {
        width: 420px;
        background: white;
        margin: auto;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 0 12px rgba(0,0,0,0.15);
        border-top: 4px solid #0d6efd;
    }

    input, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd3da;
        border-radius: 6px;
        margin-top: 5px;
        margin-bottom: 15px;
        font-size: 15px;
        transition: .2s;
    }

    input:focus, select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 4px rgba(13,110,253,0.5);
    }

    button {
        width: 100%;
        background: #0d6efd;
        border: none;
        padding: 12px;
        color: white;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: .2s;
    }

    button:hover {
        background: #0b5ed7;
    }

    a {
        text-decoration: none;
        display: block;
        width: 200px;
        margin: 20px auto;
        text-align: center;
        padding: 10px;
        background: #6c757d;
        color: white;
        border-radius: 6px;
        transition: .2s;
    }

    a:hover {
        background: #5a6268;
    }

    p {
        text-align: center;
        font-weight: bold;
    }
</style>

</head>
<body>

<h2>Tambah Barang</h2>
<p style="color:red;"><?= $msg ?></p>

<form method="POST">

    Nama Barang:<br>
    <input type="text" name="nama_barang" required><br>

    Kategori:<br>
    <select name="kategori">
        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id'] ?>"><?= $k['nama_kategori'] ?></option>
        <?php endwhile; ?>
    </select>

    Jumlah Stok:<br>
    <input type="number" name="jumlah_stok" required><br>

    Harga Barang:<br>
    <input type="number" name="harga_barang" required><br>

    Tanggal Masuk:<br>
    <input type="date" name="tanggal_masuk" required><br>

    <button type="submit" name="save">Simpan</button>
</form>

<a href="../index.php">Kembali</a>

</body>
</html>
