<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require "database.php";

$search = isset($_GET['search']) ? $_GET['search'] : "";
$filter = isset($_GET['kategori']) ? $_GET['kategori'] : "";

$query = "SELECT barang.*, kategori.nama_kategori 
          FROM barang 
          JOIN kategori ON barang.kategori_id = kategori.id 
          WHERE nama_barang LIKE '%$search%'";

if ($filter != "") {
    $query .= " AND kategori_id = '$filter'";
}

$data = mysqli_query($conn, $query);

$kategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Barang</title>
<link rel="stylesheet" href="assets/style.css">

<style>
body.container {
    max-width: 900px;
    margin: 40px auto;
    font-family: Arial, sans-serif;
    background: #f7f9fc;
    color: #333;
}

.title {
    text-align: center;
    background: #0d6efd;
    color: white;
    padding: 15px;
    border-radius: 8px;
}

.welcome {
    text-align: right;
    font-size: 14px;
    margin-bottom: 15px;
}

.logout-btn {
    color: #dc3545;
    font-weight: bold;
    text-decoration: none;
}

.logout-btn:hover {
    text-decoration: underline;
}

.search-bar {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.input-text, .input-select {
    padding: 8px 10px;
    border: 1px solid #ced4da;
    border-radius: 5px;
    flex-grow: 1;
}

.btn {
    padding: 8px 15px;
    border: none;
    background: #198754;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}

.btn:hover {
    background: #157347;
}

.btn-add {
    display: inline-block;
    background: #0d6efd;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    text-decoration: none;
    margin-bottom: 10px;
}

.btn-add:hover {
    background: #0b5ed7;
}

.table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
}

.table th {
    background: #0d6efd;
    color: white;
    padding: 10px;
}

.table td {
    padding: 10px;
    border-bottom: 1px solid #dee2e6;
}

.table tr:nth-child(even) {
    background: #f1f3f5;
}

.action-edit {
    color: #0d6efd;
    font-weight: bold;
}

.action-edit:hover {
    text-decoration: underline;
}

.action-delete {
    color: #dc3545;
    font-weight: bold;
}

.action-delete:hover {
    text-decoration: underline;
}
</style>

</head>
<body class="container">

<h2 class="title">Daftar Barang</h2>

<p class="welcome">
    Halo, <?= $_SESSION['user']['username'] ?> | 
    <a class="logout-btn" href="logout.php">Logout</a>
</p>

<form method="GET" class="search-bar">
    <input type="text" name="search" placeholder="Cari barang..." value="<?= $search ?>" class="input-text">
    
    <select name="kategori" class="input-select">
        <option value="">Semua Kategori</option>
        <?php while($k = mysqli_fetch_assoc($kategori)): ?>
            <option value="<?= $k['id'] ?>" <?= ($filter == $k['id']) ? 'selected' : '' ?>>
                <?= $k['nama_kategori'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit" class="btn">Cari</button>
</form>

<br>
<a href="barang/create.php" class="btn-add">+ Tambah Barang</a>

<table border="1" cellpadding="7" cellspacing="0" class="table">
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Harga</th>
    <th>Tanggal Masuk</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['nama_barang'] ?></td>
    <td><?= $row['nama_kategori'] ?></td>
    <td><?= $row['jumlah_stok'] ?></td>
    <td><?= $row['harga_barang'] ?></td>
    <td><?= $row['tanggal_masuk'] ?></td>
    <td>
        <a class="action-edit" href="barang/update.php?id=<?= $row['id'] ?>">Edit</a> |
        <a class="action-delete" href="barang/delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>
