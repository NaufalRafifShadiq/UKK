<?php
include "../database.php";
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kategori WHERE id = $id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kategori'];

    if ($nama == "") {
        $error = "Nama kategori wajib diisi!";
    } else {
        mysqli_query($conn, "UPDATE kategori SET nama_kategori='$nama' WHERE id=$id");
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>

<h2>Edit Kategori</h2>

<form method="POST">
    <label>Nama Kategori</label><br>
    <input type="text" name="nama_kategori" value="<?= $row['nama_kategori'] ?>"><br><br>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    <button type="submit" name="submit" class="btn">Update</button>
    <a href="index.php" class="btn">Batal</a>
</form>

</body>
</html>
