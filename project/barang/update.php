<?php
require "../database.php";
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$barang = mysqli_fetch_assoc($data);

$kategori = mysqli_query($conn, "SELECT * FROM kategori");

if (isset($_POST['update'])) {
    $nama = $_POST['nama_barang'];
    $kategori_id = $_POST['kategori'];
    $stok = $_POST['jumlah_stok'];
    $harga = $_POST['harga_barang'];
    $tanggal = $_POST['tanggal_masuk'];

    mysqli_query($conn, "UPDATE barang SET 
        nama_barang='$nama',
        kategori_id='$kategori_id',
        jumlah_stok='$stok',
        harga_barang='$harga',
        tanggal_masuk='$tanggal'
        WHERE id='$id'
    ");

    header("Location: ../index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Barang</title>

<style>
    body {
        background: linear-gradient(135deg, #eef2f7, #d9e4f5);
        font-family: Arial, sans-serif;
        padding: 20px;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #1a1a1a;
        font-size: 28px;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.15);
        animation: fadeDown 0.5s ease;
    }

    form {
        background: white;
        width: 480px;
        margin: auto;
        padding: 28px;
        border-radius: 12px;
        border-top: 6px solid #007bff;
        box-shadow: 0 6px 15px rgba(0,0,0,0.18);
        animation: fadeIn 0.5s ease;
    }

    label {
        font-weight: bold;
        margin-bottom: 6px;
        display: inline-block;
        color: #333;
        font-size: 14px;
    }

    input, select {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 15px;
        transition: all 0.25s ease;
        background: #f8f9fa;
    }

    input:hover, select:hover {
        background: #ffffff;
    }

    input:focus, select:focus {
        border-color: #007bff;
        background: #fff;
        box-shadow: 0 0 8px rgba(0,123,255,0.4);
        outline: none;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #007bff;
        border: none;
        margin-top: 15px;
        color: white;
        font-size: 17px;
        font-weight: bold;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
        letter-spacing: 0.5px;
    }

    button:hover {
        background: #0056b3;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    a {
        display: block;
        text-align: center;
        margin-top: 18px;
        text-decoration: none;
        font-weight: bold;
        color: #444;
        background: #e9ecef;
        padding: 12px;
        border-radius: 6px;
        width: 480px;
        margin-left: auto;
        margin-right: auto;
        transition: 0.25s;
        font-size: 15px;
    }

    a:hover {
        background: #d6d8db;
        color: #000;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(0,0,0,0.18);
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(12px);}
        to {opacity: 1; transform: translateY(0);}
    }

    @keyframes fadeDown {
        from {opacity: 0; transform: translateY(-10px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>

</head>
<body>

<h2>Edit Barang</h2>

<form method="POST">

    <label>Nama Barang:</label>
    <input type="text" name="nama_barang" value="<?= $barang['nama_barang'] ?>" required>

    <br><br>

    <label>Kategori:</label>
    <select name="kategori">
    <?php while($k = mysqli_fetch_assoc($kategori)): ?>
        <option value="<?= $k['id'] ?>" <?= ($k['id']==$barang['kategori_id']) ? 'selected' : '' ?>>
            <?= $k['nama_kategori'] ?>
        </option>
    <?php endwhile; ?>
    </select>

    <br><br>

    <label>Jumlah Stok:</label>
    <input type="number" name="jumlah_stok" value="<?= $barang['jumlah_stok'] ?>" required>

    <br><br>

    <label>Harga Barang:</label>
    <input type="number" name="harga_barang" value="<?= $barang['harga_barang'] ?>" required>

    <br><br>

    <label>Tanggal Masuk:</label>
    <input type="date" name="tanggal_masuk" value="<?= $barang['tanggal_masuk'] ?>" required>

    <br><br>

    <button type="submit" name="update">Update</button>

</form>

<a href="../index.php">Kembali</a>

</body>
</html>
