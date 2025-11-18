<?php
include "../database.php";
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">

<style>
    body {
        font-family: Arial, sans-serif;
        background: #eef3ff;
        margin: 0;
        padding: 20px;
    }

    h2 {
        color: #2b4eff;
        text-align: center;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn {
        background: #2b4eff;
        color: #fff;
        padding: 10px 15px;
        border-radius: 6px;
        text-decoration: none;
        margin-right: 10px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn:hover {
        background: #1733cc;
    }

    .tabel {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }

    .tabel th {
        background: #2b4eff;
        color: white;
        padding: 12px;
        text-transform: uppercase;
        font-size: 14px;
    }

    .tabel td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    .tabel tr:nth-child(even) {
        background: #f0f4ff;
    }

    .tabel tr:hover {
        background: #dce5ff;
    }

    a {
        color: #2b4eff;
        font-weight: bold;
        text-decoration: none;
    }

    a:hover {
        color: #1733cc;
        text-decoration: underline;
    }
</style>

</head>
<body>

<h2>Daftar Kategori</h2>

<a href="create.php" class="btn">+ Tambah Kategori</a>
<a href="../index.php" class="btn">Kembali ke Barang</a>

<table border="1" class="tabel">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama_kategori'] ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Hapus kategori?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
