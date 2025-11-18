<?php
include "../database.php";
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kategori'];

    if ($nama == "") {
        $error = "Nama kategori tidak boleh kosong!";
    } else {
        mysqli_query($conn, "INSERT INTO kategori (nama_kategori) VALUES ('$nama')");
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h2>Tambah Kategori</h2>

<form method="POST">
    <label>Nama Kategori</label><br>
    <input type="text" name="nama_kategori"><br><br>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <button type="submit" name="submit" class="btn">Simpan</button>
    <a href="index.php" class="btn">Batal</a>
</form>

</body>
</html>
