<?php
include "../database.php";
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM kategori WHERE id = $id");

header("Location: index.php");
exit;
?>
