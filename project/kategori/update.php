<?php
require '../database.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM kategori WHERE id=$id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Kategori tidak ditemukan!");
}

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kategori'];

    if ($nama == "") {
        $error = "Nama kategori tidak boleh kosong!";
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

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fa;
            margin: 0;
            padding: 0;
        }

        h2 {
            background: #0d6efd;
            color: white;
            padding: 15px 20px;
            margin: 0 0 20px 0;
            text-align: center;
            border-bottom: 4px solid #084298;
            font-weight: 600;
        }

        form {
            width: 350px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.15);
        }

        label {
            font-weight: bold;
            color: #333;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #bbb;
            border-radius: 6px;
            font-size: 15px;
            transition: 0.2s;
        }

        input[type="text"]:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 4px rgba(13,110,253,0.4);
            outline: none;
        }

        .btn-edit {
            background: #198754;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.2s;
        }

        .btn-edit:hover {
            background: #146c43;
        }

        .btn {
            background: #6c757d;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 10px;
            text-decoration: none;
            font-size: 15px;
        }

        .btn:hover {
            background: #5c636a;
        }

        .error {
            color: #dc3545;
            background: #f8d7da;
            border: 1px solid #f5c2c7;
            padding: 10px;
            margin: 0 auto 20px;
            width: 350px;
            border-radius: 6px;
            text-align: center;
            font-size: 14px;
        }
    </style>

</head>
<body>

<h2>Edit Kategori</h2>

<?php if (isset($error)) { echo "<p class='error'>$error</p>"; } ?>

<form method="post">
    <label>Nama Kategori:</label><br>
    <input type="text" name="nama_kategori" value="<?= $data['nama_kategori']; ?>"><br><br>

    <button type="submit" name="submit" class="btn-edit">Update</button>
    <a href="index.php" class="btn">Batal</a>
</form>

</body>
</html>
